@extends('layouts.oficina')

@section('conteudo')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Registar Novo Serviço</h1>
        <form method="POST" action="{{ route('admin.servicos.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium">Categoria *</label>
                <select name="tipo_servico_id" required class="w-full border-gray-300 rounded-md">
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Título do Serviço *</label>
                    <input type="text" name="titulo" value="{{ old('titulo') }}" placeholder="Ex: Revisão dos 10.000km" required class="w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium">Modelo da Mota *</label>
                    <input type="text" name="modelo_mota" value="{{ old('modelo_mota') }}" placeholder="Ex: Yamaha MT-07" required class="w-full border-gray-300 rounded-md">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium">Descrição Detalhada *</label>
                <textarea name="descricao" rows="3" required class="w-full border-gray-300 rounded-md">{{ old('descricao') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium">Peças / Consumíveis Incluídos</label>
                <input type="text" name="pecas_incluidas" value="{{ old('pecas_incluidas') }}" placeholder="Ex: Óleo Motul 10W40, Filtro de Óleo" class="w-full border-gray-300 rounded-md">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Preço (€) *</label>
                    <input type="number" step="0.01" name="preco" value="{{ old('preco') }}" required class="w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium">Tempo Estimado (Horas) *</label>
                    <input type="number" name="tempo_estimado_horas" value="{{ old('tempo_estimado_horas', 1) }}" required class="w-full border-gray-300 rounded-md">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium">Fotografia da Mota/Serviço * (máx. 2MB)</label>
                <input type="file" name="imagem" accept="image/*" required class="w-full text-sm">
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.servicos.index') }}" class="bg-gray-200 px-4 py-2 rounded">Cancelar</a>
                <button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded font-bold">Criar Serviço</button>
            </div>
        </form>
    </div>
@endsection