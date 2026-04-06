@extends('layouts.default')

@section('title', $project->name)
@php $page_title = 'Detalle del Proyecto'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.projects.index') }}">Proyectos</a></li>
            <li class="breadcrumb-item active">{{ $project->name }}</li>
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

        {{-- ── Columna izquierda ── --}}
        <div class="col-xl-4">

            {{-- Info general --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ $project->name }}</h4>
                    <span class="badge badge-{{ $project->status_badge }} light">
                        {{ $project->status_label }}
                    </span>
                </div>
                <div class="card-body">

                    @if($project->description)
                    <p class="text-muted small mb-3">{{ $project->description }}</p>
                    @endif

                    <ul class="list-unstyled small mb-3">
                        <li class="d-flex gap-2 mb-2">
                            <i class="material-icons text-primary" style="font-size:18px;">business</i>
                            <div>
                                <span class="text-muted d-block">Cliente</span>
                                <a href="{{ route('admin.clients.show', $project->client) }}"
                                   class="fw-bold text-dark text-decoration-none">
                                    {{ $project->client->company_name }}
                                </a>
                            </div>
                        </li>
                        @if($project->start_date)
                        <li class="d-flex gap-2 mb-2">
                            <i class="material-icons text-primary" style="font-size:18px;">calendar_today</i>
                            <div>
                                <span class="text-muted d-block">Inicio</span>
                                <strong>{{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}</strong>
                            </div>
                        </li>
                        @endif
                        @if($project->estimated_end_date)
                        <li class="d-flex gap-2 mb-2">
                            <i class="material-icons text-primary" style="font-size:18px;">event</i>
                            <div>
                                <span class="text-muted d-block">Entrega estimada</span>
                                <strong class="{{ \Carbon\Carbon::parse($project->estimated_end_date)->isPast() && $project->status !== 'finished' ? 'text-danger' : '' }}">
                                    {{ \Carbon\Carbon::parse($project->estimated_end_date)->format('d/m/Y') }}
                                </strong>
                            </div>
                        </li>
                        @endif
                    </ul>

                    {{-- Progreso financiero --}}
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted">Avance de pago</small>
                            <small class="fw-bold">{{ $project->progress_percent }}%</small>
                        </div>
                        <div class="progress mb-2" style="height:8px;">
                            <div class="progress-bar bg-primary"
                                 style="width:{{ $project->progress_percent }}%"></div>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="text-success">
                                Pagado: ${{ number_format($project->total_paid, 2) }}
                            </span>
                            <span class="text-warning">
                                Pendiente: ${{ number_format($project->total_pending, 2) }}
                            </span>
                        </div>
                        <div class="text-center mt-2 border-top pt-2">
                            <span class="fw-bold">Total: ${{ number_format($project->total_amount, 2) }} {{ $project->currency }}</span>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.projects.edit', $project) }}"
                           class="btn btn-outline-primary btn-sm flex-grow-1">
                            <i class="material-icons" style="font-size:16px;vertical-align:middle;">edit</i>
                            Editar
                        </a>
                    </div>
                </div>
            </div>

            {{-- Acciones rápidas --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Acciones rápidas</h4>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('admin.documents.create', ['project_id' => $project->id]) }}"
                       class="btn btn-outline-primary btn-sm">
                        <i class="material-icons" style="font-size:16px;vertical-align:middle;">upload_file</i>
                        Subir documento
                    </a>
                    <a href="{{ route('admin.payments.create', ['project_id' => $project->id]) }}"
                       class="btn btn-outline-success btn-sm">
                        <i class="material-icons" style="font-size:16px;vertical-align:middle;">add_card</i>
                        Generar cobro
                    </a>
                </div>
            </div>

        </div>

        {{-- ── Columna derecha ── --}}
        <div class="col-xl-8">

            {{-- Documentos del proyecto --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Documentos</h4>
                    <a href="{{ route('admin.documents.create', ['project_id' => $project->id]) }}"
                       class="btn btn-primary btn-sm">
                        <i class="material-icons" style="font-size:16px;vertical-align:middle;">add</i>
                        Subir
                    </a>
                </div>
                <div class="card-body">
                    @forelse($project->documents as $doc)
                    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                        <i class="material-icons text-primary" style="font-size:36px;">
                            {{ $doc->isImage() ? 'image' : ($doc->isPdf() ? 'picture_as_pdf' : 'description') }}
                        </i>
                        <div class="flex-grow-1">
                            <a href="{{ route('admin.documents.show', $doc) }}"
                               class="fw-semibold text-dark text-decoration-none d-block">
                                {{ $doc->name }}
                            </a>
                            <small class="text-muted">
                                {{ $doc->type_label }} · v{{ $doc->version }} · {{ $doc->file_size_formatted }}
                            </small>
                        </div>
                        <span class="badge badge-{{ $doc->status_badge }} light">
                            {{ $doc->status_label }}
                        </span>
                        <small class="text-muted">{{ $doc->created_at->format('d/m/Y') }}</small>

                        {{-- Acción: enviar al cliente si es borrador --}}
                        @if($doc->isDraft())
                        <form method="POST" action="{{ route('admin.documents.send', $doc) }}">
                            @csrf
                            <button type="submit" class="btn btn-warning btn-xs"
                                    title="Enviar al cliente">
                                <i class="material-icons" style="font-size:14px;">send</i>
                            </button>
                        </form>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="material-icons text-muted" style="font-size:48px;">description</i>
                        <p class="text-muted mt-2">Sin documentos aún.</p>
                        <a href="{{ route('admin.documents.create', ['project_id' => $project->id]) }}"
                           class="btn btn-primary btn-sm">Subir primer documento</a>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Pagos del proyecto --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Cobros y pagos</h4>
                    <a href="{{ route('admin.payments.create', ['project_id' => $project->id]) }}"
                       class="btn btn-success btn-sm">
                        <i class="material-icons" style="font-size:16px;vertical-align:middle;">add</i>
                        Generar cobro
                    </a>
                </div>
                <div class="card-body">
                    @forelse($project->payments as $payment)
                    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;min-width:42px;
                                    background:{{ $payment->isPaid() ? '#d4edda' : '#fff3cd' }}">
                            <i class="material-icons"
                               style="font-size:20px;color:{{ $payment->isPaid() ? '#155724' : '#856404' }}">
                                {{ $payment->isPaid() ? 'check_circle' : 'hourglass_top' }}
                            </i>
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-0 fw-semibold">{{ $payment->concept }}</p>
                            <small class="text-muted">
                                @if($payment->isPaid())
                                    Pagado el {{ \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y') }}
                                    @if($payment->payment_reference)
                                        · Ref: {{ $payment->payment_reference }}
                                    @endif
                                @elseif($payment->due_date)
                                    Vence: {{ \Carbon\Carbon::parse($payment->due_date)->format('d/m/Y') }}
                                    @if($payment->isOverdue())
                                        <span class="text-danger fw-bold">(VENCIDO)</span>
                                    @endif
                                @else
                                    Sin fecha límite
                                @endif
                            </small>
                        </div>
                        <strong class="{{ $payment->isPaid() ? 'text-success' : 'text-warning' }}">
                            ${{ number_format($payment->amount, 2) }}
                        </strong>
                        <span class="badge badge-{{ $payment->status_badge }} light">
                            {{ $payment->status_label }}
                        </span>
                        @if($payment->isPending())
                        <a href="{{ route('admin.payments.show', $payment) }}"
                           class="btn btn-success btn-xs">Confirmar</a>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="material-icons text-muted" style="font-size:48px;">payments</i>
                        <p class="text-muted mt-2">Sin cobros generados.</p>
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
