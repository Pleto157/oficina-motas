<?php

namespace App\Http\Controllers;

use App\Models\TipoServico;
use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class TipoServicoController extends Controller
{
    public function index()
    {
        $tipos = TipoServico::withCount('servicos')->paginate(10);
        return view('admin.tipos.index', compact('tipos'));
    }

    public function create()
    {
        return view('admin.tipos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|min:3|max:100',
            'descricao' => 'required|min:10',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nome.required' => 'O nome do tipo de serviço é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'descricao.required' => 'A descrição é obrigatória.',
            'descricao.min' => 'A descrição deve ter pelo menos 10 caracteres.',
            'imagem.image' => 'O ficheiro tem de ser uma imagem.',
            'imagem.mimes' => 'Formatos permitidos: JPEG, PNG, JPG ou WEBP.',
            'imagem.max' => 'A imagem não pode ultrapassar os 2MB.',
        ]);

        $imagemUrl = 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=800';
        if ($request->hasFile('imagem')) {
            $imagemUrl = Cloudinary::upload($request->file('imagem')->getRealPath())->getSecurePath();
        }

        TipoServico::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'imagem_url' => $imagemUrl,
        ]);

        return redirect()->route('admin.tipos.index')->with('sucesso', 'Tipo de serviço criado com sucesso!');
    }

    public function edit(TipoServico $tipo)
    {
        return view('admin.tipos.edit', compact('tipo'));
    }

    public function update(Request $request, TipoServico $tipo)
    {
        $request->validate([
            'nome' => 'required|min:3|max:100',
            'descricao' => 'required|min:10',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nome.required' => 'O nome do tipo de serviço é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'descricao.required' => 'A descrição é obrigatória.',
            'imagem.image' => 'O ficheiro tem de ser uma imagem.',
            'imagem.max' => 'A imagem não pode ultrapassar os 2MB.',
        ]);

        $dados = $request->only(['nome', 'descricao']);

        if ($request->hasFile('imagem')) {
            $dados['imagem_url'] = Cloudinary::upload($request->file('imagem')->getRealPath())->getSecurePath();
        }

        $tipo->update($dados);

        return redirect()->route('admin.tipos.index')->with('sucesso', 'Tipo de serviço atualizado!');
    }

    public function destroy(TipoServico $tipo)
    {
        $tipo->delete();
        return redirect()->route('admin.tipos.index')->with('sucesso', 'Tipo de serviço eliminado!');
    }
}