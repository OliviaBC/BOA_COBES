<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nome_completo' => 'Administrador Geral',
            'email_institucional' => 'admin@prefeitura.gov.br',
            'rf' => '111.111.1', // Padrão conforme a foto
            'perfil' => 'admin', // O que libera as rotas de Admin
            'secretaria' => 'SEGES',
            'unidade' => 'COTIC',
            'login' => 'admin', // Seu Login
            'password' => Hash::make('admin'), // Criptografado por segurança
        ]);
    }
}