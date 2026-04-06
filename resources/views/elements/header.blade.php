<div class="chatbox">
    <div class="chatbox-close"></div>
    <div class="custom-tab-1">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#notes">Notes</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#alerts">Alerts</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#chat">Chat</a>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade active show" id="chat">
                <div class="card mb-sm-3 mb-md-0 contacts_card dz-chat-user-box">
                    <div class="card-header chat-list-header text-center">
                        <a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect fill="#000000" x="4" y="11" width="16" height="2" rx="1"/><rect fill="#000000" opacity="1.0" transform="translate(12.000000, 12.000000) rotate(-270.000000) translate(-12.000000, -12.000000) " x="4" y="11" width="16" height="2" rx="1"/></g></svg></a>
                        <div>
                            <h6 class="mb-1">Changarrito OS</h6>
                            <p class="mb-0">Sistema de Gestión</p>
                        </div>
                        <a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"/><circle fill="#000000" cx="5" cy="12" r="2"/><circle fill="#000000" cx="12" cy="12" r="2"/><circle fill="#000000" cx="19" cy="12" r="2"/></g></svg></a>
                    </div>
                </div>
            </div>

            {{-- Alertas del sistema --}}
            <div class="tab-pane fade" id="alerts">
                <div class="card mb-sm-3 mb-md-0 contacts_card">
                    <div class="card-header chat-list-header text-center">
                        <div>
                            <h6 class="mb-1">Notificaciones</h6>
                            <p class="mb-0">Actividad reciente</p>
                        </div>
                    </div>
                    <div class="card-body contacts_body p-0 dz-scroll" id="DZ_W_Contacts_Body1">
                        @php
                            $pendingDocs = \App\Models\Document::where('status','sent')
                                ->with('project.client')->latest()->take(5)->get();
                            $overduePayments = \App\Models\Payment::where('status','pending')
                                ->whereDate('due_date','<',now())
                                ->with('project.client')->latest()->take(5)->get();
                        @endphp
                        <ul class="contacts">
                            @if($pendingDocs->count())
                            <li class="name-first-letter">Documentos pendientes</li>
                            @foreach($pendingDocs as $doc)
                            <li>
                                <div class="d-flex bd-highlight">
                                    <div class="img_cont warning">
                                        {{ strtoupper(substr($doc->project->client->company_name, 0, 2)) }}
                                    </div>
                                    <div class="user_info">
                                        <span>{{ Str::limit($doc->name, 28) }}</span>
                                        <p class="text-warning">{{ $doc->project->client->company_name }}</p>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                            @endif

                            @if($overduePayments->count())
                            <li class="name-first-letter">Cobros vencidos</li>
                            @foreach($overduePayments as $pago)
                            <li>
                                <div class="d-flex bd-highlight">
                                    <div class="img_cont danger">
                                        {{ strtoupper(substr($pago->project->client->company_name, 0, 2)) }}
                                    </div>
                                    <div class="user_info">
                                        <span>${{ number_format($pago->amount, 0) }} — {{ $pago->concept }}</span>
                                        <p class="text-danger">{{ $pago->project->client->company_name }}</p>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                            @endif

                            @if($pendingDocs->count() === 0 && $overduePayments->count() === 0)
                            <li class="text-center py-4">
                                <p class="text-muted mb-0">Sin notificaciones pendientes ✓</p>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="notes">
                <div class="card mb-sm-3 mb-md-0 note_card">
                    <div class="card-header chat-list-header text-center">
                        <div>
                            <h6 class="mb-1">Notas</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--**********************************
    Header start
