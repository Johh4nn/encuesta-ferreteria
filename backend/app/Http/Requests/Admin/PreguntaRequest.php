<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class PreguntaRequest extends FormRequest
{
    private const CONTENIDO = ['texto', 'tipo', 'sugerencia', 'opciones'];

    /** El acceso ya lo controla el middleware auth:sanctum de la ruta. */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Al crear siempre se envía el contenido. Al editar puede enviarse solo
     * `activa` u `obligatoria`, que es lo que hacen los interruptores.
     */
    public function editaContenido(): bool
    {
        return $this->isMethod('post')
            || $this->hasAny(self::CONTENIDO)
            || ! $this->hasAny(['activa', 'obligatoria']);
    }

    public function rules(): array
    {
        $estado = [
            'activa' => ['sometimes', 'boolean'],
            'obligatoria' => ['sometimes', 'boolean'],
        ];

        if (! $this->editaContenido()) {
            return $estado;
        }

        return $estado + [
            'texto' => ['required', 'string', 'max:255'],
            'tipo' => ['required', Rule::in(['opcion', 'texto'])],
            'sugerencia' => ['exclude_unless:tipo,texto', 'required', 'string', 'max:1000'],
            'opciones' => ['exclude_unless:tipo,opcion', 'required', 'array', 'list', 'min:1'],
            'opciones.*' => ['exclude_unless:tipo,opcion', 'array'],
            'opciones.*.id' => [
                'exclude_unless:tipo,opcion',
                'nullable',
                'integer',
                'distinct',
                Rule::exists('opciones', 'id')->where('pregunta_id', $this->route('pregunta')?->id),
            ],
            'opciones.*.texto' => ['exclude_unless:tipo,opcion', 'required', 'string', 'max:255', 'distinct:ignore_case'],
            'opciones.*.sugerencia' => ['exclude_unless:tipo,opcion', 'required', 'string', 'max:1000'],
        ];
    }

    /** @return array<string, mixed> */
    public function datosPregunta(): array
    {
        $datos = Arr::except($this->validated(), 'opciones');

        // La sugerencia general solo existe en las preguntas de tipo texto.
        if (($datos['tipo'] ?? null) === 'opcion') {
            $datos['sugerencia'] = null;
        }

        return $datos;
    }

    /** @return list<array{id?: int|null, texto: string, sugerencia: string}> */
    public function opciones(): array
    {
        return $this->validated('opciones', []);
    }

    public function messages(): array
    {
        return [
            'texto.required' => 'Escribe el texto de la pregunta.',
            'tipo.required' => 'Elige el tipo de pregunta.',
            'tipo.in' => 'El tipo debe ser opcion o texto.',
            'sugerencia.required' => 'Escribe la sugerencia de la pregunta.',
            'opciones.required' => 'Agrega al menos una opción.',
            'opciones.min' => 'Agrega al menos una opción.',
            'opciones.*.id.exists' => 'La opción no pertenece a esta pregunta.',
            'opciones.*.id.distinct' => 'La opción está repetida.',
            'opciones.*.texto.required' => 'Escribe el texto de la opción.',
            'opciones.*.texto.distinct' => 'Hay opciones con el mismo texto.',
            'opciones.*.sugerencia.required' => 'Escribe la sugerencia de la opción.',
            'max.string' => 'No puede superar los :max caracteres.',
            'boolean' => 'El valor debe ser verdadero o falso.',
            'string' => 'El valor debe ser texto.',
            'integer' => 'El valor debe ser un número entero.',
            'array' => 'El formato no es válido.',
            'list' => 'El formato no es válido.',
        ];
    }
}
