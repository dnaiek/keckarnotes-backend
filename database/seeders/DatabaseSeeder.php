<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Note;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Creamos un usuario de prueba fijo con credenciales conocidas para usar en React
        $testUser = User::factory()->create([
            'name' => 'Daniel Keckar',
            'email' => 'daniel@correo.com',
            'password' => bcrypt('password123'), // Contraseña encriptada para el Login
        ]);

        // Le creamos 5 notas automáticas a nuestro usuario Daniel
        Note::factory()->count(5)->create([
            'user_id' => $testUser->id
        ]);

        // 2. Creamos 10 usuarios extra aleatorios, y que cada uno tenga 3 notas ficticias
        User::factory()->count(10)->create()->each(function ($user) {
            Note::factory()->count(3)->create([
                'user_id' => $user->id
            ]);
        });
    }
}