<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PreguntaRequest;
use App\Models\Pregunta;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PreguntaController extends Controller
{
    private const OPCIONES = 'opciones:id,pregunta_id,texto,sugerencia';

    public function index(): JsonResponse
    {
        return response()->json(
            Pregunta::query()->with(self::OPCIONES)->orderBy('id')->get()
        );
    }

    public function store(PreguntaRequest $request): JsonResponse
    {
        $pregunta = DB::transaction(function () use ($request) {
            $pregunta = Pregunta::create($request->datosPregunta());
            $this->guardarOpciones($pregunta, $request->opciones());

            return $pregunta;
        });

        return response()->json($this->presentar($pregunta), 201);
    }

    public function update(PreguntaRequest $request, Pregunta $pregunta): JsonResponse
    {
        DB::transaction(function () use ($request, $pregunta) {
            $pregunta->update($request->datosPregunta());

            if ($request->editaContenido()) {
                $this->guardarOpciones($pregunta, $request->opciones());
            }
        });

        return response()->json($this->presentar($pregunta));
    }

    /**
     * Deja la pregunta exactamente con las opciones recibidas. Quitar una opción
     * no altera el historial: cada respuesta guarda su propio texto.
     *
     * @param  list<array{id?: int|null, texto: string, sugerencia: string}>  $opciones
     */
    private function guardarOpciones(Pregunta $pregunta, array $opciones): void
    {
        $conservadas = array_filter(array_column($opciones, 'id'));
        $pregunta->opciones()->whereNotIn('id', $conservadas)->delete();

        foreach ($opciones as $opcion) {
            $pregunta->opciones()->updateOrCreate(
                ['id' => $opcion['id'] ?? null],
                ['texto' => $opcion['texto'], 'sugerencia' => $opcion['sugerencia']],
            );
        }
    }

    private function presentar(Pregunta $pregunta): Pregunta
    {
        return $pregunta->refresh()->load(self::OPCIONES);
    }
}
