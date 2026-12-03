@extends('layouts.oficina')

@section('conteudo')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Gestão de Categorias de Serviço</h1>
        <a href="{{ route('admin.tipos.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded font-semibold">+ Nova Categoria</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-slate-800 text-white">
                <tr>
                    <th class="px-4 py-3 text-left text-xs uppercase">Imagem</th>
                    <th class="px-4 py-3 text-left text-xs uppercase">Nome</th>
                    <th class="px-4 py-3 text-left text-xs uppercase">Serviços</th>
                    <th class="px-4 py-3 text-right text-xs uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($tipos as $tipo)
                    <tr>
                        <td class="px-4 py-3"><img src="{{ $tipo->imagem_url }}" class="h-12 w-16 object-cover rounded"></td>
                        <td class="px-4 py-3 font-bold">{{ $tipo->nome }}</td>
                        <td class="px-4 py-3">{{ $tipo->servicos_count }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.tipos.edit', $tipo) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm">Editar</a>
                            <form method="POST" action="{{ route('admin.tipos.destroy', $tipo) }}" class="inline" onsubmit="return confirm('Eliminar esta categoria e os seus serviços?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $tipos->links() }}</div>
@endsection