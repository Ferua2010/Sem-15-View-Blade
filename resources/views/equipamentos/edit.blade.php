@extends('layouts.app')

@section('titulo', $titulo . ' — SENAI Maintenance Flow')

@push('styles')
    <style>
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-top: 18px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 0.85rem; color: #cbd5e1; font-weight: 600; }
        .form-group input, .form-group select { background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 5px; padding: 10px 12px; font-size: 0.9rem; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #38bdf8; }
        .form-actions { margin-top: 22px; display: flex; gap: 10px; }
        .btn-secundario { background: #334155; color: #e2e8f0; }
        .btn-secundario:hover { background: #475569; }
    </style>
@endpush

@section('conteudo')
    <div class="card">
        <h2 style="margin: 0 0 12px; font-size: 1.3rem;">{{ $titulo }}: {{ $equipamento->tag }}</h2>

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

        <form action="{{ route('equipamentos.update', $equipamento) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="tag">Tag do Patrimônio *</label>
                    <input type="text" id="tag" name="tag" value="{{ old('tag', $equipamento->tag) }}" required>
                </div>

                <div class="form-group">
                    <label for="nome">Nome do Equipamento *</label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome', $equipamento->nome) }}" required>
                </div>

                <div class="form-group">
                    <label for="setor">Setor Fabril *</label>
                    <input type="text" id="setor" name="setor" value="{{ old('setor', $equipamento->setor) }}" required>
                </div>

                <div class="form-group">
                    <label for="criticidade">Criticidade *</label>
                    <select id="criticidade" name="criticidade" required>
                        @foreach(['BAIXA' => 'Baixa', 'MEDIA' => 'Média', 'ALTA' => 'Alta', 'CRITICA' => 'Crítica'] as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('criticidade', $equipamento->criticidade) === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status Operacional *</label>
                    <select id="status" name="status" required>
                        @foreach(['OPERANDO' => 'Operando', 'MANUTENCAO' => 'Em Manutenção', 'PARADO' => 'Parado'] as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('status', $equipamento->status) === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">Atualizar Equipamento</button>
                <a href="{{ route('equipamentos.index') }}" class="btn btn-secundario">Voltar</a>
            </div>
        </form>
    </div>
@endsection
