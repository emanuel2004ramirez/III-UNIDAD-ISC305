<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioApiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'admin@clase.test')->first();

        if (! $user) {
            $user = new User;
        }

        $user->name = 'Administrador de practica';
        $user->email = 'admin@clase.test';
        $user->username = 'admin';
        $user->password = Hash::make('12345678');
        $user->save();

        $editor = User::where('email', 'editor@clase.test')->first();

        if (! $editor) {
            $editor = new User;
        }

        $editor->name = 'Editor de practica';
        $editor->email = 'editor@clase.test';
        $editor->username = 'editor';
        $editor->password = Hash::make('12345678');
        $editor->save();
    }
}
