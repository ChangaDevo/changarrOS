@extends('layouts.default')

@section('title', 'Dashboard')
@php $page_title = 'Dashboard'; @endphp

@section('content')
<div class="container-fluid">

    {{-- Breadcrumb --}}
    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active"><a href="javascript:void(0)">Dashboard</a></li>
        </ol>
    </div>

    {{-- Flash messages --}}
    @foreach(['success' => 'success', 'error' => 'danger', 'info' => 'info'] as $key => $type)
        @if(session($key))
        <div class="alert alert-{{ $type }} alert-dismissible fade show">
            {{ session($key) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
    @endforeach

    {{-- Tarjetas de estadísticas --}}
    <div class="row">
        <div class="col-xl-3 col-sm-6">
            <div class="widget-stat card">
                <div class="card-body p-4">
                    <div class="media ai-icon">
                        <span class="me-3 bgl-primary text-primary">
                            <i class="material-icons" style="font-size:30px">people</i>
                        </span>
                        <div class="media-body">
                            <p class="mb-1">Clientes activos</p>
                            <h4 class="mb-0">{{ $stats['total_clients'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="widget-stat card">
                <div class="card-body p-4">
                    <div class="media ai-icon">
                        <span class="me-3 bgl-warning text-warning">
                            <i class="material-icons" style="font-size:30px">folder_open</i>
                        </span>
                        <div class="media-body">
                            <p class="mb-1">Proyectos activos</p>
                            <h4 class="mb-0">{{ $stats['active_projects'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="widget-stat card">
                <div class="card-body p-4">
                    <div class="media ai-icon">
                        <span class="me-3 bgl-danger text-danger">
                            <i class="material-icons" style="font-size:30px">hourglass_top</i>
                        </span>
                        <div class="media-body">
                            <p class="mb-1">Aprobaciones pendientes</p>
                            <h4 class="mb-0">{{ $stats['pending_approvals'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="widget-stat card">
                <div class="card-body p-4">
                    <div class="media ai-icon">
                        <span class="me-3 bgl-success text-success">
                            <i class="material-icons" style="font-size:30px">payments</i>
                        </span>
                        <div class="media-body">
                            <p class="mb-1">Ingresos este mes</p>
                            <h4 class="mb-0">${{ number_format($monthlyIncome, 0) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Fila principal --}}
    <div class="row">

        {{-- Proyectos activos --}}
        <div class="col-xl-7">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Proyectos activos</h4>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-primary btn-sm">Ver todos</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-responsive-md">
                            <thead>
                                <tr>
                                    <th>Proyecto</th>
                                    <th>Cliente</th>
                                    <th>Estado</th>
                                    <th>Pago</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activeProjects as $project)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.projects.show', $project) }}" class="text-primary fw-bold">
                                            {{ Str::limit($project->name, 28) }}
                                        </a>
                                    </td>
                                    <td>{{ $project->client->company_name }}</td>
                                    <td>
                                        <span class="badge badge-{{ $project->status_badge }} light">
                                            {{ $project->status_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress" style="height:6px;width:70px;">
                                                <div class="progress-bar bg-primary"
                                                     style="width:{{ $project->progress_percent }}%"></div>
                                            </div>
                                            <span class="small">{{ $project->progress_percent }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Sin proyectos activos.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel derecho --}}
        <div class="col-xl-5">

            {{-- Documentos esperando aprobación --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Esperando aprobación</h4>
                    @if($pendingDocuments->count() > 0)
                        <a href="{{ route('admin.documents.index', ['status' => 'sent']) }}"
                           class="btn btn-warning btn-sm">
                            {{ $pendingDocuments->count() }} pendiente(s)
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @forelse($pendingDocuments as $doc)
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <span class="me-3">
                            <i class="material-icons text-warning">description</i>
                        </span>
                        <div class="flex-grow-1">
                            <a href="{{ route('admin.documents.show', $doc) }}"
                               class="text-dark fw-semibold d-block">
                                {{ Str::limit($doc->name, 32) }}
                            </a>
                            <small class="text-muted">{{ $doc->project->client->company_name }}</small>
                        </div>
                        <small class="text-muted text-nowrap">{{ $doc->updated_at->diffForHumans() }}</small>
                    </div>
                    @empty
                    <div class="text-center py-3">
                        <i class="material-icons text-success" style="font-size:36px;">check_circle</i>
                        <p class="text-muted mt-2 mb-0">Sin pendientes 🎉</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Cobros vencidos --}}
            @if($overduePayments->count())
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title text-danger">
                        <i class="material-icons" style="font-size:18px;vertical-align:middle;">warning</i>
                        Cobros vencidos
                    </h4>
                </div>
                <div class="card-body">
                    @foreach($overduePayments as $payment)
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <div>
                            <p class="mb-0 fw-semibold small">{{ $payment->project->client->company_name }}</p>
                            <small class="text-muted">{{ $payment->concept }}</small>
                        </div>
                        <span class="text-danger fw-bold">${{ number_format($payment->amount, 0) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>

</div>{{-- /container-fluid --}}
@endsection