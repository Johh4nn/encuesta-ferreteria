<?php

namespace Tests\Feature;

use App\Models\Envio;
use App\Models\Pregunta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    // HU03: inicio de sesión

    public function test_login_correcto_devuelve_un_token_que_da_acceso(): void
    {
        $usuario = User::factory()->create();

        $token = $this->postJson('/api/admin/login', [
            'email' => $usuario->email,
            'password' => 'password',
        ])->assertOk()->assertJsonStructure(['token'])->json('token');

        $this->withToken($token)->getJson('/api/admin/preguntas')->assertOk();
    }

    public function test_login_con_datos_incorrectos_no_entrega_token(): void
    {
        $usuario = User::factory()->create();

        foreach ([$usuario->email, 'nadie@encuesta.test'] as $email) {
            $this->postJson('/api/admin/login', ['email' => $email, 'password' => 'incorrecta'])
                ->assertUnprocessable()
                ->assertJsonValidationErrors(['email' => 'El correo o la contraseña no son correctos.']);
        }

        $this->postJson('/api/admin/login')->assertJsonValidationErrors(['email', 'password']);
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_sin_token_la_api_responde_401(): void
    {
        $pregunta = $this->preguntaDeOpcion();

        $this->getJson('/api/admin/preguntas')->assertUnauthorized();
        $this->postJson('/api/admin/preguntas', $this->datosDeOpcion())->assertUnauthorized();
        $this->putJson("/api/admin/preguntas/{$pregunta->id}", ['activa' => false])->assertUnauthorized();

        // Tampoco debe redirigir cuando el cliente no pide JSON.
        $this->get('/api/admin/preguntas')->assertUnauthorized();

        $this->assertDatabaseCount('preguntas', 1);
        $this->assertTrue($pregunta->fresh()->activa);
    }

    public function test_un_token_vencido_responde_401(): void
    {
        $usuario = User::factory()->create();
        $token = $this->postJson('/api/admin/login', [
            'email' => $usuario->email,
            'password' => 'password',
        ])->json('token');

        $this->travel(9)->hours();

        $this->withToken($token)->getJson('/api/admin/preguntas')->assertUnauthorized();
    }

    // HU04: crear y editar

    public function test_crea_una_pregunta_de_opcion_y_aparece_en_la_lista(): void
    {
        $this->iniciarSesion();

        $this->postJson('/api/admin/preguntas', $this->datosDeOpcion())
            ->assertCreated()
            ->assertJson(['activa' => true, 'obligatoria' => false, 'sugerencia' => null])
            ->assertJsonCount(2, 'opciones');

        $this->getJson('/api/admin/preguntas')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.texto', '¿Dónde estará el local?')
            ->assertJsonPath('0.opciones.0.sugerencia', 'Busca una esquina visible.');
    }

    public function test_crea_una_pregunta_de_texto_con_sugerencia_general(): void
    {
        $this->iniciarSesion();

        $this->postJson('/api/admin/preguntas', [
            'texto' => '¿Cuál es tu meta?',
            'tipo' => 'texto',
            'sugerencia' => 'Ponle una fecha.',
            'obligatoria' => true,
        ])->assertCreated()->assertJson(['sugerencia' => 'Ponle una fecha.', 'obligatoria' => true, 'opciones' => []]);
    }

    public function test_editar_actualiza_agrega_y_quita_opciones(): void
    {
        $this->iniciarSesion();
        $pregunta = $this->preguntaDeOpcion();
        [$primera, $segunda] = $pregunta->opciones->all();

        $this->putJson("/api/admin/preguntas/{$pregunta->id}", [
            'texto' => 'Texto nuevo',
            'tipo' => 'opcion',
            'opciones' => [
                ['id' => $primera->id, 'texto' => 'Editada', 'sugerencia' => 'Sugerencia editada'],
                ['texto' => 'Nueva', 'sugerencia' => 'Sugerencia nueva'],
            ],
        ])->assertOk()->assertJsonPath('texto', 'Texto nuevo')->assertJsonCount(2, 'opciones');

        $this->assertDatabaseHas('opciones', ['id' => $primera->id, 'texto' => 'Editada']);
        $this->assertDatabaseHas('opciones', ['pregunta_id' => $pregunta->id, 'texto' => 'Nueva']);
        $this->assertDatabaseMissing('opciones', ['id' => $segunda->id]);
    }

    public function test_cambiar_a_tipo_texto_retira_las_opciones(): void
    {
        $this->iniciarSesion();
        $pregunta = $this->preguntaDeOpcion();

        $this->putJson("/api/admin/preguntas/{$pregunta->id}", [
            'texto' => $pregunta->texto,
            'tipo' => 'texto',
            'sugerencia' => 'Sugerencia general',
        ])->assertOk()->assertJson(['tipo' => 'texto', 'sugerencia' => 'Sugerencia general', 'opciones' => []]);
    }

    public function test_no_se_puede_modificar_una_opcion_de_otra_pregunta(): void
    {
        $this->iniciarSesion();
        $pregunta = $this->preguntaDeOpcion();
        $ajena = $this->preguntaDeOpcion()->opciones->first();

        $this->putJson("/api/admin/preguntas/{$pregunta->id}", [
            'texto' => $pregunta->texto,
            'tipo' => 'opcion',
            'opciones' => [['id' => $ajena->id, 'texto' => 'Robada', 'sugerencia' => 'x']],
        ])->assertJsonValidationErrors('opciones.0.id');

        $this->assertDatabaseMissing('opciones', ['texto' => 'Robada']);
        $this->assertDatabaseCount('opciones', 4);
    }

    /** @return array<string, array{array<string, mixed>, string}> */
    public static function datosInvalidos(): array
    {
        $opcion = ['texto' => 'A', 'sugerencia' => 'S'];

        return [
            'sin texto' => [['texto' => ''], 'texto'],
            'texto muy largo' => [['texto' => str_repeat('a', 256)], 'texto'],
            'tipo desconocido' => [['tipo' => 'numero'], 'tipo'],
            'opcion sin opciones' => [['opciones' => []], 'opciones'],
            'opcion sin texto' => [['opciones' => [['sugerencia' => 'S']]], 'opciones.0.texto'],
            'opcion sin sugerencia' => [['opciones' => [['texto' => 'A']]], 'opciones.0.sugerencia'],
            'opciones repetidas' => [['opciones' => [$opcion, ['texto' => 'a', 'sugerencia' => 'S']]], 'opciones.0.texto'],
            'opcion que no es un objeto' => [['opciones' => ['A']], 'opciones.0'],
            'texto sin sugerencia' => [['tipo' => 'texto'], 'sugerencia'],
            'activa no booleana' => [['activa' => 'quizás'], 'activa'],
        ];
    }

    #[DataProvider('datosInvalidos')]
    public function test_rechaza_datos_invalidos_sin_guardar(array $cambios, string $campo): void
    {
        $this->iniciarSesion();

        $this->postJson('/api/admin/preguntas', array_merge($this->datosDeOpcion(), $cambios))
            ->assertUnprocessable()
            ->assertJsonValidationErrors($campo);

        $this->assertDatabaseCount('preguntas', 0);
    }

    // HU05: activar, desactivar y marcar obligatorias

    public function test_los_interruptores_cambian_solo_su_campo(): void
    {
        $this->iniciarSesion();
        $pregunta = $this->preguntaDeOpcion();
        $url = "/api/admin/preguntas/{$pregunta->id}";

        $this->putJson($url, ['activa' => false])
            ->assertOk()
            ->assertJson(['activa' => false, 'obligatoria' => false, 'texto' => $pregunta->texto])
            ->assertJsonCount(2, 'opciones');
        $this->putJson($url, ['obligatoria' => true])->assertJson(['activa' => false, 'obligatoria' => true]);
        $this->putJson($url, ['activa' => true])->assertJson(['activa' => true, 'obligatoria' => true]);

        $this->putJson($url, [])->assertUnprocessable();
    }

    public function test_desactivar_y_editar_conservan_el_historial(): void
    {
        $this->iniciarSesion();
        $pregunta = $this->preguntaDeOpcion();
        $respuesta = Envio::create(['fecha_envio' => now()])->respuestas()->create([
            'pregunta_id' => $pregunta->id,
            'pregunta_texto' => $pregunta->texto,
            'valor' => $pregunta->opciones->first()->texto,
        ]);
        $antes = $respuesta->fresh()->toArray();

        $this->putJson("/api/admin/preguntas/{$pregunta->id}", ['activa' => false])->assertOk();
        $this->putJson("/api/admin/preguntas/{$pregunta->id}", [
            'texto' => 'Otro texto',
            'tipo' => 'opcion',
            'opciones' => [['texto' => 'Otra opción', 'sugerencia' => 'S']],
        ])->assertOk();

        $this->assertSame($antes, $respuesta->fresh()->toArray());
    }

    public function test_no_existe_ruta_para_borrar_preguntas(): void
    {
        $this->iniciarSesion();
        $pregunta = $this->preguntaDeOpcion();

        $this->deleteJson("/api/admin/preguntas/{$pregunta->id}")->assertMethodNotAllowed();
        $this->putJson('/api/admin/preguntas/999', ['activa' => false])->assertNotFound();
    }

    private function iniciarSesion(): void
    {
        Sanctum::actingAs(User::factory()->create());
    }

    /** @return array<string, mixed> */
    private function datosDeOpcion(): array
    {
        return [
            'texto' => '¿Dónde estará el local?',
            'tipo' => 'opcion',
            'opciones' => [
                ['texto' => 'Centro', 'sugerencia' => 'Busca una esquina visible.'],
                ['texto' => 'Barrio', 'sugerencia' => 'Ofrece productos para el hogar.'],
            ],
        ];
    }

    private function preguntaDeOpcion(): Pregunta
    {
        $datos = $this->datosDeOpcion();
        $pregunta = Pregunta::create(['texto' => $datos['texto'], 'tipo' => 'opcion', 'activa' => true, 'obligatoria' => false]);
        $pregunta->opciones()->createMany($datos['opciones']);

        return $pregunta->load('opciones');
    }
}
