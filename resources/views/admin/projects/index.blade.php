@extends('layouts.default')

@section('title', 'Proyectos')
@php $page_title = 'Proyectos'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Proyectos</li>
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

    {{-- Filtros --}}
    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
                <div class="input-group" style="max-width:280px;">
                    <span class="input-group-text">
                        <i class="material-icons" style="font-size:18px;">search</i>
                    </span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Buscar proyecto..."
                           value="{{ request('search') }}">
                </div>

                <select name="status" class="form-select" style="max-width:180px;">
                    <option value="">Todos los estados</option>
                    @foreach($statuses as $key => $info)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                            {{ $info['label'] }}
                        </option>
                    @endforeach
                </select>

                <select name="client_id" class="form-select" style="max-width:200px;">
                    <option value="">Todos los clientes</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" {{ request('client_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->company_name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-outline-primary">Filtrar</button>
                @if(request()->hasAny(['search','status','client_id']))
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif

                <div class="ms-auto">
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                        <i class="material-icons" style="font-size:18px;vertical-align:middle;">add</i>
                        Nuevo proyecto
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla de proyectos --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Proyecto</th>
                            <th>Cliente</th>
                            <th>Estado</th>
                            <th>Monto</th>
                            <th>Avance pago</th>
                            <th>Entrega est.</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                        <tr>
                            <td>
                                <a href="{{ route('admin.projects.show', $project) }}"
                                   class="fw-bold text-dark text-decoration-none">
                                    {{ $project->name }}
                                </a>
                                @if($project->hasPendingApprovals())
                                    <span class="badge badge-warning light ms-1">
                                        <i class="material-icons" style="font-size:11px;vertical-align:middle;">hourglass_top</i>
                                        Pendiente
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.clients.show', $project->client) }}"
                                   class="text-muted text-decoration-none">
                                    {{ $project->client->company_name }}
                                </a>
                            </td>
                            <td>
                                <span class="badge badge-{{ $project->status_badge }} light">
                                    {{ $project->status_label }}
                                </span>
                            </td>
                            <td>${{ number_format($project->total_amount, 0) }} {{ $project->currency }}</td>
                            <td style="min-width:140px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:6px;">
                                        <div class="progress-bar bg-primary"
                                             style="width:{{ $project->progress_percent }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ $project->progress_percent }}%</small>
                                </div>
                            </td>
                            <td>
                                @if($project->estimated_end_date)
                                    <small class="{{ \Carbon\Carbon::parse($project->estimated_end_date)->isPast() && $project->status !== 'finished' ? 'text-danger' : 'text-muted' }}">
                                        {{ \Carbon\Carbon::parse($project->estimated_end_date)->format('d/m/Y') }}
                                    </small>
                                @else
                                    <small class="text-muted">—</small>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('admin.projects.show', $project) }}"
                                       class="btn btn-primary btn-xs">
                                        <i class="material-icons" style="font-size:14px;">visibility</i>
                                    </a>
                                    <a href="{{ route('admin.projects.edit', $project) }}"
                                       class="btn btn-outline-secondary btn-xs">
                                        <i class="material-icons" style="font-size:14px;">edit</i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="material-icons text-muted d-block" style="font-size:48px;">folder_open</i>
                                <p class="text-muted mt-2">No hay proyectos que mostrar.</p>
                                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
                                    Crear primer proyecto
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $projects->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
