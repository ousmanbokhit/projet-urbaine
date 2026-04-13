<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion Stagiaires') — AUO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --auo-vert: #006633; --auo-vert-dark: #004d26; --sidebar-w: 260px; }
        body { background:#f4f6f9; font-family:'Segoe UI',sans-serif; }
        #sidebar { position:fixed; top:0; left:0; height:100vh; width:var(--sidebar-w);
            background:var(--auo-vert-dark); z-index:1000; overflow-y:auto; display:flex; flex-direction:column; }
        #sidebar .sidebar-brand { padding:1.2rem 1rem; background:var(--auo-vert);
            border-bottom:1px solid rgba(255,255,255,.15); }
        #sidebar .nav-section { padding:.5rem 1rem .2rem; font-size:.65rem; text-transform:uppercase;
            letter-spacing:.08em; color:rgba(255,255,255,.45); }
        #sidebar .nav-link { color:rgba(255,255,255,.8); padding:.55rem 1rem; border-radius:6px;
            margin:.1rem .6rem; display:flex; align-items:center; gap:.6rem; font-size:.875rem;
            transition:background .15s; }
        #sidebar .nav-link:hover, #sidebar .nav-link.active { background:rgba(255,255,255,.15); color:#fff; }
        #sidebar .nav-link i { font-size:1rem; min-width:20px; }
        #topbar { position:fixed; top:0; left:var(--sidebar-w); right:0; height:58px;
            background:#fff; border-bottom:1px solid #dee2e6; z-index:999;
            display:flex; align-items:center; padding:0 1.5rem; gap:1rem; }
        #topbar .page-title { font-size:1rem; font-weight:600; color:#333; flex:1; }
        #topbar .btn-notif { position:relative; }
        #topbar .notif-badge { position:absolute; top:-4px; right:-4px; background:#dc3545;
            color:#fff; font-size:.6rem; border-radius:50%; width:16px; height:16px;
            display:flex; align-items:center; justify-content:center; }
        #main-content { margin-left:var(--sidebar-w); padding-top:58px; min-height:100vh; }
        .content-area { padding:1.5rem; }
        .badge-En_attente { background:#6c757d; color:#fff; }
        .badge-En_cours   { background:#0d6efd; color:#fff; }
        .badge-Terminé    { background:#198754; color:#fff; }
        .badge-Annulé     { background:#dc3545; color:#fff; }
        .table th { font-size:.78rem; text-transform:uppercase; letter-spacing:.05em; color:#666; }
        #footer { background:#fff; border-top:1px solid #dee2e6; padding:.8rem 1.5rem;
            font-size:.78rem; color:#888; text-align:center; }
    </style>
    @stack('styles')
</head>
<body>

<nav id="sidebar">
    <div class="sidebar-brand text-center">
        <div style="font-size:2rem;">🏛️</div>
        <div style="color:#fff;font-weight:600;font-size:.85rem;">Agence Urbaine d'Oujda</div>
        <div style="color:rgba(255,255,255,.7);font-size:.75rem;">Gestion des Stagiaires</div>
    </div>
    <div class="mt-2">
        <div class="nav-section">Principal</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Tableau de bord
        </a>
        <div class="nav-section">Gestion</div>
        <a href="{{ route('stagiaires.index') }}" class="nav-link {{ request()->routeIs('stagiaires.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Stagiaires
        </a>
        <a href="{{ route('stages.index') }}" class="nav-link {{ request()->routeIs('stages.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i> Stages
        </a>
        <div class="nav-section">Organisation</div>
        <a href="{{ route('departements.index') }}" class="nav-link {{ request()->routeIs('departements.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Départements
        </a>
        <a href="{{ route('encadrants.index') }}" class="nav-link {{ request()->routeIs('encadrants.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> Encadrants
        </a>
        <div class="nav-section">Analyse</div>
        <a href="{{ route('rapports.index') }}" class="nav-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-fill"></i> Rapports
        </a>
    </div>
    <div class="mt-auto p-3" style="border-top:1px solid rgba(255,255,255,.1);">
        <div class="d-flex align-items-center gap-2">
            <div style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.2);
                display:flex;align-items:center;justify-content:center;font-size:.8rem;color:#fff;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <div style="font-size:.78rem;color:#fff;font-weight:600;">{{ auth()->user()->name }}</div>
                <div style="font-size:.65rem;color:rgba(255,255,255,.6);">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
    </div>
</nav>

<header id="topbar">
    <div class="page-title">@yield('page-title', 'Tableau de bord')</div>
    <a href="{{ route('notifications.index') }}" class="btn btn-light btn-sm btn-notif">
        <i class="bi bi-bell"></i>
        @if(auth()->user()->unreadNotifications->count() > 0)
            <span class="notif-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
        @endif
    </a>
    <div class="dropdown">
        <button class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><span class="dropdown-item-text text-muted small">{{ auth()->user()->email }}</span></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right"></i> Déconnexion
                    </button>
                </form>
            </li>
        </ul>
    </div>
</header>

<main id="main-content">
    <div class="content-area">
        @hasSection('breadcrumb')
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                @yield('breadcrumb')
            </ol>
        </nav>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
    <footer id="footer">
        © {{ date('Y') }} Agence Urbaine d'Oujda — Tous droits réservés
    </footer>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>