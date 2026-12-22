<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_admin_and_six_ferreteria_questions(): void
    {
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'name' => 'Administrador',
            'email' => 'admin@encuesta.test',
        ]);
        $this->assertDatabaseCount('preguntas', 6);
        $this->assertDatabaseCount('opciones', 17);
        $this->assertDatabaseHas('preguntas', [
            'texto' => '¿Qué otro dato consideras importante para tu ferretería?',
            'tipo' => 'texto',
        ]);
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('preguntas', 6);
        $this->assertDatabaseCount('opciones', 17);
    }
}
