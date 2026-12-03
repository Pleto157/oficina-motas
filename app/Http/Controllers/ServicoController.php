<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use App\Models\TipoServico;
use Illuminate\Http\Request;
use Cloudinary\Api\Upload\UploadApi;

class ServicoController extends Controller
{
    public function index()
    {
        $servicos = Servico::with('tipoServico')->paginate(10);
        return view('admin.servicos.index', compact('servicos'));
    }

    public function create()
    {
        $tipos = TipoServico::all();
        return view('admin.servicos.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo_servico_id' => 'required|exists:tipo_servicos,id',
            'titulo' => 'required|min:5|max:150',
            'modelo_mota' => 'required|min:3',
            'descricao' => 'required|min:10',
            'pecas_incluidas' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'tempo_estimado_horas' => 'required|integer|min:1',
            'imagem' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'tipo_servico_id.required' => 'Selecione uma categoria de serviço.',
            'titulo.required' => 'O título do serviço é obrigatório.',
            'titulo.min' => 'O título deve ter pelo menos 5 caracteres.',
            'modelo_mota.required' => 'Indique o modelo da mota.',
            'descricao.required' => 'A descrição detalhada é obrigatória.',
            'descricao.min' => 'A descrição deve ter pelo menos 10 caracteres.',
            'preco.required' => 'O preço estimado é obrigatório.',
            'preco.numeric' => 'O preço deve ser um valor numérico.',
            'tempo_estimado_horas.required' => 'Indique o tempo estimado em horas.',
            'imagem.required' => 'É obrigatório carregar uma foto da mota/serviço.',
            'imagem.image' => 'O ficheiro tem de ser uma imagem válida.',
            'imagem.mimes' => 'Formatos aceites: JPEG, PNG, JPG ou WEBP.',
            'imagem.max' => 'A imagem não pode ter mais de 2MB.',
        ]);

        $upload = (new UploadApi())->upload($request->file('imagem')->getRealPath());
        $imagemUrl = $upload['secure_url'];

        Servico::create([
            'tipo_servico_id' => $request->tipo_servico_id,
            'titulo' => $request->titulo,
            'modelo_mota' => $request->modelo_mota,
            'descricao' => $request->descricao,
            'pecas_incluidas' => $request->pecas_incluidas,
            'preco' => $request->preco,
            'tempo_estimado_horas' => $request->tempo_estimado_horas,
            'imagem_url' => $imagemUrl,
        ]);

        return redirect()->route('admin.servicos.index')->with('sucesso', 'Serviço registado com sucesso!');
    }

    public function edit(Servico $servico)
    {
        $tipos = TipoServico::all();
        return view('admin.servicos.edit', compact('servico', 'tipos'));
    }

    public function update(Request $request, Servico $servico)
    {
        $request->validate([
            'tipo_servico_id' => 'required|exists:tipo_servicos,id',
            'titulo' => 'required|min:5|max:150',
            'modelo_mota' => 'required|min:3',
            'descricao' => 'required|min:10',
            'pecas_incluidas' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'tempo_estimado_horas' => 'required|integer|min:1',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'titulo.required' => 'O título do serviço é obrigatório.',
            'titulo.min' => 'O título deve ter pelo menos 5 caracteres.',
            'imagem.image' => 'O ficheiro tem de ser uma imagem válida.',
            'imagem.max' => 'A imagem não pode ter mais de 2MB.',
        ]);

       if ($request->hasFile('imagem')) {
            $upload = (new UploadApi())->upload($request->file('imagem')->getRealPath());
            $dados['imagem_url'] = $upload['secure_url'];
        }

        if ($request->hasFile('imagem')) {
            $dados['imagem_url'] = Cloudinary::upload($request->file('imagem')->getRealPath())->getSecurePath();
        }

        $servico->update($dados);

        return redirect()->route('admin.servicos.index')->with('sucesso', 'Serviço atualizado com sucesso!');
    }

    public function destroy(Servico $servico)
    {
        $servico->delete();
        return redirect()->route('admin.servicos.index')->with('sucesso', 'Serviço eliminado!');
    }
}