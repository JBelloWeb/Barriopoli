<?php

namespace App\Http\Controllers;

use App\Http\Resources\ArticuloResource;
use App\Http\Resources\EventoResource;
use App\Http\Resources\FotoBarrioResource;
use App\Models\Barrio;
use App\Models\Categoria;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BarrioController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Barrios/Index', [
            'barrios' => $this->listaBarrios(),
        ]);
    }

    public const ARTICULOS_POR_PAGINA = 12;

    public const FOTOS_POR_PAGINA = 30;

    public function show(Request $request, string $slug): Response
    {
        $barrio = Barrio::where('slug', $slug)->firstOrFail();

        $eventos = $barrio->eventos()
            ->publicados()
            ->vigentes()
            ->with(EventoController::RELACIONES)
            ->orderBy('inicio')
            ->get();

        return Inertia::render('Barrios/Show', [
            'barrio' => $barrio,
            'eventos' => EventoResource::collection($eventos)->resolve(),
            'barrios' => $this->listaBarrios(),
            'categorias' => Inertia::once(fn () => Categoria::activas()->get(['id', 'nombre', 'color', 'icono'])),
            'articulos' => Inertia::optional(fn () => $this->pagina(
                $barrio->articulos()->publicados()->with('autor')->latest('publicado_at')->latest('id'),
                'pagina_articulos',
                self::ARTICULOS_POR_PAGINA,
                ArticuloResource::class,
            )),
            'fotos' => Inertia::optional(fn () => $this->pagina(
                $barrio->fotos()->publicadas()->with('autor')->recientes(),
                'pagina_fotos',
                self::FOTOS_POR_PAGINA,
                FotoBarrioResource::class,
            )),
            'articulo' => fn () => $this->articulo($barrio, $request->integer('articulo')),
        ]);
    }

    private function pagina(Builder $consulta, string $parametro, int $porPagina, string $recurso): array
    {
        $paginador = $consulta->simplePaginate($porPagina, ['*'], $parametro);

        return [
            'datos' => $recurso::collection($paginador->items())->resolve(),
            'pagina' => $paginador->currentPage(),
            'hay_mas' => $paginador->hasMorePages(),
        ];
    }

    private function articulo(Barrio $barrio, int $id): ?array
    {
        if ($id < 1) {
            return null;
        }

        $articulo = $barrio->articulos()->publicados()->with('autor')->find($id);

        return $articulo ? ArticuloResource::make($articulo)->conCuerpo()->resolve() : null;
    }

    private function listaBarrios()
    {
        return Inertia::once(fn () => Barrio::orderBy('nombre')->get(['id', 'nombre', 'slug', 'comuna']));
    }
}
