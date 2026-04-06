@extends('layouts.default')

@section('title', 'Pagos')
@php $page_title = 'Pagos'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Pagos</li>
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

    {{-- Tarjetas resumen --}}
    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="widget-stat card">
                <div class="card-body p-4">
                    <div class="media ai-icon">
                        <span class="me-3 bgl-warning text-warning">
                            <i class="material-icons" style="font-size:30px;">hourglass_top</i>
                        </span>
                        <div class="media-body">
                            <p class="mb-1">Por cobrar</p>
                            <h4 class="mb-0">${{ number_format($totalPending, 2) }} MXN</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="widget-stat card">
                <div class="card-body p-4">
                    <div class="media ai-icon">
                        <span class="me-3 bgl-success text-success">
                            <i class="material-icons" style="font-size:30px;">payments</i>
                        </span>
                        <div class="media-body">
                            <p class="mb-1">Cobrado este mes</p>
                            <h4 class="mb-0">${{ number_format($totalPaidMonth, 2) }} MXN</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">

                <select name="status" class="form-select" style="max-width:180px;">
                    <option value="">Todos los estados</option>
                    @foreach(\App\Models\Payment::$statuses as $key => $info)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                            {{ $info['label'] }}
                        </option>
                    @endforeach
                </select>

                <select name="project_id" class="form-select" style="max-width:230px;">
                    <option value="">Todos los proyectos</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->client->company_name }} — {{ Str::limit($p->name, 22) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-outline-primary">Filtrar</button>
                @if(request()->hasAny(['status','project_id']))
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif

                <div class="ms-auto">
                    <a href="{{ route('admin.payments.create') }}" class="btn btn-primary">
                        <i class="material-icons" style="font-size:18px;vertical-align:middle;">add_card</i>
                        Generar cobro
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
                            <th>Concepto</th>
                            <th>Proyecto / Cliente</th>
                            <th>Monto</th>
                            <th>Estado</th>
                            <th>Vencimiento</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr class="{{ $payment->isOverdue() ? 'table-danger' : '' }}">
                            <td>
                                <p class="mb-0 fw-semibold">{{ $payment->concept }}</p>
                                @if($payment->isPaid() && $payment->payment_reference)
                                    <small class="text-muted">Ref: {{ $payment->payment_reference }}</small>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.projects.show', $payment->project) }}"
                                   class="text-dark text-decoration-none d-block">
                                    {{ Str::limit($payment->project->name, 25) }}
                                </a>
                                <small class="text-muted">
                                    {{ $payment->project->client->company_name }}
                                </small>
                            </td>
                            <td>
                                <strong class="{{ $payment->isPaid() ? 'text-success' : 'text-warning' }}">
                                    ${{ number_format($payment->amount, 2) }}
                                </strong>
                                <small class="text-muted d-block">{{ $payment->currency }}</small>
                            </td>
                            <td>
                                <span class="badge badge-{{ $payment->status_badge }} light">
                                    {{ $payment->status_label }}
                                </span>
                                @if($payment->isOverdue())
                                    <span class="badge badge-danger light ms-1">Vencido</span>
                                @endif
                            </td>
                            <td>
                                @if($payment->isPaid())
                                    <small class="text-success">
                                        Pagado el {{ \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y') }}
                                    </small>
                                @elseif($payment->due_date)
                                    <small class="{{ $payment->isOverdue() ? 'text-danger fw-bold' : 'text-muted' }}">
                                        {{ \Carbon\Carbon::parse($payment->due_date)->format('d/m/Y') }}
                                    </small>
                                @else
                                    <small class="text-muted">Sin fecha límite</small>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.payments.show', $payment) }}"
                                   class="btn btn-primary btn-xs">
                                    <i class="material-icons" style="font-size:14px;">visibility</i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="material-icons text-muted d-block" style="font-size:48px;">payments</i>
                                <p class="text-muted mt-2">No hay cobros registrados.</p>
                                <a href="{{ route('admin.payments.create') }}" class="btn btn-primary btn-sm">
                                    Generar primer cobro
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $payments->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
