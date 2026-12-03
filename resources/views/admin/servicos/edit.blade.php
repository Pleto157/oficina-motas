@extends('layouts.oficina')

@section('conteudo')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Editar Serviço</h1>
        <form method="POST" action="{{ route('admin.servicos.update', $servico) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium">Categoria *</label>
                <select name="tipo_servico_id" required class="w-full border-gray-300 rounded-md">
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo->id }}" {{ $servico->tipo_servico_id == $tipo->id ? 'selected' : '' }}>{{ $tipo->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Título do Serviço *</label>
                    <input type="text" name="titulo" value="{{ old('titulo', $servico->titulo) }}" required class="w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium">Modelo da Mota *</label>
                    <input type="text" name="modelo_mota" value="{{ old('modelo_mota', $servico->modelo_mota) }}" required class="w-full border-gray-300 rounded-md">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium">Descrição Detalhada *</label>
                <textarea name="descricao" rows="3" required class="w-full border-gray-300 rounded-md">{{ old('descricao', $servico->descricao) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium">Peças / Consumíveis Incluídos</label>
                <input type="text" name="pecas_incluidas" value="{{ old('pecas_incluidas', $servico->pecas_incluidas) }}" class="w-full border-gray-300 rounded-md">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Preço (€) *</label>
                    <input type="number" step="0.01" name="preco" value="{{ old('preco', $servico->preco) }}" required class="w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium">Tempo Estimado (Horas) *</label>
                    <input type="number" name="tempo_estimado_horas" value="{{ old('tempo_estimado_horas', $servico->tempo_estimado_horas) }}" required class="w-full border-gray-300 rounded-md">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium">Nova Fotografia (opcional)</label>
                <input type="file" name="imagem" accept="image/*" class="w-full text-sm">
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.servicos.index') }}" class="bg-gray-200 px-4 py-2 rounded">Cancelar</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-bold">Atualizar Serviço</button>
            </div>
        </form>
    </div>
@endsection