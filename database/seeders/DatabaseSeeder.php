<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TipoServico;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Utilizador Administrador
        User::create([
            'name' => 'Chefe de Oficina (Admin)',
            'email' => 'admin@oficina.pt',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        // Utilizador Cliente
        User::create([
            'name' => 'João Motard (Cliente)',
            'email' => 'cliente@oficina.pt',
            'password' => Hash::make('password123'),
            'is_admin' => false,
        ]);

        // Exemplos iniciais de Tipos de Serviço
        TipoServico::create([
            'nome' => 'Revisão Geral e Óleos',
            'descricao' => 'Manutenção periódica completa, mudança de óleo, filtros e verificação de níveis.',
            'imagem_url' => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=800',
        ]);

        TipoServico::create([
            'nome' => 'Travões e Suspensão',
            'descricao' => 'Substituição de pastilhas, discos, sangramento de travões e afinação de suspensão.',
            'imagem_url' => 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=800',
        ]);
    }
}