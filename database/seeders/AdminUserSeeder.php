<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\User::updateOrCreate(
        ['email' => 'tu_correo@ejemplo.com'],
        [
            'name' => 'Administrador',
            'password' => Hash::make('tu_contraseña_segura'),
            'is_admin' => true,
        ]
    );
}
}
