@extends('layouts.default')

@section('title', 'Clientes')
@php $page_title = 'Clientes'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Clientes</li>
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

    {{-- Buscador y botón nuevo --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body py-3">
                    <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
                        <div class="input-group" style="max-width:320px;">
                            <span class="input-group-text">
                                <i class="material-icons" style="font-size:18px;">search</i>
                            </span>
                            <input type="text" name="search" class="form-control"
                                   placeholder="Buscar por empresa, contacto o RFC..."
                                   value="{{ request('search') }}">
                        </div>
                        <select name="status" class="form-select" style="max-width:160px;">
                            <option value="">Todos</option>
                            <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Activos</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactivos</option>
                        </select>
                        <button type="submit" class="btn btn-outline-primary">Filtrar</button>
                        @if(request('search') || request('status'))
                            <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                        @endif
                        <div class="ms-auto">
                            <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
                                <i class="material-icons" style="font-size:18px;vertical-align:middle;">person_add</i>
                                Nuevo cliente
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid de clientes --}}
    <div class="row">
        @forelse($clients as $client)
        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-3">
                            {{-- Avatar con iniciales --}}
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                 style="width:52px;height:52px;min-width:52px;background:var(--primary);font-size:18px;">
                                {{ strtoupper(substr($client->company_name, 0, 2)) }}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $client->company_name }}</h6>
                                <small class="text-muted">{{ $client->rfc ?? 'Sin RFC' }}</small>
                            </div>
                        </div>
                        <span class="badge {{ $client->is_active ? 'badge-success' : 'badge-danger' }} light">
                            {{ $client->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>

                    <ul class="list-unstyled mb-3 small">
                        <li class="mb-1">
                            <i class="material-icons text-muted" style="font-size:15px;vertical-align:middle;">person</i>
                            {{ $client->contact_name }}
                        </li>
                        <li class="mb-1">
                            <i class="material-icons text-muted" style="font-size:15px;vertical-align:middle;">email</i>
                            {{ $client->contact_email }}
                        </li>
                        @if($client->contact_phone)
                        <li>
                            <i class="material-icons text-muted" style="font-size:15px;vertical-align:middle;">phone</i>
                            {{ $client->contact_phone }}
                        </li>
                        @endif
                    </ul>

                    <div class="d-flex align-items-center justify-content-between border-top pt-3">
                        <div class="text-center">
                            <p class="mb-0 fw-bold">{{ $client->activeProjects->count() }}</p>
                            <small class="text-muted">Proyectos</small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.clients.show', $client) }}"
                               class="btn btn-primary btn-sm">
                                <i class="material-icons" style="font-size:16px;vertical-align:middle;">folder_open</i>
                                Expediente
                            </a>
                            <a href="{{ route('admin.clients.edit', $client) }}"
                               class="btn btn-outline-secondary btn-sm">
                                <i class="material-icons" style="font-size:16px;vertical-align:middle;">edit</i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="material-icons text-muted" style="font-size:64px;">people_outline</i>
                    <h5 class="mt-3">No hay clientes registrados</h5>
                    <p class="text-muted">Crea tu primer cliente para comenzar.</p>
                    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
                        Crear primer cliente
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Paginación --}}
    <div class="d-flex justify-content-center mt-2">
        {{ $clients->links() }}
    </div>

</div>
@endsection
