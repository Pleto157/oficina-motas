@extends('layouts.oficina')

@section('conteudo')
    <h1 class="text-2xl font-bold mb-6">
        {{ auth()->user()->is_admin ? 'Gestão de Marcações da Oficina' : 'As Minhas Marcações' }}
    </h1>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-slate-800 text-white">
                <tr>
                    @if(auth()->user()->is_admin)
                        <th class="px-4 py-3 text-left text-xs uppercase">Cliente</th>
                    @endif
                    <th class="px-4 py-3 text-left text-xs uppercase">Serviço</th>
                    <th class="px-4 py-3 text-left text-xs uppercase">Matrícula</th>
                    <th class="px-4 py-3 text-left text-xs uppercase">Data</th>
                    <th class="px-4 py-3 text-left text-xs uppercase">Observações</th>
                    <th class="px-4 py-3 text-left text-xs uppercase">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($marcacoes as $marcacao)
                    <tr>
                        @if(auth()->user()->is_admin)
                            <td class="px-4 py-3 text-sm font-medium">{{ $marcacao->user->name }}</td>
                        @endif
                        <td class="px-4 py-3 text-sm">{{ $marcacao->servico->titulo }}</td>
                        <td class="px-4 py-3 text-sm font-mono font-bold">{{ $marcacao->matricula_mota }}</td>
                        <td class="px-4 py-3 text-sm">{{ \Carbon\Carbon::parse($marcacao->data_preferencial)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $marcacao->observacoes ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if(auth()->user()->is_admin)
                                <form method="POST" action="{{ route('admin.marcacoes.estado', $marcacao) }}" class="flex gap-2">
                                    @csrf @method('PATCH')
                                    <select name="estado" class="text-xs border-gray-300 rounded">
                                        <option value="Pendente" {{ $marcacao->estado == 'Pendente' ? 'selected' : '' }}>Pendente</option>
                                        <option value="Em Reparação" {{ $marcacao->estado == 'Em Reparação' ? 'selected' : '' }}>Em Reparação</option>
                                        <option value="Concluída" {{ $marcacao->estado == 'Concluída' ? 'selected' : '' }}>Concluída</option>
                                    </select>
                                    <button type="submit" class="bg-slate-700 text-white px-2 py-1 rounded text-xs">OK</button>
                                </form>
                            @else
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-orange-100 text-orange-800">{{ $marcacao->estado }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Nenhuma marcação registada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $marcacoes->links() }}</div>
@endsection