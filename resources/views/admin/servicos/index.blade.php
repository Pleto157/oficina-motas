@extends('layouts.oficina')

@section('conteudo')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Gestão de Serviços da Oficina</h1>
        <a href="{{ route('admin.servicos.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded font-semibold">+ Novo Serviço</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-slate-800 text-white">
                <tr>
                    <th class="px-4 py-3 text-left text-xs uppercase">Foto</th>
                    <th class="px-4 py-3 text-left text-xs uppercase">Título</th>
                    <th class="px-4 py-3 text-left text-xs uppercase">Categoria</th>
                    <th class="px-4 py-3 text-left text-xs uppercase">Mota</th>
                    <th class="px-4 py-3 text-left text-xs uppercase">Preço</th>
                    <th class="px-4 py-3 text-right text-xs uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($servicos as $servico)
                    <tr>
                        <td class="px-4 py-3"><img src="{{ $servico->imagem_url }}" class="h-12 w-16 object-cover rounded"></td>
                        <td class="px-4 py-3 font-bold">{{ $servico->titulo }}</td>
                        <td class="px-4 py-3 text-sm">{{ $servico->tipoServico->nome }}</td>
                        <td class="px-4 py-3 text-sm">{{ $servico->modelo_mota }}</td>
                        <td class="px-4 py-3 font-semibold">{{ number_format($servico->preco, 2) }} €</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.servicos.edit', $servico) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm">Editar</a>
                            <form method="POST" action="{{ route('admin.servicos.destroy', $servico) }}" class="inline" onsubmit="return confirm('Eliminar este serviço?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $servicos->links() }}</div>
@endsection