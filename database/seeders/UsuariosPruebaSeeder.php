<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsuariosPruebaSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'name' => 'Comprador Prueba',
                'email' => 'comprador@arteraiz.test',
                'rol' => 'comprador',
                'password' => 'Comprador123!',
            ],
            [
                'name' => 'Vendedor Prueba',
                'email' => 'vendedor@arteraiz.test',
                'rol' => 'vendedor',
                'password' => 'Vendedor123!',
            ],
            [
                'name' => 'Administrador Prueba',
                'email' => 'admin@arteraiz.test',
                'rol' => 'administrador',
                'password' => 'Admin123!',
            ],
        ];

        foreach ($usuarios as $usuario) {
            User::firstOrCreate(
                ['email' => $usuario['email']],
                [
                    'name' => $usuario['name'],
                    'rol' => $usuario['rol'],
                    'password' => Hash::make($usuario['password']),
                ]
            );
        }
    }
}
