@extends('layouts.default')

@section('title', 'Editar Proyecto')
@php $page_title = 'Editar Proyecto'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.projects.index') }}">Proyectos</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.projects.show', $project) }}">{{ $project->name }}</a></li>
            <li class="breadcrumb-item active">Editar</li>
        </ol>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Editar — {{ $project->name }}</h4>
                    <span class="badge badge-{{ $project->status_badge }} light">
                        {{ $project->status_label }}
                    </span>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.projects.update', $project) }}">
                        @csrf
                        @method('PUT')

                        {{-- Cliente (solo lectura) --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Cliente</label>
                            <input type="text" class="form-control"
                                   value="{{ $project->client->company_name }}" disabled>
                            <div class="form-text">El cliente no puede cambiarse una vez creado el proyecto.</div>
                        </div>

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nombre del proyecto <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $project->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Descripción</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $project->description) }}</textarea>
                        </div>

                        <hr class="my-4">

                        <div class="row mb-3">
                            {{-- Estado --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Estado <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select" required>
                                    @foreach($statuses as $key => $info)
                                        <option value="{{ $key }}"
                                            {{ old('status', $project->status) === $key ? 'selected' : '' }}>
                                            {{ $info['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Monto --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Monto total</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="total_amount"
                                           class="form-control"
                                           value="{{ old('total_amount', $project->total_amount) }}"
                                           min="0" step="0.01">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Fecha de inicio</label>
                                <input type="date" name="start_date" class="form-control"
                                       value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Entrega estimada</label>
                                <input type="date" name="estimated_end_date" class="form-control"
                                       value="{{ old('estimated_end_date', $project->estimated_end_date ? \Carbon\Carbon::parse($project->estimated_end_date)->format('Y-m-d') : '') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Fecha real de entrega</label>
                                <input type="date" name="actual_end_date" class="form-control"
                                       value="{{ old('actual_end_date', $project->actual_end_date ? \Carbon\Carbon::parse($project->actual_end_date)->format('Y-m-d') : '') }}">
                            </div>
                        </div>

                        {{-- Notas --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Notas internas</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes', $project->notes) }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="material-icons" style="font-size:18px;vertical-align:middle;">save</i>
                                Guardar cambios
                            </button>
                            <a href="{{ route('admin.projects.show', $project) }}"
                               class="btn btn-outline-secondary px-4">Cancelar</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
