<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pregunta extends Model
{
    public $timestamps = false;

    protected $table = 'preguntas';

    protected $fillable = [
        'texto',
        'tipo',
        'sugerencia',
        'activa',
        'obligatoria',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
            'obligatoria' => 'boolean',
        ];
    }

    public function opciones(): HasMany
    {
        return $this->hasMany(Opcion::class, 'pregunta_id');
    }

    public function respuestas(): HasMany
    {
        return $this->hasMany(Respuesta::class, 'pregunta_id');
    }
}
