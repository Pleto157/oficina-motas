@extends('layouts.oficina')

@section('conteudo')
    <div class="bg-white rounded-lg shadow p-6 mb-8 flex flex-col md:flex-row gap-6 items-center">
        <img src="{{ $tipoServico->imagem_url }}" alt="{{ $tipoServico->nome }}" class="w-full md:w-72 h-48 object-cover rounded-lg">
        <div>
            <h1 class="text-3xl font-bold">{{ $tipoServico->nome }}</h1>
            <p class="text-gray-600 mt-2">{{ $tipoServico->descricao }}</p>
        </div>
    </div>

    <h2 class="text-xl font-bold mb-4">Serviços nesta Categoria ({{ $tipoServico->servicos->count() }})</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($tipoServico->servicos as $servico)
            <div class="bg-white rounded-lg shadow p-4">
                <img src="{{ $servico->imagem_url }}" class="h-40 w-full object-cover rounded mb-3">
                <h3 class="font-bold text-lg">{{ $servico->titulo }}</h3>
                <p class="text-sm text-gray-500">{{ $servico->modelo_mota }}</p>
                <div class="mt-3 flex justify-between items-center">
                    <span class="font-bold">{{ number_format($servico->preco, 2) }} €</span>
                    <a href="{{ route('publico.servico.detalhe', $servico) }}" class="bg-orange-600 text-white px-3 py-1 rounded text-sm">Detalhes</a>
                </div>
            </div>
        @empty
            <p class="text-gray-500">Ainda não existem serviços registados nesta categoria.</p>
        @endforelse
    </div>
@endsection