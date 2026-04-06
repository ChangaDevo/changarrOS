@extends('layouts.default')

@section('title', 'Generar Cobro')
@php $page_title = 'Generar Cobro'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Pagos</a></li>
            <li class="breadcrumb-item active">Generar cobro</li>
        </ol>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-7">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Generar nuevo cobro</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.payments.store') }}">
                        @csrf

                        {{-- Proyecto --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Proyecto <span class="text-danger">*</span>
                            </label>
                            <select name="project_id"
                                    class="form-select @error('project_id') is-invalid @enderror"
                                    required>
                                <option value="">— Selecciona un proyecto —</option>
                                @foreach($projects as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('project_id', $selectedProject?->id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->client->company_name }} — {{ $p->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('project_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Concepto --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Concepto <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="concept"
                                   class="form-control @error('concept') is-invalid @enderror"
                                   value="{{ old('concept') }}"
                                   placeholder="Ej: Anticipo 50%, Pago parcial, Liquidación final"
                                   required>
                            @error('concept')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            {{-- Monto --}}
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">
                                    Monto <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="amount"
                                           class="form-control @error('amount') is-invalid @enderror"
                                           value="{{ old('amount') }}"
                                           min="0.01" step="0.01"
                                           placeholder="0.00" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            {{-- Moneda --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Moneda</label>
                                <select name="currency" class="form-select">
                                    <option value="MXN" {{ old('currency','MXN') === 'MXN' ? 'selected':'' }}>MXN</option>
                                    <option value="USD" {{ old('currency') === 'USD' ? 'selected':'' }}>USD</option>
                                </select>
                            </div>
                        </div>

                        {{-- Fecha límite --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Fecha límite de pago</label>
                            <input type="date" name="due_date"
                                   class="form-control"
                                   value="{{ old('due_date') }}">
                            <div class="form-text">Opcional. Se usará para alertas de vencimiento.</div>
                        </div>

                        {{-- Documento relacionado --}}
                        @if($selectedProject)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Vincular a cotización (opcional)</label>
                            <select name="document_id" class="form-select">
                                <option value="">Sin documento vinculado</option>
                                @foreach($selectedProject->documents->where('type','quote') as $doc)
                                    <option value="{{ $doc->id }}"
                                        {{ old('document_id') == $doc->id ? 'selected' : '' }}>
                                        {{ $doc->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        {{-- Notas --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Notas</label>
                            <textarea name="notes" class="form-control" rows="2"
                                      placeholder="Instrucciones de pago o notas adicionales...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="material-icons" style="font-size:18px;vertical-align:middle;">add_card</i>
                                Generar cobro
                            </button>
                            <a href="{{ route('admin.payments.index') }}"
                               class="btn btn-outline-secondary px-4">Cancelar</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
