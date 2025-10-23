<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Usuarios demo
        $demo = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Usuario Demo', 'password' => Hash::make('password')]
        );

        $otra = User::firstOrCreate(
            ['email' => 'otra@example.com'],
            ['name' => 'Otra Persona', 'password' => Hash::make('password')]
        );

        // Preguntas de ejemplo
        $this->call(QuestionSeeder::class);

        // Opcional: asigna dueño alternando usuarios
        $owners = [$demo->id, $otra->id];
        $i = 0;

        \App\Models\Question::query()->orderBy('id')->get()->each(function ($q) use (&$i, $owners) {
            $q->user_id = $owners[$i % count($owners)];
            $q->save();
            $i++;
        });
    }
}
