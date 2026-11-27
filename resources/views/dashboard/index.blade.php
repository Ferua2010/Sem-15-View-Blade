@extends('layouts.app')

@section('titulo', 'Painel Geral — SENAI Maintenance Flow')

@section('conteudo')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 10px;">
        <div>
            <h2 style="margin: 0; font-size: 1.4rem;">Painel Executivo de Confiabilidade (TPM)</h2>
            <p style="margin: 4px 0 0; color: #94a3b8; font-size: 0.9rem;">
                Acompanhamento em tempo real do parque fabril e ordens de manutenção.
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('equipamentos.create') }}" class="btn">+ Novo Equipamento</a>
            <a href="{{ route('ordens.create') }}" class="btn btn-success">+ Abrir O.S.</a>
        </div>
    </div>

    {{-- Alerta automatico quando existirem ordens criticas pendentes --}}
    @if($ordensCriticas > 0)
        <x-alert tipo="danger">
            <strong>Atenção Operacional:</strong> Existem {{ $ordensCriticas }} ordem(ns) de serviço com prioridade CRÍTICA aguardando conclusão.
        </x-alert>
    @endif

    @php
        $taxaDisponibilidade = $totalEquipamentos > 0
            ? round(($equipamentosOperando / $totalEquipamentos) * 100) . '%'
            : '0%';
    @endphp

    {{-- Grade de indicadores (KPIs) utilizando o componente Blade card-kpi --}}
    <div class="grid-stats">
        <x-card-kpi
            titulo="Total de Equipamentos"
            :valor="$totalEquipamentos"
            subtitulo="Ativos cadastrados no parque"
            cor="#38bdf8"
        />
        <x-card-kpi
            titulo="Em Operação"
            :valor="$equipamentosOperando"
            :subtitulo="'Disponibilidade: ' . $taxaDisponibilidade"
            cor="#22c55e"
        />
        <x-card-kpi
            titulo="Ordens Abertas"
            :valor="$ordensAbertas"
            subtitulo="Aguardando atendimento"
            cor="#f59e0b"
        />
        <x-card-kpi
            titulo="Emergências Críticas"
            :valor="$ordensCriticas"
            subtitulo="Risco de parada de linha"
            cor="#ef4444"
        />
    </div>

    {{-- Tabela com as 3 ultimas ordens de servico --}}
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 1.05rem;">Últimas Ordens de Serviço Registradas</h3>
            <a href="{{ route('ordens.index') }}" style="color: #38bdf8; text-decoration: none; font-size: 0.85rem; font-weight: 600;">
                Ver todas &rarr;
            </a>
        </div>

        @forelse($ultimasOrdens as $ordem)
            @if($loop->first)
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Código</th>
                            <th>Título</th>
                            <th>Equipamento</th>
                            <th>Prioridade</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
            @endif

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><code>{{ $ordem->codigo }}</code></td>
                <td>{{ $ordem->titulo }}</td>
                <td>{{ $ordem->equipamento->tag }} — {{ $ordem->equipamento->nome }}</td>
                <td><x-badge-prioridade :nivel="$ordem->prioridade" /></td>
                <td><x-badge-status :status="$ordem->status" /></td>
                <td>
                    <a href="{{ route('ordens.show', $ordem) }}" style="color: #38bdf8; text-decoration: none; font-weight: 600;">
                        Detalhes
                    </a>
                </td>
            </tr>

            @if($loop->last)
                    </tbody>
                </table>
            @endif
        @empty
            <div style="margin-top: 15px;">
                <x-alert tipo="info">
                    Nenhuma ordem de serviço cadastrada até o momento. Cadastre um equipamento e abra sua primeira O.S.
                </x-alert>
            </div>
        @endforelse
    </div>
@endsection
