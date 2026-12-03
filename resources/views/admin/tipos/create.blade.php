@extends('layouts.oficina')

@section('conteudo')
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Nova Categoria de Serviço</h1>
        <form method="POST" action="{{ route('admin.tipos.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium">Nome da Categoria *</label>
                <input type="text" name="nome" value="{{ old('nome') }}" required class="w-full border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium">Descrição *</label>
                <textarea name="descricao" rows="3" required class="w-full border-gray-300 rounded-md">{{ old('descricao') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium">Imagem (opcional, máx. 2MB)</label>
                <input type="file" name="imagem" accept="image/*" class="w-full text-sm">
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.tipos.index') }}" class="bg-gray-200 px-4 py-2 rounded">Cancelar</a>
                <button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded font-bold">Guardar</button>
            </div>
        </form>
    </div>
@endsection