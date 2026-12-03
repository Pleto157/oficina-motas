<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use App\Models\TipoServico;
use Illuminate\Http\Request;

class PaginaPublicaController extends Controller
{
    // Página Inicial / Lista de Serviços (com pesquisa, filtro, ordenação e destaque aleatório)
    public function index(Request $request)
    {
        $query = Servico::with('tipoServico');

        // Pesquisa por título ou modelo de mota
        if ($request->filled('pesquisa')) {
            $termo = $request->pesquisa;
            $query->where(function ($q) use ($termo) {
                $q->where('titulo', 'like', "%{$termo}%")
                  ->orWhere('modelo_mota', 'like', "%{$termo}%");
            });
        }

        // Filtro por Categoria (Tipo de Serviço)
        if ($request->filled('tipo_servico_id')) {
            $query->where('tipo_servico_id', $request->tipo_servico_id);
        }

        // Ordenação (ascendente/descendente)
        $ordem = $request->get('ordem', 'desc');
        $campoOrdem = $request->get('ordenar_por', 'created_at');
        if (in_array($campoOrdem, ['preco', 'titulo', 'created_at']) && in_array($ordem, ['asc', 'desc'])) {
            $query->orderBy($campoOrdem, $ordem);
        }

        $servicos = $query->paginate(6)->withQueryString();
        $tiposServico = TipoServico::all();
        $destaque = Servico::inRandomOrder()->first();

        return view('publico.index', compact('servicos', 'tiposServico', 'destaque'));
    }

    // Lista pública de Tipos de Serviço (Categorias)
    public function tipos()
    {
        $tipos = TipoServico::withCount('servicos')->paginate(6);
        $destaque = Servico::inRandomOrder()->first();

        return view('publico.tipos', compact('tipos', 'destaque'));
    }

    // Detalhes públicos de um Serviço
    public function detalheServico(Servico $servico)
    {
        $servico->load('tipoServico');
        $destaque = Servico::inRandomOrder()->first();

        return view('publico.servico_detalhe', compact('servico', 'destaque'));
    }

    // Detalhes públicos de um Tipo de Serviço (mostra lista de serviços associados - relação 1:N)
    public function detalheTipo(TipoServico $tipoServico)
    {
        $tipoServico->load('servicos');
        $destaque = Servico::inRandomOrder()->first();

        return view('publico.tipo_detalhe', compact('tipoServico', 'destaque'));
    }

    // Página de Contactos
    public function contactos()
    {
        return view('publico.contactos');
    }

    // Submissão do formulário de contacto (Mais-valia)
    public function enviarContacto(Request $request)
    {
        $request->validate([
            'nome' => 'required|min:3',
            'email' => 'required|email',
            'mensagem' => 'required|min:10',
        ], [
            'nome.required' => 'Por favor, indique o seu nome.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'Insira um endereço de email válido.',
            'mensagem.required' => 'Escreva a sua mensagem.',
            'mensagem.min' => 'A mensagem deve ter pelo menos 10 caracteres.',
        ]);

        return back()->with('sucesso', 'Mensagem enviada com sucesso! A equipa da oficina entrará em contacto brevemente.');
    }
}