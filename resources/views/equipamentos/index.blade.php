@extends('layouts.app')

@section('titulo', $titulo . ' — SENAI Maintenance Flow')

@push('styles')
    <style>
        .linha-par { background: rgba(15, 23, 42, 0.45); }
        .acoes-inline { display: flex; gap: 8px; align-items: center; }
        .btn-editar { background: #334155; color: #e2e8f0; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.78rem; font-weight: 600; }
        .btn-editar:hover { background: #475569; }
        .btn-excluir { background: #991b1b; color: #fecaca; padding: 5px 10px; border-radius: 4px; border: none; cursor: pointer; font-size: 0.78rem; font-weight: 600; }
        .btn-excluir:hover { background: #b91c1c; }
    </style>
@endpush

@section('conteudo')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="margin: 0; font-size: 1.3rem;">{{ $titulo }}</h2>
                <p style="margin: 4px 0 0; color: #94a3b8; font-size: 0.85rem;">
                    Total cadastrado: {{ $equipamentos->count() }} equipamento(s)
                </p>
            </div>
            <a href="{{ route('equipamentos.create') }}" class="btn btn-success">+ Cadastrar Equipamento</a>
        </div>

        @forelse($equipamentos as $equipamento)
            @if($loop->first)
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tag Patrimônio</th>
                            <th>Nome do Equipamento</th>
                            <th>Setor</th>
                            <th>Criticidade</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
            @endif

            <tr class="{{ $loop->even ? 'linha-par' : '' }}">
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $equipamento->tag }}</strong></td>
                <td>{{ $equipamento->nome }}</td>
                <td>{{ $equipamento->setor }}</td>
                <td><x-badge-prioridade :nivel="$equipamento->criticidade" /></td>
                <td><x-badge-status :status="$equipamento->status" /></td>
                <td>
                    <div class="acoes-inline">
                        <a href="{{ route('equipamentos.edit', $equipamento) }}" class="btn-editar">Editar</a>

                        <form action="{{ route('equipamentos.destroy', $equipamento) }}" method="POST" onsubmit="return confirm('Confirma a remoção do equipamento {{ $equipamento->tag }}?');">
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
            <div style="margin-top: 20px;">
                <x-alert tipo="info">
                    Nenhum equipamento industrial cadastrado no parque fabril. Clique em <strong>+ Cadastrar Equipamento</strong> para começar.
                </x-alert>
            </div>
        @endforelse
    </div>
@endsection
