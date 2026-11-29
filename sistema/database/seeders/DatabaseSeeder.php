<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(
            ['name' => 'Administrador'],
            ['description' => 'Acceso total al sistema de farmacia']
        );

        Role::firstOrCreate(
            ['name' => 'Químico farmacéutico'],
            ['description' => 'Gestión de medicamentos e inventario']
        );

        Role::firstOrCreate(
            ['name' => 'Cajero'],
            ['description' => 'Registro de ventas y atención al cliente']
        );

        User::firstOrCreate(
            ['email' => 'admin@farmacia.com'],
            [
                'name' => 'Administrador',
                'dni' => '00000000',
                'password' => Hash::make('12345678'),
                'role_id' => $adminRole->id,
            ]
        );
    }
}