***********************************-->
<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="header-left">
                    <form>
                        @csrf
                        <div class="input-group search-area">
                            <span class="input-group-text"><a href="javascript:void(0)">
                                <svg width="22" height="23" viewBox="0 0 22 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="10.7861" cy="11.2859" r="8.23951" stroke="#252525" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16.5168 17.4443L19.7472 20.6663" stroke="#252525" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a></span>
                            <input type="text" class="form-control" placeholder="Buscar...">
                        </div>
                    </form>
                </div>

                <ul class="navbar-nav header-right">

                    {{-- Notificación de documentos pendientes --}}
                    @php $pendingCount = \App\Models\Document::where('status','sent')->count(); @endphp
                    <li class="nav-item dropdown notification_dropdown">
                        <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 8.5C18 6.9087 17.3679 5.38258 16.2426 4.25736C15.1174 3.13214 13.5913 2.5 12 2.5C10.4087 2.5 8.88258 3.13214 7.75736 4.25736C6.63214 5.38258 6 6.9087 6 8.5C6 15.5 3 17.5 3 17.5H21C21 17.5 18 15.5 18 8.5Z" stroke="#111828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.73 21.5C13.5542 21.8031 13.3019 22.0547 12.9982 22.2295C12.6946 22.4044 12.3504 22.4965 12 22.4965C11.6496 22.4965 11.3054 22.4044 11.0018 22.2295C10.6982 22.0547 10.4458 21.8031 10.27 21.5" stroke="#111828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            @if($pendingCount > 0)
                                <span class="badge light text-white badge-danger badge-sm">{{ $pendingCount }}</span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div id="DZ_W_Notification1" class="widget-media dz-scroll p-3 pt-0" style="height:280px;">
                                <ul class="timeline">
                                    @forelse(\App\Models\Document::where('status','sent')->with('project.client')->latest()->take(6)->get() as $doc)
                                    <li>
                                        <div class="timeline-panel">
                                            <div class="media me-2 media-warning">
                                                {{ strtoupper(substr($doc->project->client->company_name, 0, 2)) }}
                                            </div>
                                            <div class="media-body">
                                                <h6 class="mb-1">{{ Str::limit($doc->name, 30) }}</h6>
                                                <small class="d-block">{{ $doc->project->client->company_name }} · {{ $doc->updated_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </li>
                                    @empty
                                    <li class="text-center py-3">
                                        <small class="text-muted">Sin documentos pendientes</small>
                                    </li>
                                    @endforelse
                                </ul>
                            </div>
                            @if(auth()->user()->isAdmin())
                            <a class="all-notification" href="{{ route('admin.documents.index', ['status' => 'sent']) }}">
                                Ver todos los pendientes <i class="ti-arrow-end"></i>
                            </a>
                            @endif
                        </div>
                    </li>

                    {{-- Perfil del usuario --}}
                    <li class="nav-item ps-3">
                        <div class="header-profile2">
                            <a class="nav-link" href="javascript:void(0);" role="button"
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="header-info2 d-flex align-items-center">
                                    <div class="header-media">
                                        {{-- ✅ Avatar del usuario real --}}
                                        <img src="{{ auth()->user()->avatar_url }}"
                                             class="avatar avatar-lg rounded-circle"
                                             alt="{{ auth()->user()->name }}">
                                    </div>
                                    <div class="header-info">
                                        {{-- ✅ Nombre real --}}
                                        <h6>{{ auth()->user()->name }}</h6>
                                        {{-- ✅ Email real --}}
                                        <p>{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                            </a>
                            <div class="profile-box">
                                <div class="products">
                                    <div class="border-img">
                                        <img src="{{ auth()->user()->avatar_url }}"
                                             class="avatar rounded-circle" alt="">
                                    </div>
                                    <div class="ms-3">
                                        <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                                        <span class="d-block mb-1">{{ auth()->user()->email }}</span>
                                        <span class="badge border-0 rounded">{{ auth()->user()->role_label }}</span>
                                    </div>
                                </div>
                                <div class="account-setting">
                                    {{-- ✅ Cerrar sesión con POST correcto --}}
                                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                        @csrf
                                    </form>
                                    <a href="javascript:void(0);"
                                       onclick="document.getElementById('logout-form').submit()"
                                       class="ai-icon">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7.5 17.5H4.16667C3.72464 17.5 3.30072 17.3244 2.98816 17.0118C2.67559 16.6993 2.5 16.2754 2.5 15.8333V4.16667C2.5 3.72464 2.67559 3.30072 2.98816 2.98816C3.30072 2.67559 3.72464 2.5 4.16667 2.5H7.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M13.3333 14.1663L17.4999 9.99967L13.3333 5.83301" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M17.5 10H7.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span class="ms-2">Cerrar sesión</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>

                </ul>
            </div>
        </nav>
    </div>
</div>
