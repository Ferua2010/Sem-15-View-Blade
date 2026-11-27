@extends('layouts.app')

@section('titulo', $titulo . ' — SENAI Maintenance Flow')

@push('styles')
    <style>
        .linha-par { background: rgba(15, 23, 42, 0.45); }
        .acoes-inline { display: flex; gap: 6px; align-items: center; }
        .btn-ver { background: #0284c7; color: #ffffff; padding: 5px 9px; border-radius: 4px; text-decoration: none; font-size: 0.76rem; font-weight: 600; }
        .btn-editar { background: #334155; color: #e2e8f0; padding: 5px 9px; border-radius: 4px; text-decoration: none; font-size: 0.76rem; font-weight: 600; }
        .btn-excluir { background: #991b1b; color: #fecaca; padding: 5px 9px; border-radius: 4px; border: none; cursor: pointer; font-size: 0.76rem; font-weight: 600; }
    </style>
@endpush

@section('conteudo')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="margin: 0; font-size: 1.3rem;">{{ $titulo }}</h2>
                <p style="margin: 4px 0 0; color: #94a3b8; font-size: 0.85rem;">
                    Exibindo {{ $ordens->count() }} registro(s)
                    @if($filtroAtivo !== '')
                        — filtro ativo: <strong>{{ strtoupper($filtroAtivo) }}</strong>
                    @endif
                </p>
            </div>
            <a href="{{ route('ordens.create') }}" class="btn btn-success">+ Abrir Nova O.S.</a>
        </div>

        {{-- Inclusao da sub-view de filtros via @include --}}
        @include('partials._barra_filtro', ['filtroAtivo' => $filtroAtivo])

        @forelse($ordens as $ordem)
            @if($loop->first)
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Código</th>
                            <th>Título</th>
                            <th>Equipamento</th>
                            <th>Tipo</th>
                            <th>Prioridade</th>
                            <th>Status</th>
                            <th>Prazo</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
            @endif

            <tr class="{{ $loop->even ? 'linha-par' : '' }}">
                <td>{{ $loop->iteration }}</td>
                <td><code>{{ $ordem->codigo }}</code></td>
                <td>{{ $ordem->titulo }}</td>
                <td>{{ $ordem->equipamento->tag }} — {{ $ordem->equipamento->nome }}</td>
                <td>{{ $ordem->tipo }}</td>
                <td><x-badge-prioridade :nivel="$ordem->prioridade" /></td>
                <td><x-badge-status :status="$ordem->status" /></td>
                <td>{{ $ordem->prazo_limite }}</td>
                <td>
                    <div class="acoes-inline">
                        <a href="{{ route('ordens.show', $ordem) }}" class="btn-ver">Ficha</a>
                        <a href="{{ route('ordens.edit', $ordem) }}" class="btn-editar">Editar</a>
                        <form action="{{ route('ordens.destroy', $ordem) }}" method="POST" onsubmit="return confirm('Confirma a exclusão da ordem {{ $ordem->codigo }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-excluir">Excluir</button>
                        </form>
                    </div>
                </td>
            </tr>

            @if($loop->last)
                    </tbody>
                </table>
            @endif
        @empty
            <x-alert tipo="info">
                Nenhuma ordem de serviço encontrada para os critérios selecionados.
            </x-alert>
        @endforelse
    </div>
@endsection
