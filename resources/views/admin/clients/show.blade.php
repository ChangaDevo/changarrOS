@extends('layouts.default')

@section('title', $client->company_name)
@php $page_title = 'Expediente del cliente'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clientes</a></li>
            <li class="breadcrumb-item active">{{ $client->company_name }}</li>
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

        {{-- ── Columna izquierda: info del cliente ── --}}
        <div class="col-xl-4">

            {{-- Tarjeta principal del cliente --}}
            <div class="card">
                <div class="card-body text-center pt-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white mx-auto mb-3"
                         style="width:80px;height:80px;background:var(--primary);font-size:28px;">
                        {{ strtoupper(substr($client->company_name, 0, 2)) }}
                    </div>
                    <h4 class="fw-bold mb-1">{{ $client->company_name }}</h4>
                    <p class="text-muted mb-2">{{ $client->rfc ?? 'Sin RFC registrado' }}</p>
                    <span class="badge {{ $client->is_active ? 'badge-success' : 'badge-danger' }} light">
                        {{ $client->is_active ? 'Cliente activo' : 'Cliente inactivo' }}
                    </span>

                    <hr>

                    <ul class="list-unstyled text-start small">
                        <li class="mb-2 d-flex gap-2">
                            <i class="material-icons text-primary" style="font-size:18px;">person</i>
                            <div>
                                <span class="text-muted d-block">Contacto</span>
                                <strong>{{ $client->contact_name }}</strong>
                            </div>
                        </li>
                        <li class="mb-2 d-flex gap-2">
                            <i class="material-icons text-primary" style="font-size:18px;">email</i>
                            <div>
                                <span class="text-muted d-block">Correo</span>
                                <strong>{{ $client->contact_email }}</strong>
                            </div>
                        </li>
                        @if($client->contact_phone)
                        <li class="mb-2 d-flex gap-2">
                            <i class="material-icons text-primary" style="font-size:18px;">phone</i>
                            <div>
                                <span class="text-muted d-block">Teléfono</span>
                                <strong>{{ $client->contact_phone }}</strong>
                            </div>
                        </li>
                        @endif
                        @if($client->address)
                        <li class="mb-2 d-flex gap-2">
                            <i class="material-icons text-primary" style="font-size:18px;">location_on</i>
                            <div>
                                <span class="text-muted d-block">Dirección</span>
                                <strong>{{ $client->address }}</strong>
                            </div>
                        </li>
                        @endif
                    </ul>

                    <div class="d-flex gap-2 justify-content-center mt-3">
                        <a href="{{ route('admin.clients.edit', $client) }}"
                           class="btn btn-outline-primary btn-sm">
                            <i class="material-icons" style="font-size:16px;vertical-align:middle;">edit</i>
                            Editar
                        </a>
                        <a href="{{ route('admin.projects.create', ['client_id' => $client->id]) }}"
                           class="btn btn-primary btn-sm">
                            <i class="material-icons" style="font-size:16px;vertical-align:middle;">add</i>
                            Nuevo proyecto
                        </a>
                    </div>
                </div>
            </div>

            {{-- Resumen financiero --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Resumen financiero</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Total pagado</span>
                        <strong class="text-success">
                            ${{ number_format($client->projects->flatMap->payments->where('status','paid')->sum('amount'), 2) }}
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Pendiente de pago</span>
                        <strong class="text-warning">
                            ${{ number_format($client->projects->flatMap->payments->where('status','pending')->sum('amount'), 2) }}
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Proyectos totales</span>
                        <strong>{{ $client->projects->count() }}</strong>
                    </div>
                </div>
            </div>

            {{-- Notas internas --}}
            @if($client->internal_notes)
            <div class="card border-warning">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="material-icons" style="font-size:18px;vertical-align:middle;">lock</i>
                        Notas internas
                    </h4>
                </div>
                <div class="card-body">
                    <p class="mb-0 small">{{ $client->internal_notes }}</p>
                </div>
            </div>
            @endif

        </div>

        {{-- ── Columna derecha: proyectos y documentos ── --}}
        <div class="col-xl-8">

            {{-- Proyectos --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Proyectos</h4>
                    <a href="{{ route('admin.projects.create', ['client_id' => $client->id]) }}"
                       class="btn btn-primary btn-sm">
                        <i class="material-icons" style="font-size:16px;vertical-align:middle;">add</i>
                        Agregar
                    </a>
                </div>
                <div class="card-body">
                    @forelse($client->projects as $project)
                    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <a href="{{ route('admin.projects.show', $project) }}"
                                   class="fw-bold text-dark text-decoration-none">
                                    {{ $project->name }}
                                </a>
                                <span class="badge badge-{{ $project->status_badge }} light">
                                    {{ $project->status_label }}
                                </span>
                            </div>
                            @if($project->description)
                            <p class="text-muted small mb-1">{{ Str::limit($project->description, 80) }}</p>
                            @endif
                            {{-- Barra de progreso de pago --}}
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px;">
                                    <div class="progress-bar bg-primary"
                                         style="width:{{ $project->progress_percent }}%"></div>
                                </div>
                                <small class="text-muted">{{ $project->progress_percent }}% pagado</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <p class="mb-0 fw-bold">${{ number_format($project->total_amount, 0) }}</p>
                            <small class="text-muted">{{ $project->currency }}</small>
                        </div>
                        <a href="{{ route('admin.projects.show', $project) }}"
                           class="btn btn-outline-primary btn-sm">
                            <i class="material-icons" style="font-size:16px;">visibility</i>
                        </a>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="material-icons text-muted" style="font-size:48px;">folder_open</i>
                        <p class="text-muted mt-2">Sin proyectos aún.</p>
                        <a href="{{ route('admin.projects.create', ['client_id' => $client->id]) }}"
                           class="btn btn-primary btn-sm">Crear primer proyecto</a>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Últimos documentos --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Documentos recientes</h4>
                    <a href="{{ route('admin.documents.index', ['client_id' => $client->id]) }}"
                       class="btn btn-outline-secondary btn-sm">Ver todos</a>
                </div>
                <div class="card-body">
                    @php
                        $docs = $client->projects->flatMap->documents->sortByDesc('created_at')->take(5);
                    @endphp
                    @forelse($docs as $doc)
                    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                        <i class="material-icons text-primary" style="font-size:32px;">
                            {{ $doc->type === 'advance' ? 'image' : 'description' }}
                        </i>
                        <div class="flex-grow-1">
                            <a href="{{ route('admin.documents.show', $doc) }}"
                               class="text-dark fw-semibold text-decoration-none">
                                {{ $doc->name }}
                            </a>
                            <p class="mb-0 small text-muted">
                                {{ $doc->project->name }} · {{ $doc->type_label }}
                            </p>
                        </div>
                        <span class="badge badge-{{ $doc->status_badge }} light">{{ $doc->status_label }}</span>
                        <small class="text-muted">{{ $doc->created_at->format('d/m/Y') }}</small>
                    </div>
                    @empty
                    <p class="text-muted text-center py-3">Sin documentos registrados.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
