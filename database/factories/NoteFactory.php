<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Captura un ID de un usuario que ya exista en la base de datos
            'user_id' => User::inRandomOrder()->first()?->id ?? User::factory(),
            
            // Inventa un título falso de 3 palabras
            'title' => $this->faker->sentence(3),
            
            // Inventa un párrafo de texto para el contenido
            'content' => $this->faker->paragraph(),
        ];
    }
}