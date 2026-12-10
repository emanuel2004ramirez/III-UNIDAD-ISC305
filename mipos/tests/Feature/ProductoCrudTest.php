<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Database\Seeders\ProductoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductoCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_audits_create_update_and_delete_using_the_bearer_actor(): void
    {
        $creator = User::factory()->create();
        $editor = User::factory()->create();
        $creatorToken = ['Authorization' => 'Bearer '.$creator->createToken('prueba')->plainTextToken];
        $editorToken = ['Authorization' => 'Bearer '.$editor->createToken('prueba')->plainTextToken];
        $data = ['codigo' => '0000000000001', 'nombre' => 'Ana', 'descripcion' => 'Acero', 'unidad_medida' => 'unidad'];

        $this->postJson('/api/productos', $data)->assertUnauthorized();
        $id = $this->postJson('/api/productos', $data + ['created_by' => $editor->id], $creatorToken)
            ->assertCreated()->assertJsonPath('data.created_by', $creator->id)
            ->assertJsonPath('data.unidad_medida', 'unidad')->json('data.id');

        $this->app['auth']->forgetGuards();
        $this->postJson('/api/productos', ['nombre' => 'Incompleto'], $editorToken)
            ->assertUnprocessable()->assertJsonValidationErrors(['codigo', 'descripcion', 'unidad_medida']);
        $this->app['auth']->forgetGuards();
        $data['nombre'] = 'Ana María';
        $this->patchJson("/api/productos/$id", ['nombre' => $data['nombre']], $editorToken)
            ->assertOk()->assertJsonPath('data.updated_by', $editor->id);

        $this->app['auth']->forgetGuards();
        $this->deleteJson("/api/productos/$id", [], $creatorToken)->assertNoContent();
        $this->assertSoftDeleted('productos', ['id' => $id, 'deleted_by' => $creator->id]);
        $this->getJson("/api/productos/$id", $creatorToken)->assertNotFound();
    }

    public function test_blade_lists_filtered_results_and_preserves_search_on_pagination(): void
    {
        $actor = User::factory()->create();
        $this->get('/productos')->assertRedirect('/login');
        $this->actingAs($actor);
        Producto::factory()->count(11)->create(['nombre' => 'Zelaya']);
        Producto::factory()->create(['nombre' => 'Ordoñez']);

        $date = now()->toDateString();
        $url = '/productos?q=Zelaya&per_page=10&fecha_hasta='.$date;
        $this->get($url)->assertOk()->assertSee('11 productos encontrados')
            ->assertSee('page=2')->assertSee('q=Zelaya')->assertDontSee('Ordoñez');
        $this->get($url.'&page=2', ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'text/html'])
            ->assertOk()->assertSee('Página 2 de 2')->assertDontSee('<!doctype html>', false);

        $this->get('/productos?fecha_desde=2026-12-08&fecha_hasta=2026-12-07', [
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json, text/html',
        ])->assertUnprocessable()->assertJsonValidationErrors('fecha_hasta');

        $this->get('/productos?q=Zelaya&fecha_hasta=1900-01-01')->assertOk()
            ->assertSee('0 productos encontrados');
    }

    public function test_web_forms_create_edit_view_and_soft_delete(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['codigo' => '0000000000001', 'nombre' => 'Ana', 'descripcion' => 'Acero', 'unidad_medida' => 'unidad'];

        $this->get('/productos/create')->assertOk()->assertSee('Registrar producto');
        $this->post('/productos', $data)->assertRedirect();
        $producto = Producto::where('codigo', $data['codigo'])->firstOrFail();
        $path = '/productos/'.$producto->id;
        $this->get($path)->assertOk()->assertSee('Ana');
        $this->get($path.'/edit')->assertOk()->assertSee('Editar producto');
        $data['nombre'] = 'Ana María';
        $this->put($path, $data)->assertRedirect($path);
        $this->get($path)->assertOk()->assertSee('Ana María');
        $this->delete($path)->assertRedirect('/productos');
        $this->assertSoftDeleted($producto);
    }

    public function test_seeder_uses_the_selected_actor_and_can_be_rerun(): void
    {
        $actor = User::factory()->create();
        putenv('PRODUCTO_SEED_EMAIL='.$actor->email);
        putenv('PRODUCTO_SEED_COUNT=3');

        try {
            $this->seed(ProductoSeeder::class);
            $this->seed(ProductoSeeder::class);
            $this->assertDatabaseCount('productos', 3);
            $this->assertSame(3, Producto::where('created_by', $actor->id)->count());
            $this->assertGuest();
        } finally {
            putenv('PRODUCTO_SEED_EMAIL');
            putenv('PRODUCTO_SEED_COUNT');
        }
    }
}
