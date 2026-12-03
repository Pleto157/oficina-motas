@extends('layouts.oficina')

@section('conteudo')
    <h1 class="text-2xl font-bold mb-6">Categorias de Serviços</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($tipos as $tipo)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <img src="{{ $tipo->imagem_url }}" alt="{{ $tipo->nome }}" class="h-44 w-full object-cover">
                <div class="p-4">
                    <h2 class="text-xl font-bold">{{ $tipo->nome }}</h2>
                    <p class="text-gray-600 text-sm mt-2">{{ $tipo->descricao }}</p>
                    <div class="mt-4 flex justify-between items-center">
                        <span class="text-xs bg-gray-200 px-2 py-1 rounded">{{ $tipo->servicos_count }} serviços</span>
                        <a href="{{ route('publico.tipo.detalhe', $tipo) }}" class="text-orange-600 font-semibold text-sm hover:underline">Ver Serviços →</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $tipos->links() }}</div>
@endsection