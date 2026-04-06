@extends('layouts.default')

@section('title', 'Detalle de Cobro')
@php $page_title = 'Detalle de Cobro'; @endphp

@section('content')
<div class="container-fluid">

    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Pagos</a></li>
            <li class="breadcrumb-item active">{{ $payment->concept }}</li>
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

    <div class="row justify-content-center">
        <div class="col-xl-7">

            {{-- Tarjeta principal --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ $payment->concept }}</h4>
                    <span class="badge badge-{{ $payment->status_badge }} light fs-6">
                        {{ $payment->status_label }}
                        @if($payment->isOverdue())
                            — <span class="text-danger">VENCIDO</span>
                        @endif
                    </span>
                </div>
                <div class="card-body">

                    {{-- Monto destacado --}}
                    <div class="text-center py-4 mb-3 border rounded"
                         style="background: {{ $payment->isPaid() ? '#d4edda' : '#fff3cd' }}">
                        <p class="mb-1 text-muted small">Monto del cobro</p>
                        <h2 class="mb-0 fw-bold {{ $payment->isPaid() ? 'text-success' : 'text-warning' }}">
                            ${{ number_format($payment->amount, 2) }} {{ $payment->currency }}
                        </h2>
                    </div>

                    <ul class="list-unstyled small">
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Proyecto</span>
                            <a href="{{ route('admin.projects.show', $payment->project) }}"
                               class="fw-semibold text-decoration-none">
                                {{ $payment->project->name }}
                            </a>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Cliente</span>
                            <strong>{{ $payment->project->client->company_name }}</strong>
                        </li>
                        @if($payment->document)
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Cotización vinculada</span>
                            <a href="{{ route('admin.documents.show', $payment->document) }}"
                               class="text-decoration-none">
                                {{ Str::limit($payment->document->name, 25) }}
                            </a>
                        </li>
                        @endif
                        @if($payment->due_date)
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Fecha límite</span>
                            <strong class="{{ $payment->isOverdue() ? 'text-danger' : '' }}">
                                {{ \Carbon\Carbon::parse($payment->due_date)->format('d/m/Y') }}
                            </strong>
                        </li>
                        @endif
                        @if($payment->isPaid())
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Fecha de pago</span>
                            <strong class="text-success">
                                {{ \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y H:i') }}
                            </strong>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Referencia</span>
                            <strong>{{ $payment->payment_reference ?? '—' }}</strong>
                        </li>
                        @endif
                        @if($payment->notes)
                        <li class="py-2">
                            <span class="text-muted d-block mb-1">Notas</span>
                            <p class="mb-0">{{ $payment->notes }}</p>
                        </li>
                        @endif
                    </ul>

                    {{-- Comprobante --}}
                    @if($payment->receipt_path)
                    <div class="mt-3 border rounded p-3">
                        <p class="mb-2 fw-semibold small">
                            <i class="material-icons" style="font-size:16px;vertical-align:middle;">receipt</i>
                            Comprobante de pago
                        </p>
                        <a href="{{ Storage::url($payment->receipt_path) }}"
                           target="_blank" class="btn btn-outline-secondary btn-sm">
                            <i class="material-icons" style="font-size:16px;vertical-align:middle;">visibility</i>
                            Ver comprobante
                        </a>
                    </div>
                    @endif

                </div>
            </div>

            {{-- Confirmar pago (solo si está pendiente) --}}
            @if($payment->isPending())
            <div class="card border-success">
                <div class="card-header">
                    <h4 class="card-title text-success">
                        <i class="material-icons" style="font-size:18px;vertical-align:middle;">check_circle</i>
                        Confirmar pago recibido
                    </h4>
                </div>
                <div class="card-body">
                    <form method="POST"
                          action="{{ route('admin.payments.confirm', $payment) }}"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Referencia del pago <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="reference"
                                   class="form-control @error('reference') is-invalid @enderror"
                                   placeholder="Ej: SPEI-20240106-001, Transferencia, CoDi..."
                                   required>
                            @error('reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Comprobante (opcional)
                            </label>
                            <input type="file" name="receipt"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.pdf">
                            <div class="form-text">JPG, PNG o PDF. Máximo 5 MB.</div>
                        </div>

                        <button type="submit"
                                class="btn btn-success w-100"
                                onclick="return confirm('¿Confirmar que se recibió el pago de ${{ number_format($payment->amount, 2) }} {{ $payment->currency }}?')">
                            <i class="material-icons" style="font-size:18px;vertical-align:middle;">check_circle</i>
                            Confirmar pago recibido
                        </button>
                    </form>
                </div>
            </div>

            {{-- Cancelar cobro --}}
            <div class="text-center mt-2">
                <form method="POST" action="{{ route('admin.payments.destroy', $payment) }}"
                      onsubmit="return confirm('¿Cancelar este cobro? El monto quedará como no cobrado.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-link text-danger btn-sm">
                        Cancelar cobro
                    </button>
                </form>
            </div>
            @endif

        </div>
    </div>

</div>
@endsection
