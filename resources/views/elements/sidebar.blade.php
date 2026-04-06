<div class="deznav">
    <div class="deznav-scroll">


        <ul class="metismenu" id="menu">

            @if(auth()->user()->isAdmin())

                <li class="nav-label first">Principal</li>

                <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                    <a class="ai-icon" href="{{ route('admin.dashboard') }}" aria-expanded="false">
                        <i class="material-icons">dashboard</i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.clients*') ? 'mm-active' : '' }}">
                    <a class="ai-icon" href="{{ route('admin.clients.index') }}" aria-expanded="false">
                        <i class="material-icons">people</i>
                        <span class="nav-text">Clientes</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.projects*') ? 'mm-active' : '' }}">
                    <a class="ai-icon" href="{{ route('admin.projects.index') }}" aria-expanded="false">
                        <i class="material-icons">folder_open</i>
                        <span class="nav-text">Proyectos</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.documents*') ? 'mm-active' : '' }}">
                    <a class="ai-icon" href="{{ route('admin.documents.index') }}" aria-expanded="false">
                        <i class="material-icons">description</i>
                        <span class="nav-text">
                            Documentos
                            @php $c = \App\Models\Document::where('status','sent')->count() @endphp
                            @if($c > 0)
                                <span class="badge badge-xs badge-danger ms-2">{{ $c }}</span>
                            @endif
                        </span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.payments*') ? 'mm-active' : '' }}">
                    <a class="ai-icon" href="{{ route('admin.payments.index') }}" aria-expanded="false">
                        <i class="material-icons">payments</i>
                        <span class="nav-text">Pagos</span>
                    </a>
                </li>

                <li class="nav-label">Sistema</li>

                <li class="{{ request()->routeIs('admin.activity*') ? 'mm-active' : '' }}">
                    <a class="ai-icon" href="{{ route('admin.activity') }}" aria-expanded="false">
                        <i class="material-icons">history</i>
                        <span class="nav-text">Bitácora</span>
                    </a>
                </li>

            @else

                <li class="nav-label first">Mi portal</li>

                <li class="{{ request()->routeIs('client.dashboard') ? 'mm-active' : '' }}">
                    <a class="ai-icon" href="{{ route('client.dashboard') }}" aria-expanded="false">
                        <i class="material-icons">dashboard</i>
                        <span class="nav-text">Mi Dashboard</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('client.projects*') ? 'mm-active' : '' }}">
                    <a class="ai-icon" href="{{ route('client.projects.index') }}" aria-expanded="false">
                        <i class="material-icons">folder_open</i>
                        <span class="nav-text">Mis Proyectos</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('client.payments*') ? 'mm-active' : '' }}">
                    <a class="ai-icon" href="{{ route('client.payments.index') }}" aria-expanded="false">
                        <i class="material-icons">receipt_long</i>
                        <span class="nav-text">Mis Pagos</span>
                    </a>
                </li>

            @endif

        </ul>

        {{-- Logout --}}
        <div class="add-menu-sidebar">
            <form method="POST" action="{{ route('logout') }}" id="sidebar-logout">
                @csrf
            </form>
            <a href="javascript:void(0);"
               onclick="document.getElementById('sidebar-logout').submit()"
               class="btn btn-primary btn-block">
                <i class="material-icons" style="font-size:16px;vertical-align:middle;">logout</i>
                Cerrar sesión
            </a>
        </div>

    </div>
</div>