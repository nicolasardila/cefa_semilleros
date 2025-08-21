<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Crear directora
        User::create([
            'name' => 'Directora CEFA',
            'email' => 'directora@cefa.edu',
            'password' => Hash::make('password'),
            'rol' => 'directora'
        ]);

        // Crear directores de grupo
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => 'Director Grupo ' . $i,
                'email' => 'director' . $i . '@cefa.edu',
                'password' => Hash::make('password'),
                'rol' => 'director_grupo'
            ]);
        }

        // Crear aprendices
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => 'Aprendiz ' . $i,
                'email' => 'aprendiz' . $i . '@cefa.edu',
                'password' => Hash::make('password'),
                'rol' => 'aprendiz'
            ]);
        }
    }
}