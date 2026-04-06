@extends('layouts.default')

@section('title', 'Subir Documento')
@php $page_title = 'Subir Documento'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.documents.index') }}">Documentos</a></li>
            <li class="breadcrumb-item active">Subir documento</li>
        </ol>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Subir nuevo documento</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.documents.store') }}"
                          enctype="multipart/form-data">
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

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nombre del documento <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   placeholder="Ej: Cotización #001 — Identidad Visual" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            {{-- Tipo --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Tipo <span class="text-danger">*</span>
                                </label>
                                <select name="type"
                                        class="form-select @error('type') is-invalid @enderror"
                                        required>
                                    @foreach(\App\Models\Document::$types as $key => $info)
                                        <option value="{{ $key }}"
                                            {{ old('type') === $key ? 'selected' : '' }}>
                                            {{ $info['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Descripción --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Descripción</label>
                            <textarea name="description" class="form-control" rows="2"
                                      placeholder="Descripción opcional...">{{ old('description') }}</textarea>
                        </div>

                        <hr class="my-4">

                        {{-- Archivo o URL externa --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Archivo</label>
                            <input type="file" name="file"
                                   class="form-control @error('file') is-invalid @enderror"
                                   accept=".pdf,.jpg,.jpeg,.png,.webp,.mp4,.mov">
                            <div class="form-text">
                                Formatos: PDF, JPG, PNG, WebP, MP4, MOV. Máximo 100 MB.
                            </div>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center my-3">
                            <hr class="flex-grow-1">
                            <span class="px-3 text-muted small">O</span>
                            <hr class="flex-grow-1">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Link externo (YouTube / Vimeo)</label>
                            <input type="url" name="external_url"
                                   class="form-control @error('external_url') is-invalid @enderror"
                                   value="{{ old('external_url') }}"
                                   placeholder="https://youtube.com/watch?v=...">
                            <div class="form-text">Para avances en video alojados en YouTube o Vimeo.</div>
                            @error('external_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="material-icons" style="font-size:18px;vertical-align:middle;">cloud_upload</i>
                                Subir documento
                            </button>
                            <a href="{{ route('admin.documents.index') }}"
                               class="btn btn-outline-secondary px-4">Cancelar</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
