<?php

namespace Database\Seeders;

use App\Actions\Blog\GuardarFoto;
use App\Enums\Rol;
use App\Models\Articulo;
use App\Models\Barrio;
use App\Models\FotoBarrio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function __construct(private ?string $carpeta = null)
    {
        $this->carpeta ??= database_path('seeders/blog');
    }

    public function run(GuardarFoto $guardarFoto): void
    {
        if (! File::isDirectory($this->carpeta)) {
            $this->command?->warn("No existe {$this->carpeta}: no se cargó contenido del blog.");

            return;
        }

        foreach (File::directories($this->carpeta) as $directorio) {
            $barrio = Barrio::where('slug', basename($directorio))->first();

            if (! $barrio) {
                $this->command?->warn('Barrio inexistente: '.basename($directorio));

                continue;
            }

            $this->articulos($barrio, $directorio);
            $this->fotos($barrio, $directorio, $guardarFoto);
        }
    }

    private function articulos(Barrio $barrio, string $directorio): void
    {
        foreach ($this->leer($directorio.'/articulos.json') as $datos) {
            if ($barrio->articulos()->where('titulo', $datos['titulo'])->exists()) {
                continue;
            }

            $imagenPath = null;

            if (! empty($datos['imagen'])) {
                $archivo = new UploadedFile($directorio.'/'.$datos['imagen'], $datos['imagen'], null, null, true);
                $imagenPath = $archivo->storeAs('blog/'.$barrio->slug.'/articulos', Str::uuid().'.'.$archivo->getClientOriginalExtension(), 'public');
            }

            Articulo::create([
                'barrio_id' => $barrio->id,
                'user_id' => $this->autor($datos['autor'] ?? null)->id,
                'titulo' => $datos['titulo'],
                'bajada' => $datos['bajada'],
                'cuerpo' => $datos['cuerpo'],
                'imagen_path' => $imagenPath,
                'publicado_at' => Carbon::parse($datos['publicado'] ?? 'now'),
            ]);
        }
    }

    private function fotos(Barrio $barrio, string $directorio, GuardarFoto $guardarFoto): void
    {
        foreach ($this->leer($directorio.'/fotos.json') as $datos) {
            $repetida = FotoBarrio::where('barrio_id', $barrio->id)
                ->where('descripcion', $datos['descripcion'] ?? null)
                ->where('lugar', $datos['lugar'] ?? null)
                ->exists();

            if ($repetida) {
                continue;
            }

            $archivo = new UploadedFile($directorio.'/'.$datos['archivo'], $datos['archivo'], null, null, true);

            $guardarFoto($barrio, $this->autor($datos['autor'] ?? null), $archivo, [
                'descripcion' => $datos['descripcion'] ?? null,
                'lugar' => $datos['lugar'] ?? null,
                'tomada_at' => $datos['fecha'] ?? null,
            ]);
        }
    }

    private function leer(string $ruta): array
    {
        return File::exists($ruta) ? json_decode(File::get($ruta), true, flags: JSON_THROW_ON_ERROR) : [];
    }

    private function autor(?string $email): User
    {
        return ($email ? User::where('email', $email)->first() : null)
            ?? User::where('rol', Rol::Moderador)->orderBy('id')->firstOrFail();
    }
}
