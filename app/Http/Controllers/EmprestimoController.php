<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\Emprestimo;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmprestimoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.session');
    }

    public function criar(Equipamento $equipamento)
    {
        return view('painel.emprestar', compact('equipamento'));
    }

    public function emprestar(Request $request, Equipamento $equipamento)
    {
        $request->validate([
            'nome_requerente' => 'required|string',
        ]);

        Emprestimo::create([
            'equipamento_id' => $equipamento->id,
            'nome_requerente' => $request->nome_requerente,
            'data_emprestimo' => Carbon::now(),
        ]);

        $equipamento->update(['status' => 'Emprestado']);

        return redirect()->route('painel')->with('success', 'Equipamento emprestado com sucesso!');
    }

    public function devolver(Equipamento $equipamento)
    {
        $emprestimo = $equipamento->emprestimoAtivo();

        if ($emprestimo) {
            $emprestimo->update(['data_devolucao' => Carbon::now()]);
            $equipamento->update(['status' => 'Disponível']);
        }

        return redirect()->route('painel')->with('success', 'Equipamento devolvido com sucesso!');
    }
}