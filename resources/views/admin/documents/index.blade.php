@extends('layouts.default')

@section('title', 'Documentos')
@php $page_title = 'Documentos'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Documentos</li>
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

                <select name="status" class="form-select" style="max-width:180px;">
                    <option value="">Todos los estados</option>
                    @foreach(\App\Models\Document::$statuses as $key => $info)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                            {{ $info['label'] }}
                        </option>
                    @endforeach
                </select>

                <select name="type" class="form-select" style="max-width:180px;">
                    <option value="">Todos los tipos</option>
                    @foreach(\App\Models\Document::$types as $key => $info)
                        <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>
                            {{ $info['label'] }}
                        </option>
                    @endforeach
                </select>

                <select name="project_id" class="form-select" style="max-width:220px;">
                    <option value="">Todos los proyectos</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->client->company_name }} — {{ Str::limit($p->name, 25) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-outline-primary">Filtrar</button>
                @if(request()->hasAny(['status','type','project_id']))
                    <a href="{{ route('admin.documents.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif

                <div class="ms-auto">
                    <a href="{{ route('admin.documents.create') }}" class="btn btn-primary">
                        <i class="material-icons" style="font-size:18px;vertical-align:middle;">upload_file</i>
                        Subir documento
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Documento</th>
                            <th>Proyecto / Cliente</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Tamaño</th>
                            <th>Fecha</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $doc)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="material-icons text-primary">
                                        {{ $doc->isImage() ? 'image' : ($doc->isPdf() ? 'picture_as_pdf' : ($doc->isVideo() ? 'videocam' : 'description')) }}
                                    </i>
                                    <div>
                                        <a href="{{ route('admin.documents.show', $doc) }}"
                                           class="fw-semibold text-dark text-decoration-none d-block">
                                            {{ Str::limit($doc->name, 35) }}
                                        </a>
                                        <small class="text-muted">v{{ $doc->version }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.projects.show', $doc->project) }}"
                                   class="text-dark text-decoration-none d-block">
                                    {{ Str::limit($doc->project->name, 25) }}
                                </a>
                                <small class="text-muted">{{ $doc->project->client->company_name }}</small>
                            </td>
                            <td>
                                <span class="badge badge-primary light">{{ $doc->type_label }}</span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $doc->status_badge }} light">
                                    {{ $doc->status_label }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">{{ $doc->file_size_formatted }}</small>
                            </td>
                            <td>
                                <small class="text-muted">{{ $doc->created_at->format('d/m/Y') }}</small>
                            </td>
                            <td class="text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('admin.documents.show', $doc) }}"
                                       class="btn btn-primary btn-xs" title="Ver">
                                        <i class="material-icons" style="font-size:14px;">visibility</i>
                                    </a>
                                    @if($doc->isDraft())
                                    <form method="POST" action="{{ route('admin.documents.send', $doc) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-xs" title="Enviar al cliente">
                                            <i class="material-icons" style="font-size:14px;">send</i>
                                        </button>
                                    </form>
                                    @endif
                                    @if(!$doc->isSealed())
                                    <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}"
                                          onsubmit="return confirm('¿Eliminar este documento?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs" title="Eliminar">
                                            <i class="material-icons" style="font-size:14px;">delete</i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="material-icons text-muted d-block" style="font-size:48px;">description</i>
                                <p class="text-muted mt-2">No hay documentos que mostrar.</p>
                                <a href="{{ route('admin.documents.create') }}" class="btn btn-primary btn-sm">
                                    Subir primer documento
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $documents->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
