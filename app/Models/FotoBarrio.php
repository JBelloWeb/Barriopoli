<?php

namespace App\Models;

use App\Enums\EstadoEvento;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class FotoBarrio extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fotos_barrio';

    protected $fillable = [
        'barrio_id', 'user_id', 'imagen_path', 'miniatura_path', 'ancho', 'alto',
        'descripcion', 'lugar', 'tomada_at', 'estado',
    ];

    protected $casts = [
        'estado' => EstadoEvento::class,
        'tomada_at' => 'datetime',
        'ancho' => 'integer',
        'alto' => 'integer',
    ];

    public function barrio(): BelongsTo
    {
        return $this->belongsTo(Barrio::class);
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublicadas(Builder $query): Builder
    {
        return $query->where('estado', EstadoEvento::Publicado);
    }

    public function scopeRecientes(Builder $query): Builder
    {
        return $query->orderByRaw('COALESCE(tomada_at, created_at) DESC')->orderByDesc('id');
    }

    public function fecha(): Carbon
    {
        return $this->tomada_at ?? $this->created_at;
    }

    public function imagenUrl(): string
    {
        return Storage::disk('public')->url($this->imagen_path);
    }

    public function miniaturaUrl(): string
    {
        return Storage::disk('public')->url($this->miniatura_path);
    }
}
