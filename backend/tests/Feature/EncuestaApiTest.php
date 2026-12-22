<?php

namespace Tests\Feature;

use App\Models\Envio;
use App\Models\Pregunta;
use App\Models\Respuesta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EncuestaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_envio_valido_guarda_el_envio_y_las_respuestas(): void
    {
        $preguntaOpcion = Pregunta::create([
            'texto' => '¿Qué venderás principalmente?',
            'tipo' => 'opcion',
            'sugerencia' => null,
            'activa' => true,
            'obligatoria' => true,
        ]);

        $opcion = $preguntaOpcion->opciones()->create([
            'texto' => 'Herramientas',
            'sugerencia' => 'Amplía el surtido técnico.',
        ]);

        $preguntaTexto = Pregunta::create([
            'texto' => '¿Qué meta tienes?',
            'tipo' => 'texto',
            'sugerencia' => 'Describe tu objetivo.',
            'activa' => true,
            'obligatoria' => false,
        ]);

        $respuesta = $this->postJson('/api/envios', [
            'respuestas' => [
                ['pregunta_id' => $preguntaOpcion->id, 'opcion_id' => $opcion->id],
                ['pregunta_id' => $preguntaTexto->id, 'valor' => 'Abrir una tienda local'],
            ],
        ]);

        $respuesta->assertCreated();
        $respuesta->assertJsonStructure(['id']);

        $this->assertDatabaseCount('envios', 1);
        $this->assertDatabaseCount('respuestas', 2);
        $this->assertDatabaseHas('respuestas', [
            'pregunta_id' => $preguntaOpcion->id,
            'pregunta_texto' => $preguntaOpcion->texto,
            'valor' => 'Herramientas',
        ]);
        $this->assertDatabaseHas('respuestas', [
            'pregunta_id' => $preguntaTexto->id,
            'pregunta_texto' => $preguntaTexto->texto,
            'valor' => 'Abrir una tienda local',
        ]);
    }

    public function test_falta_una_pregunta_obligatoria_no_guarda_nada(): void
    {
        Pregunta::create([
            'texto' => '¿Cuál es tu presupuesto?',
            'tipo' => 'texto',
            'sugerencia' => null,
            'activa' => true,
            'obligatoria' => true,
        ]);

        $preguntaOpcional = Pregunta::create([
            'texto' => '¿Tienes experiencia?',
            'tipo' => 'texto',
            'sugerencia' => null,
            'activa' => true,
            'obligatoria' => false,
        ]);

        $respuesta = $this->postJson('/api/envios', [
            'respuestas' => [
                ['pregunta_id' => $preguntaOpcional->id, 'valor' => 'Experiencia comercial'],
            ],
        ]);

        $respuesta->assertUnprocessable();
        $this->assertDatabaseCount('envios', 0);
        $this->assertDatabaseCount('respuestas', 0);
    }

    public function test_pregunta_inactiva_no_aparece_en_el_listado(): void
    {
        Pregunta::create([
            'texto' => 'Pregunta activa',
            'tipo' => 'texto',
            'sugerencia' => 'Sugerencia activa',
            'activa' => true,
            'obligatoria' => false,
        ]);

        Pregunta::create([
            'texto' => 'Pregunta inactiva',
            'tipo' => 'texto',
            'sugerencia' => 'Sugerencia inactiva',
            'activa' => false,
            'obligatoria' => true,
        ]);

        $respuesta = $this->getJson('/api/preguntas');

        $respuesta->assertOk();
        $respuesta->assertJsonCount(1);
        $respuesta->assertJsonFragment(['texto' => 'Pregunta activa']);
        $respuesta->assertJsonMissing(['texto' => 'Pregunta inactiva']);
    }

    public function test_respuesta_texto_no_puede_superar_500_caracteres(): void
    {
        $preguntaTexto = Pregunta::create([
            'texto' => 'Describe tu proyecto',
            'tipo' => 'texto',
            'sugerencia' => 'Incluye información relevante.',
            'activa' => true,
            'obligatoria' => false,
        ]);

        $respuestaValida = $this->postJson('/api/envios', [
            'respuestas' => [
                ['pregunta_id' => $preguntaTexto->id, 'valor' => str_repeat('a', 500)],
            ],
        ]);

        $respuestaValida->assertCreated();
        $this->assertDatabaseCount('envios', 1);
        $this->assertDatabaseCount('respuestas', 1);

        $respuestaInvalida = $this->postJson('/api/envios', [
            'respuestas' => [
                ['pregunta_id' => $preguntaTexto->id, 'valor' => str_repeat('a', 501)],
            ],
        ]);

        $respuestaInvalida->assertUnprocessable();
        $this->assertDatabaseCount('envios', 1);
        $this->assertDatabaseCount('respuestas', 1);
    }
}
