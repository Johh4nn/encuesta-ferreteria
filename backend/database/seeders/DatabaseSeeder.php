<?php

namespace Database\Seeders;

use App\Models\Pregunta;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@encuesta.test'],
            [
                'name' => 'Administrador',
                'password' => 'password',
            ],
        );

        $preguntas = [
            [
                'texto' => '¿Qué tipo de productos planeas vender principalmente?',
                'tipo' => 'opcion',
                'sugerencia' => null,
                'activa' => true,
                'obligatoria' => true,
                'opciones' => [
                    ['texto' => 'Construcción', 'sugerencia' => 'Incluye cemento, ladrillos y materiales estructurales.'],
                    ['texto' => 'Acabados', 'sugerencia' => 'Incluye pinturas, pisos y elementos decorativos.'],
                    ['texto' => 'Herramientas', 'sugerencia' => 'Incluye herramientas manuales y eléctricas.'],
                    ['texto' => 'Plomería y electricidad', 'sugerencia' => 'Incluye tuberías, cables y accesorios técnicos.'],
                ],
            ],
            [
                'texto' => '¿Cuál es tu presupuesto inicial aproximado?',
                'tipo' => 'opcion',
                'sugerencia' => null,
                'activa' => true,
                'obligatoria' => true,
                'opciones' => [
                    ['texto' => 'Menos de 20 millones', 'sugerencia' => 'Prioriza inventario esencial y compras por lotes pequeños.'],
                    ['texto' => 'Entre 20 y 50 millones', 'sugerencia' => 'Amplía el surtido sin sobrecargar capital de trabajo.'],
                    ['texto' => 'Más de 50 millones', 'sugerencia' => 'Considera variedad amplia, almacenamiento y personal especializado.'],
                ],
            ],
            [
                'texto' => '¿Dónde planeas ubicar la ferretería?',
                'tipo' => 'opcion',
                'sugerencia' => null,
                'activa' => true,
                'obligatoria' => true,
                'opciones' => [
                    ['texto' => 'Zona residencial', 'sugerencia' => 'Enfoca el surtido en mantenimiento y mejoras domésticas.'],
                    ['texto' => 'Zona comercial', 'sugerencia' => 'Ofrece atención rápida y variedad para profesionales.'],
                    ['texto' => 'Zona industrial', 'sugerencia' => 'Prioriza materiales resistentes y ventas por volumen.'],
                ],
            ],
            [
                'texto' => '¿Qué experiencia tienes en el sector?',
                'tipo' => 'opcion',
                'sugerencia' => null,
                'activa' => true,
                'obligatoria' => false,
                'opciones' => [
                    ['texto' => 'Sin experiencia', 'sugerencia' => 'Busca asesoría comercial y capacitación en inventario.'],
                    ['texto' => 'Experiencia comercial', 'sugerencia' => 'Aplica tus habilidades de atención y gestión a la ferretería.'],
                    ['texto' => 'Experiencia técnica', 'sugerencia' => 'Usa tu conocimiento para orientar clientes y seleccionar productos.'],
                ],
            ],
            [
                'texto' => '¿Qué servicios adicionales quieres ofrecer?',
                'tipo' => 'opcion',
                'sugerencia' => null,
                'activa' => true,
                'obligatoria' => false,
                'opciones' => [
                    ['texto' => 'Corte de materiales', 'sugerencia' => 'Ofrece cortes precisos y comunica las medidas adicionales.'],
                    ['texto' => 'Entrega a domicilio', 'sugerencia' => 'Define zonas, tiempos y costos de despacho.'],
                    ['texto' => 'Asesoría técnica', 'sugerencia' => 'Capacita al personal para recomendar soluciones confiables.'],
                    ['texto' => 'Ninguno por ahora', 'sugerencia' => 'Consolida la operación antes de incorporar servicios.'],
                ],
            ],
            [
                'texto' => '¿Qué otro dato consideras importante para tu ferretería?',
                'tipo' => 'texto',
                'sugerencia' => 'Describe tus metas, clientes objetivo y cualquier necesidad especial.',
                'activa' => true,
                'obligatoria' => false,
                'opciones' => [],
            ],
        ];

        foreach ($preguntas as $datos) {
            $opciones = $datos['opciones'];
            unset($datos['opciones']);

            $pregunta = Pregunta::updateOrCreate(
                ['texto' => $datos['texto']],
                $datos,
            );

            foreach ($opciones as $opcion) {
                $pregunta->opciones()->updateOrCreate(
                    ['texto' => $opcion['texto']],
                    ['sugerencia' => $opcion['sugerencia']],
                );
            }
        }
    }
}
