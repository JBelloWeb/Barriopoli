<?php

namespace App\Actions\Blog;

use App\Models\Barrio;
use App\Models\FotoBarrio;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class GuardarFoto
{
    public const LADO_MINIATURA = 480;

    public function __invoke(Barrio $barrio, User $autor, UploadedFile $archivo, array $datos = []): FotoBarrio
    {
        $imagen = $this->abrir($archivo->getRealPath());
        $ancho = imagesx($imagen);
        $alto = imagesy($imagen);

        $nombre = Str::uuid()->toString();
        $carpeta = 'blog/'.$barrio->slug;
        $imagenPath = $archivo->storeAs($carpeta, $nombre.'.'.$this->extension($archivo), 'public');
        $miniaturaPath = $carpeta.'/miniaturas/'.$nombre.'.jpg';

        Storage::disk('public')->put($miniaturaPath, $this->miniatura($imagen, $ancho, $alto));
        imagedestroy($imagen);

        return FotoBarrio::create([
            'barrio_id' => $barrio->id,
            'user_id' => $autor->id,
            'imagen_path' => $imagenPath,
            'miniatura_path' => $miniaturaPath,
            'ancho' => $ancho,
            'alto' => $alto,
            'descripcion' => $datos['descripcion'] ?? null,
            'lugar' => $datos['lugar'] ?? null,
            'tomada_at' => isset($datos['tomada_at']) ? Carbon::parse($datos['tomada_at']) : null,
        ]);
    }

    private function abrir(string $ruta): \GdImage
    {
        $imagen = @imagecreatefromstring((string) file_get_contents($ruta));

        if ($imagen === false) {
            throw new RuntimeException('El archivo no es una imagen válida.');
        }

        return $imagen;
    }

    private function extension(UploadedFile $archivo): string
    {
        return match ($archivo->getMimeType()) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };
    }

    private function miniatura(\GdImage $imagen, int $ancho, int $alto): string
    {
        $lado = min($ancho, $alto);
        $destino = min(self::LADO_MINIATURA, $lado);
        $miniatura = imagecreatetruecolor($destino, $destino);

        imagecopyresampled(
            $miniatura, $imagen,
            0, 0, intdiv($ancho - $lado, 2), intdiv($alto - $lado, 2),
            $destino, $destino, $lado, $lado,
        );

        ob_start();
        imagejpeg($miniatura, null, 80);
        imagedestroy($miniatura);

        return (string) ob_get_clean();
    }
}
