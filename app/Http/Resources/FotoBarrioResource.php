<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FotoBarrioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'imagen_url' => $this->imagenUrl(),
            'miniatura_url' => $this->miniaturaUrl(),
            'ancho' => $this->ancho,
            'alto' => $this->alto,
            'descripcion' => $this->descripcion,
            'lugar' => $this->lugar,
            'fecha' => $this->fecha()->toIso8601String(),
            'autor' => AutorBlog::de($this->autor),
        ];
    }
}
