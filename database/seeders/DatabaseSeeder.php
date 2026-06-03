<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamada obligatoria a tu seeder personalizado
        $this->call([
            CategoriaProductoSeeder::class,
        ]);

        // Usuario de prueba (puedes dejarlo o quitarlo)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}