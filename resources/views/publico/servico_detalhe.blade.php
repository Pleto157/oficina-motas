@extends('layouts.oficina')

@section('conteudo')
    <div class="bg-white rounded-xl shadow-md overflow-hidden grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
        <div>
            <img src="{{ $servico->imagem_url }}" alt="{{ $servico->titulo }}" class="w-full h-96 object-cover rounded-lg">
        </div>
        <div class="flex flex-col justify-between">
            <div>
                <a href="{{ route('publico.tipo.detalhe', $servico->tipoServico) }}" class="text-sm font-semibold text-orange-600 hover:underline">
                    {{ $servico->tipoServico->nome }}
                </a>
                <h1 class="text-3xl font-bold mt-1">{{ $servico->titulo }}</h1>
                <p class="text-gray-600 mt-1"><strong>Modelo de Mota:</strong> {{ $servico->modelo_mota }}</p>
                <p class="text-2xl font-bold text-slate-900 mt-4">{{ number_format($servico->preco, 2) }} € <span class="text-sm font-normal text-gray-500">(Tempo est.: {{ $servico->tempo_estimado_horas }}h)</span></p>

                <div class="mt-4">
                    <h3 class="font-semibold text-gray-800">Descrição do Trabalho:</h3>
                    <p class="text-gray-600 mt-1">{{ $servico->descricao }}</p>
                </div>

                @if($servico->pecas_incluidas)
                <div class="mt-4">
                    <h3 class="font-semibold text-gray-800">Peças / Consumíveis Incluídos:</h3>
                    <p class="text-gray-600 mt-1">{{ $servico->pecas_incluidas }}</p>
                </div>
                @endif
            </div>

            <!-- Área de Marcação (Apenas Clientes Autenticados) -->
            <div class="mt-6 pt-6 border-t">
                @guest
                    <p class="text-sm text-gray-600 bg-gray-100 p-3 rounded">
                        Quer agendar este serviço? <a href="{{ route('login') }}" class="text-orange-600 font-bold underline">Inicie sessão</a> para fazer uma marcação.
                    </p>
                @else
                    @if(!auth()->user()->is_admin)
                        <h3 class="font-bold text-lg mb-2">Agendar este Serviço</h3>
                        <form method="POST" action="{{ route('marcacoes.store', $servico) }}" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium">Matrícula da Mota *</label>
                                    <input type="text" name="matricula_mota" placeholder="00-AA-00" required class="w-full border-gray-300 rounded text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium">Data Preferencial *</label>
                                    <input type="date" name="data_preferencial" required class="w-full border-gray-300 rounded text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium">Observações (opcional)</label>
                                <input type="text" name="observacoes" placeholder="Ex: Barulho ao travar..." class="w-full border-gray-300 rounded text-sm">
                            </div>
                            <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 rounded">Confirmar Marcação</button>
                        </form>
                    @else
                        <p class="text-sm text-amber-700 bg-amber-50 p-3 rounded">Modo Administrador: pode editar este serviço na área de gestão.</p>
                    @endif
                @endguest
            </div>
        </div>
    </div>

    <!-- Destaque Aleatório no fundo -->
    @if($destaque && $destaque->id !== $servico->id)
    <div class="mt-8 bg-slate-800 text-white p-4 rounded-lg flex items-center justify-between">
        <div>
            <span class="text-xs text-orange-400 uppercase font-bold">Outro Serviço em Destaque</span>
            <p class="font-bold">{{ $destaque->titulo }} - {{ number_format($destaque->preco, 2) }} €</p>
        </div>
        <a href="{{ route('publico.servico.detalhe', $destaque) }}" class="bg-orange-600 px-3 py-1.5 rounded text-sm">Ver</a>
    </div>
    @endif
@endsection