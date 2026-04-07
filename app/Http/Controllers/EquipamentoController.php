<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use Illuminate\Http\Request;

class EquipamentoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.session');
    }

    public function index()
    {
        $equipamentos = Equipamento::all();
        return view('painel.index', compact('equipamentos'));
    }

    public function create()
    {
        return view('painel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string',
            'descricao' => 'required|string',
        ]);

        Equipamento::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'status' => 'Disponível',
        ]);

        return redirect()->route('painel')->with('success', 'Equipamento criado com sucesso!');
    }

    public function edit(Equipamento $equipamento)
    {
        return view('painel.edit', compact('equipamento'));
    }

    public function update(Request $request, Equipamento $equipamento)
    {
        $request->validate([
            'nome' => 'required|string',
            'descricao' => 'required|string',
        ]);

        $equipamento->update([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
        ]);

        return redirect()->route('painel')->with('success', 'Equipamento atualizado com sucesso!');
    }

    public function destroy(Equipamento $equipamento)
    {
        $equipamento->delete();
        return redirect()->route('painel')->with('success', 'Equipamento removido com sucesso!');
    }
}