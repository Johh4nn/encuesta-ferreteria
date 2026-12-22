<?php

use App\Models\Envio;
use App\Models\Pregunta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Route;

Route::get('/preguntas', function () {
    $preguntas = Pregunta::query()
        ->where('activa', true)
        ->with(['opciones:id,pregunta_id,texto,sugerencia'])
        ->get([
            'id',
            'texto',
            'tipo',
            'sugerencia',
            'obligatoria',
        ]);

    return response()->json($preguntas);
});

Route::post('/envios', function (Request $request) {
    $request->validate([
        'respuestas' => ['required', 'array', 'min:1'],
        'respuestas.*.pregunta_id' => ['required', 'integer'],
    ]);

    $entradas = collect($request->input('respuestas'));

    if ($entradas->pluck('pregunta_id')->duplicates()->isNotEmpty()) {
        throw ValidationException::withMessages([
            'respuestas' => 'Cada pregunta solo puede responderse una vez.',
        ]);
    }

    $preguntaIds = $entradas->pluck('pregunta_id')->unique();
    $preguntas = Pregunta::query()
        ->with('opciones')
        ->whereIn('id', $preguntaIds)
        ->get()
        ->keyBy('id');

    $errores = [];

    foreach ($preguntaIds as $preguntaId) {
        if (! $preguntas->has($preguntaId)) {
            $errores["respuestas"] = 'Existe una pregunta que no está disponible.';
        } elseif (! $preguntas[$preguntaId]->activa) {
            $errores["respuestas"] = 'No puedes responder preguntas inactivas.';
        }
    }

    $obligatorias = Pregunta::query()
        ->where('activa', true)
        ->where('obligatoria', true)
        ->pluck('id');

    foreach ($obligatorias as $obligatoriaId) {
        if (! $entradas->contains('pregunta_id', $obligatoriaId)) {
            $errores["respuestas"] = 'Debes responder todas las preguntas obligatorias.';
        }
    }

    $respuestasPreparadas = [];

    foreach ($entradas as $indice => $entrada) {
        $preguntaId = $entrada['pregunta_id'];
        $pregunta = $preguntas->get($preguntaId);

        if (! $pregunta || ! $pregunta->activa) {
            continue;
        }

        if ($pregunta->tipo === 'opcion') {
            if (! array_key_exists('opcion_id', $entrada)) {
                $errores["respuestas.$indice.opcion_id"] = 'Debes seleccionar una opción.';
                continue;
            }

            $opcion = $pregunta->opciones
                ->firstWhere('id', $entrada['opcion_id']);

            if (! $opcion) {
                $errores["respuestas.$indice.opcion_id"] = 'La opción no pertenece a esta pregunta.';
                continue;
            }

            $respuestasPreparadas[] = [
                'pregunta_id' => $pregunta->id,
                'pregunta_texto' => $pregunta->texto,
                'valor' => $opcion->texto,
            ];
        } elseif ($pregunta->tipo === 'texto') {
            if (! array_key_exists('valor', $entrada) || ! is_string($entrada['valor']) || trim($entrada['valor']) === '') {
                $errores["respuestas.$indice.valor"] = 'Debes indicar una respuesta de texto.';
                continue;
            }

            if (mb_strlen($entrada['valor']) > 500) {
                $errores["respuestas.$indice.valor"] = 'La respuesta no puede superar los 500 caracteres.';
                continue;
            }

            $respuestasPreparadas[] = [
                'pregunta_id' => $pregunta->id,
                'pregunta_texto' => $pregunta->texto,
                'valor' => $entrada['valor'],
            ];
        }
    }

    if ($errores !== []) {
        throw ValidationException::withMessages($errores);
    }

    $envio = DB::transaction(function () use ($respuestasPreparadas) {
        $envio = Envio::create([
            'fecha_envio' => now(),
        ]);

        foreach ($respuestasPreparadas as $respuesta) {
            $envio->respuestas()->create($respuesta);
        }

        return $envio;
    });

    return response()->json(['id' => $envio->id], 201);
});
