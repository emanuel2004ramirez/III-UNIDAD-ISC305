<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@mipos.test'],
            ['name' => 'admin', 'password' => '12345678'],
        );

        $this->call(ProductoSeeder::class);
    }
}
