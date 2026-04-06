@extends('layouts.default')

@section('title', 'Editar Cliente')
@php $page_title = 'Editar Cliente'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clientes</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.clients.show', $client) }}">{{ $client->company_name }}</a></li>
            <li class="breadcrumb-item active">Editar</li>
        </ol>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Editar expediente — {{ $client->company_name }}</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.clients.update', $client) }}">
                        @csrf
                        @method('PUT')

                        <h5 class="mb-3 text-primary">
                            <i class="material-icons" style="font-size:18px;vertical-align:middle;">business</i>
                            Datos de la empresa
                        </h5>

                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Nombre de la empresa <span class="text-danger">*</span></label>
                                <input type="text" name="company_name"
                                       class="form-control @error('company_name') is-invalid @enderror"
                                       value="{{ old('company_name', $client->company_name) }}" required>
                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">RFC</label>
                                <input type="text" name="rfc"
                                       class="form-control @error('rfc') is-invalid @enderror"
                                       value="{{ old('rfc', $client->rfc) }}"
                                       maxlength="13">
                                @error('rfc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dirección</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $client->address) }}</textarea>
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3 text-primary">
                            <i class="material-icons" style="font-size:18px;vertical-align:middle;">person</i>
                            Datos del contacto
                        </h5>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nombre del contacto <span class="text-danger">*</span></label>
                                <input type="text" name="contact_name"
                                       class="form-control @error('contact_name') is-invalid @enderror"
                                       value="{{ old('contact_name', $client->contact_name) }}" required>
                                @error('contact_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Teléfono</label>
                                <input type="text" name="contact_phone"
                                       class="form-control"
                                       value="{{ old('contact_phone', $client->contact_phone) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Correo electrónico</label>
                            <input type="email" class="form-control"
                                   value="{{ $client->contact_email }}" disabled>
                            <div class="form-text">El correo no puede modificarse. Es el usuario de acceso al portal.</div>
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3 text-primary">
                            <i class="material-icons" style="font-size:18px;vertical-align:middle;">sticky_note_2</i>
                            Notas internas
                        </h5>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Notas (solo visibles para el estudio)</label>
                            <textarea name="internal_notes" class="form-control" rows="3">{{ old('internal_notes', $client->internal_notes) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active"
                                       id="is_active" value="1"
                                       {{ old('is_active', $client->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Cliente activo</label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="material-icons" style="font-size:18px;vertical-align:middle;">save</i>
                                Guardar cambios
                            </button>
                            <a href="{{ route('admin.clients.show', $client) }}"
                               class="btn btn-outline-secondary px-4">Cancelar</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
