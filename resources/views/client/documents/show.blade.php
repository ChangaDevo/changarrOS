@extends('layouts.default')

@section('title', $document->name)
@php $page_title = 'Revisar documento'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('client.projects.show', $document->project) }}">
                    {{ $document->project->name }}
                </a>
            </li>
            <li class="breadcrumb-item active">Revisar documento</li>
        </ol>
    </div>

    @foreach(['success' => 'success', 'error' => 'danger', 'info' => 'info'] as $key => $type)
        @if(session($key))
        <div class="alert alert-{{ $type }} alert-dismissible fade show">
            {{ session($key) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
    @endforeach

    <div class="row">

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
                        <embed src="{{ $document->url }}" type="application/pdf" width="100%" height="600px">
                    @elseif($document->isImage())
                        <img src="{{ $document->url }}" alt="{{ $document->name }}"
                             class="img-fluid w-100"
                             style="max-height:600px;object-fit:contain;background:#f8f9fa;">
                    @elseif($document->isVideo())
                        <video controls class="w-100" style="max-height:500px;background:#000;">
                            <source src="{{ $document->url }}" type="{{ $document->file_type }}">
                        </video>
                    @else
                        <div class="text-center py-5">
                            <i class="material-icons text-muted" style="font-size:64px;">insert_drive_file</i>
                            <p class="text-muted mt-2">Vista previa no disponible.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4">

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Información</h4>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Tipo</span>
                            <strong>{{ $document->type_label }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Proyecto</span>
                            <strong>{{ $document->project->name }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Subido por</span>
                            <strong>{{ $document->uploader->name }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Fecha</span>
                            <strong>{{ $document->created_at->format('d/m/Y H:i') }}</strong>
                        </li>
                        @if($document->file_size)
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Tamaño</span>
                            <strong>{{ $document->file_size_formatted }}</strong>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            @if($document->isSent())
            <div class="card border-warning">
                <div class="card-header">
                    <h4 class="card-title">Tu decisión</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        Revisa el documento completo antes de decidir.
                        <strong>Al aprobar, queda sellado digitalmente y no puede modificarse.</strong>
                    </p>
                    <form method="POST" action="{{ route('client.documents.approve', $document) }}"
                          onsubmit="return confirm('¿Confirmas la aprobación?\n\nEste documento quedará sellado con tu nombre, fecha y hora. Esta acción no puede deshacerse.')">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 mb-2">
                            <i class="material-icons" style="font-size:18px;vertical-align:middle;">verified</i>
                            Aprobar y Sellar
                        </button>
                    </form>
                    <form method="POST" action="{{ route('client.documents.reject', $document) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="material-icons" style="font-size:18px;vertical-align:middle;">undo</i>
                            Solicitar cambios
                        </button>
                    </form>
                </div>
            </div>

            @elseif($document->isSealed())
            <div class="card border-success">
                <div class="card-body text-center py-4">
                    <i class="material-icons text-success" style="font-size:56px;">verified</i>
                    <h5 class="mt-2 fw-bold">Documento sellado</h5>
                    <p class="text-muted small mb-1">Aprobado el {{ $document->sealed_at->format('d/m/Y') }}</p>
                    <p class="text-muted small mb-0">a las {{ $document->sealed_at->format('H:i') }} hrs.</p>
                </div>
            </div>

            @elseif($document->status === 'rejected')
            <div class="card border-danger">
                <div class="card-body text-center py-4">
                    <i class="material-icons text-danger" style="font-size:56px;">cancel</i>
                    <h5 class="mt-2">Cambios solicitados</h5>
                    <p class="text-muted small">El estudio revisará tus comentarios.</p>
                </div>
            </div>
            @endif

        </div>
    </div>

</div>{{-- /container-fluid --}}
@endsection