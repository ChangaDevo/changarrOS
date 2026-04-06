<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') — Changarrito OS</title>

    {{-- W3Admin CSS (rutas de la plantilla) --}}
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-select/css/bootstrap-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @stack('styles')
</head>
<body>

{{-- ═══ Nav Header (W3Admin) ═══ --}}
<div class="nav-header">
    <a href="{{ route('admin.dashboard') }}" class="brand-logo">
        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
            <rect width="32" height="32" rx="8" fill="#FF6B35"/>
            <text x="6" y="23" font-size="18" font-weight="700" fill="white">C</text>
        </svg>
        <div class="brand-title">
            <span class="brand-sub-title">Sistema</span>
            Changarrito OS
        </div>
    </a>

    <div class="nav-control">
        <div class="hamburger"><span class="line"></span><span class="line"></span><span class="line"></span></div>
    </div>
</div>

{{-- ═══ Header ═══ --}}
<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">

                {{-- Breadcrumb --}}
                <div class="header-left">
                    <div class="dashboard_bar">@yield('page-title', 'Dashboard')</div>
                </div>

                {{-- Notificaciones + Perfil --}}
                <ul class="navbar-nav header-right">

                    {{-- Alertas pendientes --}}
                    @php
                        $pendingDocs = \App\Models\Document::where('status', 'sent')->count();
                    @endphp
                    @if($pendingDocs > 0)
                    <li class="nav-item">
                        <a href="{{ route('admin.documents.index', ['status' => 'sent']) }}" class="nav-link position-relative">
                            <i class="bi bi-bell fs-5"></i>
                            <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">{{ $pendingDocs }}</span>
                        </a>
                    </li>
                    @endif

                    {{-- Perfil --}}
                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="{{ auth()->user()->avatar_url }}" width="40" height="40"
                                 class="rounded-circle" alt="{{ auth()->user()->name }}">
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="px-3 py-2 border-bottom">
                                <p class="mb-0 fw-semibold">{{ auth()->user()->name }}</p>
                                <small class="text-muted">{{ auth()->user()->email }}</small>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger mt-1">
                                    <i class="bi bi-box-arrow-right me-2"></i> Cerrar sesión
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>

{{-- ═══ Sidebar ═══ --}}
<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">

            <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.clients*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.clients.index') }}">
                    <i class="bi bi-people-fill"></i>
                    <span class="nav-text">Clientes</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.projects*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.projects.index') }}">
                    <i class="bi bi-folder2-open"></i>
                    <span class="nav-text">Proyectos</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.documents*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.documents.index') }}">
                    <i class="bi bi-file-earmark-text-fill"></i>
                    <span class="nav-text">Documentos</span>
                    @if(isset($pendingDocs) && $pendingDocs > 0)
                        <span class="badge badge-sm badge-danger ms-1">{{ $pendingDocs }}</span>
                    @endif
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.payments*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.payments.index') }}">
                    <i class="bi bi-cash-coin"></i>
                    <span class="nav-text">Pagos</span>
                </a>
            </li>

            <li class="menu-title mt-3">
                <span>Sistema</span>
            </li>

            <li class="{{ request()->routeIs('admin.activity*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.activity') }}">
                    <i class="bi bi-clock-history"></i>
                    <span class="nav-text">Bitácora</span>
                </a>
            </li>

        </ul>
    </div>
</div>

{{-- ═══ Contenido principal ═══ --}}
<div class="content-body">
    <div class="container-fluid">

        {{-- Flash Messages --}}
        @foreach(['success' => 'success', 'error' => 'danger', 'info' => 'info', 'warning' => 'warning'] as $key => $type)
            @if(session($key))
                <div class="alert alert-{{ $type }} alert-dismissible fade show mt-3" role="alert">
                    {{ session($key) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach

        @yield('content')
    </div>
</div>

{{-- ═══ Footer ═══ --}}
<div class="footer">
    <div class="copyright">
        <p>Changarrito OS &copy; {{ date('Y') }} — Todos los derechos reservados</p>
    </div>
</div>

{{-- W3Admin JS --}}
<script src="{{ asset('vendor/global/global.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/metismenu/js/metisMenu.min.js') }}"></script>
<script src="{{ asset('vendor/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('js/dz.app.js') }}"></script>

@stack('scripts')
</body>
</html>
