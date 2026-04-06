<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mi Portal') — Changarrito</title>

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root { --brand: #FF6B35; }
        .portal-sidebar { width: 240px; min-height: 100vh; background: #1a1d2e; position: fixed; left: 0; top: 0; }
        .portal-sidebar .logo-area { padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,.1); }
        .portal-sidebar .logo-area h6 { color: #fff; margin: 0; font-size: .95rem; font-weight: 700; }
        .portal-sidebar .logo-area small { color: rgba(255,255,255,.45); font-size: .75rem; }
        .portal-sidebar nav a { display: flex; align-items: center; gap: 10px; padding: 11px 20px;
            color: rgba(255,255,255,.6); text-decoration: none; font-size: .9rem; transition: all .2s; }
        .portal-sidebar nav a:hover, .portal-sidebar nav a.active { color: #fff; background: rgba(255,255,255,.08); }
        .portal-sidebar nav a i { font-size: 1.1rem; }
        .portal-main { margin-left: 240px; padding: 0; }
        .portal-topbar { background: #fff; border-bottom: 1px solid #e9ecef;
            padding: 14px 28px; display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100; }
        .portal-content { padding: 28px; }
        @media (max-width: 768px) {
            .portal-sidebar { display: none; }
            .portal-main { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body style="background:#f4f6fa;">

{{-- ═══ Sidebar del cliente ═══ --}}
<div class="portal-sidebar">
    <div class="logo-area">
        <h6>Changarrito OS</h6>
        <small>Portal del cliente</small>
    </div>
    <nav class="mt-2">
        <a href="{{ route('client.dashboard') }}"
           class="{{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Mi Dashboard
        </a>
        <a href="{{ route('client.projects.index') }}"
           class="{{ request()->routeIs('client.projects*') ? 'active' : '' }}">
            <i class="bi bi-folder2-open"></i> Mis Proyectos
        </a>
        <a href="{{ route('client.payments.index') }}"
           class="{{ request()->routeIs('client.payments*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Mis Pagos
        </a>
    </nav>
</div>

{{-- ═══ Contenido ═══ --}}
<div class="portal-main">

    {{-- Topbar --}}
    <div class="portal-topbar">
        <div>
            <h6 class="mb-0 fw-bold">@yield('page-title', 'Mi Portal')</h6>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-box-arrow-right me-1"></i> Salir
                </button>
            </form>
        </div>
    </div>

    {{-- Flash messages --}}
    <div class="px-4 pt-3">
        @foreach(['success' => 'success', 'error' => 'danger', 'info' => 'info', 'warning' => 'warning'] as $key => $type)
            @if(session($key))
                <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                    {{ session($key) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach
    </div>

    <div class="portal-content">
        @yield('content')
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
