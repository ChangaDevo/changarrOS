@extends('layouts.default')

@section('title', $document->name)
@php $page_title = 'Documento'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.documents.index') }}">Documentos</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('admin.projects.show', $document->project) }}">
                    {{ $document->project->name }}
                </a>
            </li>
            <li class="breadcrumb-item active">{{ Str::limit($document->name, 30) }}</li>
        </ol>
    </div>

    @foreach(['success' => 'success', 'error' => 'danger', 'info' => 'info', 'warning' => 'warning'] as $key => $type)
        @if(session($key))
        <div class="alert alert-{{ $type }} alert-dismissible fade show">
            {{ session($key) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
    @endforeach

    <div class="row">

        {{-- ── Vista previa ── --}}
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ $document->name }}</h4>
                    <span class="badge badge-{{ $document->status_badge }} light fs-6">
                        {{ $document->status_label }}
                    </span>
                </div>
                <div class="card-body p-0">

                    @if($document->hasExternalUrl())
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $document->external_url }}" allowfullscreen></iframe>
                        </div>

                    @elseif($document->isPdf())
                        <embed src="{{ $document->url }}"
                               type="application/pdf"
                               width="100%" height="650px">

                    @elseif($document->isImage())
                        <img src="{{ $document->url }}"
                             alt="{{ $document->name }}"
                             class="img-fluid w-100"
                             style="max-height:650px;object-fit:contain;background:#f8f9fa;">

                    @elseif($document->isVideo())
                        <video controls class="w-100" style="max-height:500px;background:#000;">
                            <source src="{{ $document->url }}" type="{{ $document->file_type }}">
                            Tu navegador no soporta la reproducción de video.
                        </video>

                    @else
                        <div class="text-center py-5">
                            <i class="material-icons text-muted" style="font-size:64px;">insert_drive_file</i>
                            <p class="text-muted mt-2">Vista previa no disponible para este tipo de archivo.</p>
                            @if($document->file_path)
                            <a href="{{ route('admin.documents.download', $document) }}"
                               class="btn btn-outline-primary btn-sm">
                                <i class="material-icons" style="font-size:16px;vertical-align:middle;">download</i>
                                Descargar archivo
                            </a>
                            @endif
                        </div>
                    @endif

                </div>
                @if($document->file_path && ($document->isPdf() || $document->isImage()))
                <div class="card-footer text-end">
                    <a href="{{ route('admin.documents.download', $document) }}"
                       class="btn btn-outline-secondary btn-sm">
                        <i class="material-icons" style="font-size:16px;vertical-align:middle;">download</i>
                        Descargar
                    </a>
                </div>
                @endif
            </div>
        </div>

        {{-- ── Panel lateral ── --}}
        <div class="col-xl-4">

            {{-- Info del documento --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Información</h4>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small">
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Tipo</span>
                            <strong>{{ $document->type_label }}</strong>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Proyecto</span>
                            <a href="{{ route('admin.projects.show', $document->project) }}"
                               class="text-decoration-none fw-semibold">
                                {{ Str::limit($document->project->name, 20) }}
                            </a>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Cliente</span>
                            <strong>{{ $document->project->client->company_name }}</strong>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Subido por</span>
                            <strong>{{ $document->uploader->name }}</strong>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Versión</span>
                            <strong>v{{ $document->version }}</strong>
                        </li>
                        @if($document->file_size)
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Tamaño</span>
                            <strong>{{ $document->file_size_formatted }}</strong>
                        </li>
                        @endif
                        <li class="d-flex justify-content-between py-2">
                            <span class="text-muted">Fecha</span>
                            <strong>{{ $document->created_at->format('d/m/Y H:i') }}</strong>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Sellado --}}
            @if($document->isSealed())
            <div class="card border-success">
                <div class="card-header">
                    <h4 class="card-title text-success">
                        <i class="material-icons" style="font-size:18px;vertical-align:middle;">verified</i>
                        Documento sellado
                    </h4>
                </div>
                <div class="card-body small">
                    <p class="mb-1">
                        <strong>Aprobado por:</strong> {{ $document->sealer?->name ?? '—' }}
                    </p>
                    <p class="mb-1">
                        <strong>Fecha:</strong>
                        {{ \Carbon\Carbon::parse($document->sealed_at)->format('d/m/Y H:i') }} hrs.
                    </p>
                    <p class="mb-0">
                        <strong>IP:</strong> {{ $document->sealed_ip }}
                    </p>
                    <div class="alert alert-success py-2 mt-3 mb-0 small">
                        Este documento es inmutable. No puede modificarse ni eliminarse.
                    </div>
                </div>
            </div>
            @endif

            {{-- Acciones --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Acciones</h4>
                </div>
                <div class="card-body d-grid gap-2">

                    @if($document->isDraft())
                        {{-- Enviar al cliente --}}
                        <form method="POST" action="{{ route('admin.documents.send', $document) }}">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="material-icons" style="font-size:18px;vertical-align:middle;">send</i>
                                Enviar al cliente para revisión
                            </button>
                        </form>

                        {{-- Editar --}}
                        <a href="{{ route('admin.documents.edit', $document) }}"
                           class="btn btn-outline-primary">
                            <i class="material-icons" style="font-size:18px;vertical-align:middle;">edit</i>
                            Editar nombre
                        </a>

                        {{-- Eliminar --}}
                        <form method="POST" action="{{ route('admin.documents.destroy', $document) }}"
                              onsubmit="return confirm('¿Eliminar este documento? Esta acción no puede deshacerse.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="material-icons" style="font-size:18px;vertical-align:middle;">delete</i>
                                Eliminar
                            </button>
                        </form>

                    @elseif($document->isSent())
                        <div class="alert alert-warning py-2 mb-0 small">
                            <i class="material-icons" style="font-size:16px;vertical-align:middle;">hourglass_top</i>
                            Esperando revisión del cliente.
                        </div>

                    @elseif($document->status === 'rejected')
                        <div class="alert alert-danger py-2 mb-2 small">
                            <i class="material-icons" style="font-size:16px;vertical-align:middle;">undo</i>
                            El cliente solicitó cambios.
                        </div>
                        {{-- Reenviar tras correcciones --}}
                        <form method="POST" action="{{ route('admin.documents.send', $document) }}">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="material-icons" style="font-size:18px;vertical-align:middle;">send</i>
                                Reenviar al cliente
                            </button>
                        </form>

                    @elseif($document->isSealed())
                        <div class="alert alert-success py-2 mb-0 small">
                            Documento aprobado y sellado. No requiere acciones.
                        </div>
                    @endif

                </div>
            </div>

            {{-- Bitácora del documento --}}
            @if($logs->count())
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Historial</h4>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($logs as $log)
                        <li class="list-group-item py-2">
                            <p class="mb-0 small fw-semibold">{{ $log->description }}</p>
                            <small class="text-muted">
                                {{ $log->user?->name ?? 'Sistema' }} ·
                                {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}
                            </small>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

        </div>
    </div>

</div>
@endsection
