@extends('layouts.oficina')

@section('conteudo')
    <!-- Banner Principal (Apresentação clara do intuito do site) -->
    <div class="relative bg-slate-900 rounded-2xl overflow-hidden mb-8 shadow-xl">
        <img src="https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=1400" alt="Oficina de Motas" class="w-full h-72 md:h-80 object-cover opacity-35">
        <div class="absolute inset-0 flex flex-col justify-center px-6 md:px-12 text-white">
            <span class="text-orange-400 font-bold tracking-wider uppercase text-xs md:text-sm">Especialistas em Duas Rodas na Madeira</span>
            <h1 class="text-3xl md:text-5xl font-extrabold mt-2 leading-tight">Manutenção, Revisão e Reparação de Motas</h1>
            <p class="text-gray-200 mt-3 max-w-2xl text-sm md:text-base">
                Consulte os nossos serviços especializados por modelo de mota, verifique preços transparentes e agende a sua intervenção online em poucos segundos.
            </p>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="#catalogo" class="bg-orange-600 hover:bg-orange-700 text-white font-bold px-5 py-2.5 rounded-lg shadow transition">Ver Serviços</a>
                <a href="{{ route('publico.tipos') }}" class="bg-white/10 hover:bg-white/20 backdrop-blur text-white border border-white/30 font-semibold px-5 py-2.5 rounded-lg transition">Explorar por Especialidade</a>
            </div>
        </div>
    </div>

    <!-- Destaque Aleatório -->
    @if($destaque)
    <div class="bg-white border-l-4 border-orange-600 rounded-xl p-5 mb-8 shadow-md flex flex-col md:flex-row items-center gap-6">
        <img src="{{ $destaque->imagem_url }}" alt="{{ $destaque->titulo }}" class="w-full md:w-64 h-44 object-cover rounded-lg shadow-sm">
        <div class="flex-1">
            <div class="flex items-center gap-2">
                <span class="bg-orange-100 text-orange-800 text-xs uppercase font-bold px-2.5 py-1 rounded-full">⚡ Serviço em Destaque</span>
                <span class="text-xs text-gray-500 font-medium">{{ $destaque->tipoServico->nome }}</span>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 mt-2">{{ $destaque->titulo }}</h2>
            <p class="text-sm font-semibold text-gray-500">Modelo: {{ $destaque->modelo_mota }}</p>
            <p class="text-gray-600 mt-2 text-sm line-clamp-2">{{ $destaque->descricao }}</p>
            <div class="mt-4 flex items-center gap-4">
                <span class="text-2xl font-extrabold text-orange-600">{{ number_format($destaque->preco, 2) }} €</span>
                <a href="{{ route('publico.servico.detalhe', $destaque) }}" class="bg-slate-900 text-white font-semibold px-4 py-2 rounded-lg hover:bg-slate-800 text-sm transition">Ver Detalhes e Marcar →</a>
            </div>
        </div>
    </div>
    @endif

    <!-- Barra de Pesquisa, Filtro e Ordenação -->
    <div id="catalogo" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 mb-8">
        <form method="GET" action="{{ route('home') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-600 mb-1">Pesquisar Serviço / Mota</label>
                <input type="text" name="pesquisa" value="{{ request('pesquisa') }}" placeholder="Ex: Yamaha, Revisão, Travões..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-orange-500 focus:border-orange-500">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-600 mb-1">Especialidade</label>
                <select name="tipo_servico_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-orange-500 focus:border-orange-500">
                    <option value="">Todas as Especialidades</option>
                    @foreach($tiposServico as $tipo)
                        <option value="{{ $tipo->id }}" {{ request('tipo_servico_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-600 mb-1">Ordenar por</label>
                <select name="ordenar_por" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-orange-500 focus:border-orange-500">
                    <option value="created_at" {{ request('ordenar_por') == 'created_at' ? 'selected' : '' }}>Mais Recentes</option>
                    <option value="preco" {{ request('ordenar_por') == 'preco' ? 'selected' : '' }}>Preço (€)</option>
                    <option value="titulo" {{ request('ordenar_por') == 'titulo' ? 'selected' : '' }}>Nome (A-Z)</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" name="ordem" value="asc" class="flex-1 bg-slate-800 text-white font-semibold py-2 px-3 rounded-lg hover:bg-slate-700 text-sm transition">↑ Crescente</button>
                <button type="submit" name="ordem" value="desc" class="flex-1 bg-slate-800 text-white font-semibold py-2 px-3 rounded-lg hover:bg-slate-700 text-sm transition">↓ Decrescente</button>
                <a href="{{ route('home') }}" class="bg-gray-100 border border-gray-300 text-gray-700 font-semibold py-2 px-3 rounded-lg hover:bg-gray-200 text-sm transition">Limpar</a>
            </div>
        </form>
    </div>

    <!-- Catálogo de Serviços -->
    <div class="flex justify-between items-center mb-5">
        <h2 class="text-2xl font-extrabold text-slate-900">Catálogo de Serviços da Oficina</h2>
        <span class="text-sm text-gray-500">{{ $servicos->total() }} serviço(s) disponível(eis)</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($servicos as $servico)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col hover:shadow-md transition">
                <div class="relative">
                    <img src="{{ $servico->imagem_url }}" alt="{{ $servico->titulo }}" class="h-52 w-full object-cover">
                    <span class="absolute top-3 left-3 bg-slate-900/85 text-white text-xs font-semibold px-2.5 py-1 rounded-md">
                        {{ $servico->tipoServico->nome }}
                    </span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $servico->titulo }}</h3>
                        <p class="text-sm text-orange-600 font-semibold mt-0.5">🏍️ {{ $servico->modelo_mota }}</p>
                        <p class="text-gray-600 text-sm mt-2 line-clamp-2">{{ $servico->descricao }}</p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-gray-100 flex justify-between items-center">
                        <div>
                            <span class="text-xs text-gray-400 block">Preço Estimado</span>
                            <span class="text-xl font-extrabold text-slate-900">{{ number_format($servico->preco, 2) }} €</span>
                        </div>
                        <a href="{{ route('publico.servico.detalhe', $servico) }}" class="bg-orange-600 text-white font-semibold px-4 py-2 rounded-lg text-sm hover:bg-orange-700 transition">Ver Detalhes</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white p-8 rounded-xl text-center border border-gray-200">
                <p class="text-gray-500">Nenhum serviço encontrado com esses critérios. Faça login como Admin para adicionar serviços.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $servicos->links() }}
    </div>
@endsection