@extends('layouts.default')

@section('title', 'Nuevo Cliente')
@php $page_title = 'Nuevo Cliente'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clientes</a></li>
            <li class="breadcrumb-item active">Nuevo cliente</li>
        </ol>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Crear expediente de cliente</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.clients.store') }}">
                        @csrf

                        <h5 class="mb-3 text-primary">
                            <i class="material-icons" style="font-size:18px;vertical-align:middle;">business</i>
                            Datos de la empresa
                        </h5>

                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Nombre de la empresa <span class="text-danger">*</span></label>
                                <input type="text" name="company_name"
                                       class="form-control @error('company_name') is-invalid @enderror"
                                       value="{{ old('company_name') }}"
                                       placeholder="Ej: Mi Empresa S.A. de C.V." required>
                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">RFC</label>
                                <input type="text" name="rfc"
                                       class="form-control @error('rfc') is-invalid @enderror"
                                       value="{{ old('rfc') }}"
                                       placeholder="Ej: EMP210101ABC"
                                       maxlength="13">
                                @error('rfc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dirección</label>
                            <textarea name="address" class="form-control" rows="2"
                                      placeholder="Calle, número, colonia, ciudad, estado">{{ old('address') }}</textarea>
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
                                       value="{{ old('contact_name') }}"
                                       placeholder="Nombre completo" required>
                                @error('contact_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Teléfono</label>
                                <input type="text" name="contact_phone"
                                       class="form-control"
                                       value="{{ old('contact_phone') }}"
                                       placeholder="+52 614 000 0000">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Correo electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="contact_email"
                                   class="form-control @error('contact_email') is-invalid @enderror"
                                   value="{{ old('contact_email') }}"
                                   placeholder="correo@empresa.com" required>
                            @error('contact_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Este correo será el usuario de acceso al portal del cliente.</div>
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3 text-primary">
                            <i class="material-icons" style="font-size:18px;vertical-align:middle;">lock</i>
                            Acceso al portal
                        </h5>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Contraseña <span class="text-danger">*</span></label>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Mínimo 8 caracteres" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Confirmar contraseña <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation"
                                       class="form-control"
                                       placeholder="Repite la contraseña" required>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3 text-primary">
                            <i class="material-icons" style="font-size:18px;vertical-align:middle;">sticky_note_2</i>
                            Notas internas
                        </h5>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Notas (solo visibles para el estudio)</label>
                            <textarea name="internal_notes" class="form-control" rows="3"
                                      placeholder="Información interna sobre el cliente...">{{ old('internal_notes') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="material-icons" style="font-size:18px;vertical-align:middle;">save</i>
                                Crear cliente
                            </button>
                            <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary px-4">
                                Cancelar
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
