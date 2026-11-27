@extends('layouts.app')

@section('titulo', $titulo . ' — SENAI Maintenance Flow')

@push('styles')
    <style>
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-top: 18px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { font-size: 0.85rem; color: #cbd5e1; font-weight: 600; }
        .form-group input, .form-group select { background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 5px; padding: 10px 12px; font-size: 0.9rem; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #38bdf8; }
        .form-actions { margin-top: 22px; display: flex; gap: 10px; }
        .btn-secundario { background: #334155; color: #e2e8f0; }
    </style>
@endpush

@section('conteudo')
    <div class="card">
        <h2 style="margin: 0 0 12px; font-size: 1.3rem;">{{ $titulo }}</h2>

        @if($errors->any())
            <x-alert tipo="danger">
                <strong>Corrija os erros abaixo:</strong>
                <ul style="margin: 8px 0 0; padding-left: 18px;">
                    @foreach($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <form action="{{ route('ordens.update', $ordem) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group full">
                    <label for="titulo">Título / Descrição Curta *</label>
                    <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $ordem->titulo) }}" minlength="5" required>
                </div>

                <div class="form-group">
                    <label for="equipamento_id">Equipamento *</label>
                    <select id="equipamento_id" name="equipamento_id" required>
                        @foreach($equipamentos as $equipamento)
                            <option value="{{ $equipamento->id }}" @selected((string) old('equipamento_id', $ordem->equipamento_id) === (string) $equipamento->id)>
                                {{ $equipamento->tag }} — {{ $equipamento->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tipo">Tipo de Manutenção *</label>
                    <select id="tipo" name="tipo" required>
                        @foreach(['PREVENTIVA' => 'Preventiva', 'CORRETIVA' => 'Corretiva', 'PREDITIVA' => 'Preditiva'] as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('tipo', $ordem->tipo) === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="prioridade">Prioridade *</label>
                    <select id="prioridade" name="prioridade" required>
                        @foreach(['BAIXA' => 'Baixa', 'MEDIA' => 'Média', 'ALTA' => 'Alta', 'CRITICA' => 'Crítica'] as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('prioridade', $ordem->prioridade) === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status da Ordem *</label>
                    <select id="status" name="status" required>
                        @foreach(['ABERTA' => 'Aberta', 'EM_ANDAMENTO' => 'Em Andamento', 'CONCLUIDA' => 'Concluída'] as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('status', $ordem->status) === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tecnico">Técnico Responsável *</label>
                    <input type="text" id="tecnico" name="tecnico" value="{{ old('tecnico', $ordem->tecnico) }}" required>
                </div>

                <div class="form-group">
                    <label for="prazo_limite">Prazo Limite *</label>
                    <input type="date" id="prazo_limite" name="prazo_limite" value="{{ old('prazo_limite', $ordem->prazo_limite) }}" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">Salvar Alterações</button>
                <a href="{{ route('ordens.show', $ordem) }}" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
