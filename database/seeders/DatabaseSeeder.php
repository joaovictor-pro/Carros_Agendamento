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
            'name' => 'Professor',
            'login' => 'prof',
            'password' => 'qwer',
        ]);

        // Equipamentos
        $notebook = Equipamento::create([
            'nome' => 'Notebook Dell Latitude',
            'descricao' => 'Processador i5, 8GB RAM, Etiqueta #001',
            'status' => 'Disponível',
        ]);

        $projetor = Equipamento::create([
            'nome' => 'Projetor Epson PowerLite',
            'descricao' => 'Cabo HDMI e Controle Remoto inclusos',
            'status' => 'Emprestado',
        ]);

        $arduino = Equipamento::create([
            'nome' => 'Kit Arduino Uno R3',
            'descricao' => 'Acompanha protoboard e jumpers',
            'status' => 'Disponível',
        ]);

        $osciloscopio = Equipamento::create([
            'nome' => 'Osciloscópio Digital',
            'descricao' => 'Modelo 2 Canais 100MHz',
            'status' => 'Emprestado',
        ]);

        $camera = Equipamento::create([
            'nome' => 'Câmera Canon DSLR',
            'descricao' => 'Lente 50mm, Bateria extra',
            'status' => 'Disponível',
        ]);

        // Criar empréstimos para os equipamentos emprestados
        Emprestimo::create([
            'equipamento_id' => $projetor->id,
            'nome_requerente' => 'João Silva',
            'data_emprestimo' => Carbon::now()->subDays(2),
        ]);

        Emprestimo::create([
            'equipamento_id' => $osciloscopio->id,
            'nome_requerente' => 'Maria Santos',
            'data_emprestimo' => Carbon::now()->subDays(1),
        ]);
    }
}