<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticuloResource extends JsonResource
{
    private bool $conCuerpo = false;

    public function conCuerpo(): static
    {
        $this->conCuerpo = true;

        return $this;
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'bajada' => $this->bajada,
            'imagen_url' => $this->imagenUrl(),
            'publicado_at' => $this->publicado_at->toIso8601String(),
            'autor' => AutorBlog::de($this->autor),
            'cuerpo' => $this->when($this->conCuerpo, fn () => $this->cuerpo),
        ];
    }
}
