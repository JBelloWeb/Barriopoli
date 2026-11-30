<?php

namespace Database\Factories;

use App\Enums\EstadoEvento;
use App\Models\Articulo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticuloFactory extends Factory
{
    protected $model = Articulo::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'titulo' => fake()->sentence(5),
            'bajada' => fake()->sentence(14),
            'cuerpo' => fake()->paragraphs(3, true),
            'estado' => EstadoEvento::Publicado,
            'publicado_at' => now()->subDay(),
        ];
    }

    public function pendiente(): static
    {
        return $this->state(['estado' => EstadoEvento::Pendiente]);
    }
}
