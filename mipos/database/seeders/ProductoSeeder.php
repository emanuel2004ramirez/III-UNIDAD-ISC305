<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('ProductoSeeder solo se ejecuta en desarrollo o pruebas.');
        }

        $email = getenv('PRODUCTO_SEED_EMAIL') ?: 'admin@mipos.test';
        $user = User::where('email', $email)->first();
        if (! $user) {
            throw new RuntimeException('Ejecuta php artisan db:seed o indica un usuario existente en PRODUCTO_SEED_EMAIL.');
        }

        $count = filter_var(getenv('PRODUCTO_SEED_COUNT') ?: '15', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 1000],
        ]);
        if ($count === false) {
            throw new RuntimeException('PRODUCTO_SEED_COUNT debe ser un entero entre 1 y 1000.');
        }

        Auth::setUser($user);
        try {
            DB::transaction(function () use ($count): void {
                for ($index = 1; $index <= $count; $index++) {
                    $codigo = sprintf('DEMO-%04d', $index);
                    if (Producto::withTrashed()->where('codigo', $codigo)->doesntExist()) {
                        Producto::factory()->create([
                            'codigo' => $codigo,
                            'nombre' => "Producto de prueba $index",
                            'descripcion' => 'Artículo de demostración.',
                            'unidad_medida' => 'unidad',
                        ]);
                    }
                }
            });
        } finally {
            Auth::forgetGuards();
        }
    }
}
