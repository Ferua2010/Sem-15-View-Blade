{{-- Sub-view reutilizavel de filtros por status de ordem de servico --}}
@php
    $opcoesStatus = [
        ''             => 'Todas',
        'ABERTA'       => 'Abertas',
        'EM_ANDAMENTO' => 'Em Andamento',
        'CONCLUIDA'    => 'Concluídas',
    ];
    $ativo = strtoupper((string) ($filtroAtivo ?? ''));
@endphp

<div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin: 16px 0; padding: 12px; background: #0f172a; border-radius: 6px; border: 1px solid #334155;">
    <span style="font-size: 0.82rem; color: #94a3b8; font-weight: 600; margin-right: 6px;">Filtrar por status:</span>

    @foreach($opcoesStatus as $valor => $rotulo)
        @php
            $selecionado = $ativo === $valor;
        @endphp
        <a
            href="{{ $valor === '' ? route('ordens.index') : route('ordens.index', ['status' => $valor]) }}"
            style="padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.82rem; font-weight: 600; border: 1px solid {{ $selecionado ? '#38bdf8' : '#334155' }}; background: {{ $selecionado ? '#0284c7' : '#1e293b' }}; color: {{ $selecionado ? '#ffffff' : '#cbd5e1' }};"
        >
            {{ $rotulo }}
        </a>
    @endforeach
</div>
