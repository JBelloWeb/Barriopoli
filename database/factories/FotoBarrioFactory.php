<?php

namespace Database\Factories;

use App\Enums\EstadoEvento;
use App\Models\FotoBarrio;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FotoBarrioFactory extends Factory
{
    protected $model = FotoBarrio::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'imagen_path' => 'blog/prueba/'.fake()->uuid().'.jpg',
            'miniatura_path' => 'blog/prueba/miniaturas/'.fake()->uuid().'.jpg',
            'ancho' => 1600,
            'alto' => 1200,
            'descripcion' => fake()->sentence(),
            'lugar' => fake()->streetName(),
            'tomada_at' => now()->subDays(fake()->numberBetween(1, 60)),
            'estado' => EstadoEvento::Publicado,
        ];
    }

    public function pendiente(): static
    {
        return $this->state(['estado' => EstadoEvento::Pendiente]);
    }
}
