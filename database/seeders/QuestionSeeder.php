<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Asegurar usuarios demo
        $demo = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Usuario Demo', 'password' => bcrypt('password')]
        );

        $otra = User::firstOrCreate(
            ['email' => 'otra@example.com'],
            ['name' => 'Otra Persona', 'password' => bcrypt('password')]
        );

        // Preguntas con contenido real y user_id válidos
        $preguntas = [
            [
                'title'   => '¿Cómo valido formularios en Laravel usando Form Requests?',
                'body'    => 'Quiero centralizar la validación de varios formularios. ¿Conviene crear un Form Request por recurso? Ejemplos de reglas y mensajes personalizados.',
                'user_id' => $demo->id,
            ],
            [
                'title'   => '¿Diferencia entre `migrate:fresh` y `migrate` con `--seed`?',
                'body'    => 'Al reiniciar la base de datos en desarrollo uso `migrate:fresh --seed`, pero en producción no quiero perder datos. ¿Buenas prácticas?',
                'user_id' => $otra->id,
            ],
            [
                'title'   => '¿Cómo proteger rutas para que sólo el autor pueda editar?',
                'body'    => 'Necesito que solo el autor de la pregunta pueda editarla o eliminarla. ¿Uso Policies o Gates? Ejemplo con `QuestionPolicy`.',
                'user_id' => $demo->id,
            ],
        ];

        foreach ($preguntas as $q) {
            // Evita duplicados si ya corriste el seeder antes
            Question::updateOrCreate(
                ['title' => $q['title']],
                $q
            );
        }
    }
}
