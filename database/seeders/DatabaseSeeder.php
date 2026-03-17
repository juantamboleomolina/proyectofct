<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Crear 20 citas aleatorias usando el Factory
        Appointment::factory(20)->create();

        // O si quieres ser específico:
        // Crear 5 citas LIBRES garantizadas para probar tu chatbot
        Appointment::factory(5)->available()->create();
    }
}
