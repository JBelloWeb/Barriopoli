<?php

namespace App\Models;

use App\Enums\EstadoEvento;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Articulo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['barrio_id', 'user_id', 'titulo', 'bajada', 'cuerpo', 'imagen_path', 'estado', 'publicado_at'];

    protected $casts = [
        'estado' => EstadoEvento::class,
        'publicado_at' => 'datetime',
    ];

    public function barrio(): BelongsTo
    {
        return $this->belongsTo(Barrio::class);
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublicados(Builder $query): Builder
    {
        return $query->where('estado', EstadoEvento::Publicado)->where('publicado_at', '<=', now());
    }

    public function imagenUrl(): ?string
    {
        return $this->imagen_path ? Storage::disk('public')->url($this->imagen_path) : null;
    }
}
