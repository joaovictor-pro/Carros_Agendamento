<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Equipamento;
use App\Models\Emprestimo;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuários
        User::create([
            'name' => 'Administrador',
            'login' => 'admin',
            'password' => '123',
        ]);

        User::create([
            'name' => 'Atendente',
            'login' => 'atendente',
            'password' => 'qwer',
        ]);

        Equipamento::create([
            'nome' => 'Onix LT',
            'marca' => 'Chevrolet',
            'modelo' => 'Onix LT',
            'placa' => 'ABC1D23',
            'ano' => 2022,
            'status' => 'Disponível',
            'descricao' => 'Carro utilitário compacto em excelente estado',
        ]);

        Equipamento::create([
            'nome' => 'HB20 Comfort',
            'marca' => 'Hyundai',
            'modelo' => 'HB20 Comfort',
            'placa' => 'DEF4E56',
            'ano' => 2021,
            'status' => 'Agendado',
            'descricao' => 'Hatchback confortável e econômico',
        ]);

        Equipamento::create([
            'nome' => 'Renegade Sport',
            'marca' => 'Jeep',
            'modelo' => 'Renegade Sport',
            'placa' => 'GHI7F89',
            'ano' => 2023,
            'status' => 'Disponível',
            'descricao' => 'SUV compacto com tração 4x4',
        ]);

        Equipamento::create([
            'nome' => 'Mobi Like',
            'marca' => 'Fiat',
            'modelo' => 'Mobi Like',
            'placa' => 'JKL2G34',
            'ano' => 2020,
            'status' => 'Agendado',
            'descricao' => 'Carro econômico e prático',
        ]);

        Equipamento::create([
            'nome' => 'Corolla XEi',
            'marca' => 'Toyota',
            'modelo' => 'Corolla XEi',
            'placa' => 'MNO9H87',
            'ano' => 2022,
            'status' => 'Disponível',
            'descricao' => 'Sedan confiável e espaçoso',
        ]);
    }
}