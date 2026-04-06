@extends('layouts.default')

@section('title', 'Mi Dashboard')
@php $page_title = 'Mi Dashboard'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Mi Dashboard</li>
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
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body py-3">
                    <h4 class="mb-0 text-white">Hola, {{ auth()->user()->name }} 👋</h4>
                    <p class="mb-0 opacity-75">{{ $client->company_name }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($pendingDocuments->count() || $pendingPayments->count())
    <div class="row">
        @if($pendingDocuments->count())
        <div class="col-md-6">
            <div class="alert alert-warning d-flex align-items-center gap-2">
                <i class="material-icons">hourglass_top</i>
                <div>
                    <strong>{{ $pendingDocuments->count() }} documento(s)</strong> esperan tu aprobación.
                </div>
            </div>
        </div>
        @endif
        @if($pendingPayments->count())
        <div class="col-md-6">
            <div class="alert alert-danger d-flex align-items-center gap-2">
                <i class="material-icons">payments</i>
                <div>
                    <strong>Pagos pendientes:</strong>
                    ${{ number_format($pendingPayments->sum('amount'), 2) }} MXN
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif

    <div class="row">

        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Pendientes de aprobación</h4>
                </div>
                <div class="card-body">
                    @forelse($pendingDocuments as $doc)
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <span class="me-3">
                            <i class="material-icons text-warning fs-3">description</i>
                        </span>
                        <div class="flex-grow-1">
                            <p class="mb-0 fw-semibold">{{ $doc->name }}</p>
                            <small class="text-muted">{{ $doc->project->name }} · {{ $doc->type_label }}</small>
                        </div>
                        <a href="{{ route('client.documents.show', $doc) }}"
                           class="btn btn-warning btn-xs">Revisar</a>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="material-icons text-success" style="font-size:48px;">check_circle</i>
                        <p class="text-muted mt-2">Sin pendientes 🎉</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Mis proyectos activos</h4>
                    <a href="{{ route('client.projects.index') }}" class="btn btn-primary btn-sm">Ver todos</a>
                </div>
                <div class="card-body">
                    @forelse($client->activeProjects as $project)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <a href="{{ route('client.projects.show', $project) }}"
                                   class="fw-bold text-dark">{{ $project->name }}</a>
                                @if($project->estimated_end_date)
                                <br><small class="text-muted">
                                    <i class="material-icons" style="font-size:12px;vertical-align:middle;">calendar_today</i>
                                    Entrega: {{ \Carbon\Carbon::parse($project->estimated_end_date)->format('d/m/Y') }}
                                </small>
                                @endif
                            </div>
                            <span class="badge badge-{{ $project->status_badge }} light">
                                {{ $project->status_label }}
                            </span>
                        </div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-primary"
                                 style="width:{{ $project->progress_percent }}%"></div>
                        </div>
                        <small class="text-muted">{{ $project->progress_percent }}% pagado</small>
                    </div>
                    @empty
                    <p class="text-muted text-center py-4">Sin proyectos activos.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>{{-- /container-fluid --}}
@endsection