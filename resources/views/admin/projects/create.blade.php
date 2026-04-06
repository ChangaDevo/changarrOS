@extends('layouts.default')

@section('title', 'Nuevo Proyecto')
@php $page_title = 'Nuevo Proyecto'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.projects.index') }}">Proyectos</a></li>
            <li class="breadcrumb-item active">Nuevo proyecto</li>
        </ol>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Crear nuevo proyecto</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.projects.store') }}">
                        @csrf

                        {{-- Cliente --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Cliente <span class="text-danger">*</span>
                            </label>
                            <select name="client_id"
                                    class="form-select @error('client_id') is-invalid @enderror" required>
                                <option value="">— Selecciona un cliente —</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}"
                                        {{ old('client_id', $selectedClient?->id) == $c->id ? 'selected' : '' }}>
                                        {{ $c->company_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nombre del proyecto <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   placeholder="Ej: Identidad Visual Corporativa" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Descripción</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Describe el alcance del proyecto...">{{ old('description') }}</textarea>
                        </div>

                        <hr class="my-4">

                        <div class="row mb-3">
                            {{-- Estado --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Estado <span class="text-danger">*</span>
                                </label>
                                <select name="status"
                                        class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach($statuses as $key => $info)
                                        <option value="{{ $key }}"
                                            {{ old('status', 'quoting') === $key ? 'selected' : '' }}>
                                            {{ $info['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Moneda --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Moneda</label>
                                <select name="currency" class="form-select">
                                    <option value="MXN" {{ old('currency','MXN') === 'MXN' ? 'selected':'' }}>MXN — Peso mexicano</option>
                                    <option value="USD" {{ old('currency') === 'USD' ? 'selected':'' }}>USD — Dólar americano</option>
                                </select>
                            </div>
                        </div>

                        {{-- Monto total --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Monto total del proyecto</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="total_amount"
                                       class="form-control @error('total_amount') is-invalid @enderror"
                                       value="{{ old('total_amount', 0) }}"
                                       min="0" step="0.01">
                            </div>
                            <div class="form-text">Puedes definirlo después al subir la cotización aprobada.</div>
                            @error('total_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            {{-- Fecha inicio --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Fecha de inicio</label>
                                <input type="date" name="start_date"
                                       class="form-control"
                                       value="{{ old('start_date', now()->format('Y-m-d')) }}">
                            </div>
                            {{-- Fecha estimada de entrega --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Entrega estimada</label>
                                <input type="date" name="estimated_end_date"
                                       class="form-control"
                                       value="{{ old('estimated_end_date') }}">
                            </div>
                        </div>

                        {{-- Notas --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Notas internas</label>
                            <textarea name="notes" class="form-control" rows="2"
                                      placeholder="Notas internas sobre el proyecto...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="material-icons" style="font-size:18px;vertical-align:middle;">save</i>
                                Crear proyecto
                            </button>
                            <a href="{{ route('admin.projects.index') }}"
                               class="btn btn-outline-secondary px-4">Cancelar</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
