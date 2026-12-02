<?php

namespace Tests\Feature;

use App\Models\Estudiante;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EstudianteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_listar_consultar_actualizar_y_eliminar_un_estudiante(): void
    {
        $respuestaCrear = $this->postJson('/api/estudiantes', [
            'nombre' => 'Ana López',
            'numero_cuenta' => '20261001001',
            'dni' => '0801199900001',
            'carrera' => 'Ingeniería en Sistemas',
        ]);

        $respuestaCrear
            ->assertCreated()
            ->assertJsonPath('nombre', 'Ana López');

        $id = $respuestaCrear->json('id');

        $this->getJson('/api/estudiantes')
            ->assertOk()
            ->assertJsonCount(1);

        $this->getJson("/api/estudiantes/{$id}")
            ->assertOk()
            ->assertJsonPath('numero_cuenta', '20261001001');

        $this->putJson("/api/estudiantes/{$id}", [
            'nombre' => 'Ana María López',
            'numero_cuenta' => '20261001001',
            'dni' => '0801199900001',
            'carrera' => 'Ingeniería en Sistemas',
        ])->assertOk()->assertJsonPath('nombre', 'Ana María López');

        $this->deleteJson("/api/estudiantes/{$id}")->assertNoContent();
        $this->assertDatabaseMissing('estudiantes', ['id' => $id]);
    }

    public function test_valida_los_datos_y_rechaza_valores_duplicados(): void
    {
        Estudiante::query()->create([
            'nombre' => 'Carlos Pérez',
            'numero_cuenta' => '20261001002',
            'dni' => '0801199900002',
            'carrera' => 'Ingeniería Civil',
        ]);

        $this->postJson('/api/estudiantes', [
            'nombre' => '',
            'numero_cuenta' => '20261001002',
            'dni' => '123',
            'carrera' => '',
        ])->assertUnprocessable()->assertJsonValidationErrors([
            'nombre',
            'numero_cuenta',
            'dni',
            'carrera',
        ]);
    }
}
