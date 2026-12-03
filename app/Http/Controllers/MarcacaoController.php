<?php

namespace App\Http\Controllers;

use App\Models\Marcacao;
use App\Models\Servico;
use Illuminate\Http\Request;

class MarcacaoController extends Controller
{
    // Cliente vê as suas marcações; Admin vê todas as marcações da oficina
    public function index()
    {
        if (auth()->user()->is_admin) {
            $marcacoes = Marcacao::with(['user', 'servico'])->latest()->paginate(10);
        } else {
            $marcacoes = Marcacao::with('servico')->where('user_id', auth()->id())->latest()->paginate(10);
        }

        return view('marcacoes.index', compact('marcacoes'));
    }

    // Cliente submete uma marcação (Admin está bloqueado de comprar/marcar conforme enunciado)
    public function store(Request $request, Servico $servico)
    {
        if (auth()->user()->is_admin) {
            return back()->with('erro', 'Administradores não podem efetuar marcações como clientes.');
        }

        $request->validate([
            'matricula_mota' => 'required|min:6|max:12',
            'data_preferencial' => 'required|date|after:today',
            'observacoes' => 'nullable|max:500',
        ], [
            'matricula_mota.required' => 'A matrícula da mota é obrigatória.',
            'matricula_mota.min' => 'Insira uma matrícula válida (ex: 00-AA-00).',
            'data_preferencial.required' => 'Escolha uma data para a marcação.',
            'data_preferencial.after' => 'A data de marcação tem de ser futura.',
        ]);

        Marcacao::create([
            'user_id' => auth()->id(),
            'servico_id' => $servico->id,
            'matricula_mota' => strtoupper($request->matricula_mota),
            'data_preferencial' => $request->data_preferencial,
            'observacoes' => $request->observacoes,
        ]);

        return redirect()->route('marcacoes.index')->with('sucesso', 'Marcação efetuada com sucesso!');
    }

    // Admin altera estado da marcação (ex: Concluída)
    public function atualizarEstado(Request $request, Marcacao $marcacao)
    {
        $marcacao->update(['estado' => $request->estado]);
        return back()->with('sucesso', 'Estado da marcação atualizado!');
    }
}