@extends('layouts.app')

@section('titulo', $titulo . ' — SENAI Maintenance Flow')

@push('styles')
    <style>
        .ficha-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-top: 20px; }
        .ficha-item { background: #0f172a; padding: 14px; border-radius: 6px; border: 1px solid #334155; }
        .ficha-item span { display: block; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; font-weight: 600; margin-bottom: 6px; }
        .ficha-item strong { font-size: 0.98rem; color: #f8fafc; }
        .btn-secundario { background: #334155; color: #e2e8f0; }
        .btn-perigo { background: #991b1b; color: #fecaca; }
    </style>
@endpush

@section('conteudo')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px;">
            <div>
                <span style="font-size: 0.8rem; color: #38bdf8; font-weight: 700;">FICHA TÉCNICA DE MANUTENÇÃO</span>
                <h2 style="margin: 4px 0 0; font-size: 1.35rem;">{{ $ordem->codigo }} — {{ $ordem->titulo }}</h2>
            </div>
            <div style="display: flex; gap: 8px; align-items: center;">
                <x-badge-prioridade :nivel="$ordem->prioridade" />
                <x-badge-status :status="$ordem->status" />
            </div>
        </div>

        @if($ordem->prioridade === 'CRITICA' && $ordem->status !== 'CONCLUIDA')
            <div style="margin-top: 16px;">
                <x-alert tipo="danger">
                    <strong>Risco de Parada de Linha:</strong> Esta ordem de serviço possui prioridade CRÍTICA e requer ação imediata.
                </x-alert>
            </div>
        @endif

        <div class="ficha-grid">
            <div class="ficha-item">
                <span>Tipo de Manutenção</span>
                <strong>{{ $ordem->tipo }}</strong>
            </div>
            <div class="ficha-item">
                <span>Técnico Responsável</span>
                <strong>{{ $ordem->tecnico }}</strong>
            </div>
            <div class="ficha-item">
                <span>Data de Abertura</span>
                <strong>{{ $ordem->data_abertura }}</strong>
            </div>
            <div class="ficha-item">
                <span>Prazo Limite</span>
                <strong>{{ $ordem->prazo_limite }}</strong>
            </div>
        </div>

        @isset($equipamento)
            <h3 style="margin: 26px 0 10px; font-size: 1.05rem; color: #38bdf8;">Equipamento Vinculado</h3>
            <div class="ficha-grid" style="margin-top: 0;">
                <div class="ficha-item">
                    <span>Tag Patrimônio</span>
                    <strong>{{ $equipamento->tag }}</strong>
                </div>
                <div class="ficha-item">
                    <span>Equipamento</span>
                    <strong>{{ $equipamento->nome }}</strong>
                </div>
                <div class="ficha-item">
                    <span>Setor Fabril</span>
                    <strong>{{ $equipamento->setor }}</strong>
                </div>
                <div class="ficha-item">
                    <span>Criticidade / Status</span>
                    <div style="display: flex; gap: 6px; margin-top: 4px;">
                        <x-badge-prioridade :nivel="$equipamento->criticidade" />
                        <x-badge-status :status="$equipamento->status" />
                    </div>
                </div>
            </div>
        @endisset

        <div style="margin-top: 26px; display: flex; flex-wrap: wrap; gap: 10px;">
            @unless($ordem->status === 'CONCLUIDA')
                <a href="{{ route('ordens.edit', $ordem) }}" class="btn btn-success">Atualizar / Concluir Ordem</a>
            @else
                <a href="{{ route('ordens.edit', $ordem) }}" class="btn">Editar Ordem</a>
            @endunless

            <a href="{{ route('ordens.index') }}" class="btn btn-secundario">Voltar para Lista</a>

            <form action="{{ route('ordens.destroy', $ordem) }}" method="POST" id="form-excluir-os">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-perigo">Excluir O.S.</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('form-excluir-os')?.addEventListener('submit', function (evento) {
            if (!confirm('Deseja realmente excluir esta Ordem de Serviço?')) {
                evento.preventDefault();
            }
        });
    </script>
@endpush
