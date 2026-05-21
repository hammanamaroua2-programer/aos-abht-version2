<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AOS-ABHT | {{ strip_tags($title ?? 'Dashboard') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; background:#f0f4f8; display:flex; min-height:100vh; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #0a1628 0%, #1a3a5c 100%);
            border-right: 1px solid rgba(46,117,182,0.2);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
            transition: transform 0.3s;
        }
        .sidebar.collapsed { transform: translateX(-260px); }

        .sidebar-logo {
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-logo img {
            width: 42px; height: 42px; border-radius: 10px;
            object-fit: contain; background: white; padding: 4px;
            box-shadow: 0 0 15px rgba(46,117,182,0.4);
        }
        .sidebar-logo-text strong { display:block; font-size:15px; color:white; letter-spacing:1px; }
        .sidebar-logo-text span { font-size:11px; color:rgba(255,255,255,0.35); }

        .sidebar-nav { flex:1; padding:15px 0; overflow-y:auto; }

        .nav-section {
            padding: 8px 20px 4px;
            font-size: 10px; letter-spacing: 2px;
            color: rgba(255,255,255,0.25);
            text-transform: uppercase; margin-top: 8px;
        }

        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 20px; margin: 2px 10px; border-radius: 10px;
            color: rgba(255,255,255,0.55); text-decoration: none;
            font-size: 14px; transition: all 0.3s;
        }
        .nav-item:hover { background: rgba(255,255,255,0.07); color: white; transform: translateX(3px); }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(46,117,182,0.35), rgba(46,117,182,0.15));
            color: white; border-left: 3px solid #5ba4e5;
            box-shadow: 0 3px 12px rgba(46,117,182,0.2);
        }
        .nav-item i { width:18px; text-align:center; font-size:15px; color:#7ab8f5; }

        .nav-badge {
            margin-left: auto; background: #e74c3c; color: white;
            font-size: 10px; padding: 2px 7px; border-radius: 10px;
            animation: pulse-badge 2s infinite;
        }
        @keyframes pulse-badge {
            0%,100% { box-shadow: 0 0 0 0 rgba(231,76,60,0.4); }
            50% { box-shadow: 0 0 0 5px rgba(231,76,60,0); }
        }

        .sidebar-footer { padding: 15px; border-top: 1px solid rgba(255,255,255,0.06); }
        .user-card {
            display: flex; align-items: center; gap: 10px; padding: 11px;
            background: rgba(46,117,182,0.12); border: 1px solid rgba(46,117,182,0.2);
            border-radius: 12px; transition: all 0.3s;
        }
        .user-card:hover { background: rgba(46,117,182,0.18); }
        .user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #1a3a5c, #2e75b6);
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; font-size: 15px; color: white;
        }
        .user-info strong { display:block; font-size:13px; color:white; }
        .user-info span { font-size:11px; color:rgba(255,255,255,0.35); }
        .logout-btn {
            margin-left: auto; background: none; border: none;
            color: rgba(255,255,255,0.3); cursor: pointer; font-size: 16px; transition: all 0.3s;
        }
        .logout-btn:hover { color: #e74c3c; }

        /* ===== MAIN ===== */
        .main { margin-left:260px; flex:1; display:flex; flex-direction:column; transition: margin-left 0.3s; }
        .main.expanded { margin-left: 0; }

        /* ===== TOPBAR ===== */
        .topbar {
            background: linear-gradient(135deg, #0a1628, #1a3a5c);
            border-bottom: 1px solid rgba(46,117,182,0.2);
            padding: 16px 30px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 99;
            box-shadow: 0 2px 15px rgba(0,0,0,0.3);
        }
        .topbar-left { display:flex; align-items:center; gap:15px; }
        .topbar-left h1 { font-size:20px; font-weight:700; color:white; }
        .topbar-left p { font-size:12px; color:rgba(255,255,255,0.4); margin-top:2px; }
        .toggle-btn {
            background: none; border: none; color: rgba(255,255,255,0.7);
            font-size: 20px; cursor: pointer; padding: 5px 10px;
            border-radius: 8px; transition: all 0.3s;
        }
        .toggle-btn:hover { background: rgba(255,255,255,0.1); color: white; }

        /* ===== CONTENT ===== */
        .page-content { padding:25px 30px; flex:1; background:#f0f4f8; }

        /* ===== CARDS ===== */
        .card {
            background: white; border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s; overflow: hidden;
        }
        .card:hover { box-shadow: 0 8px 25px rgba(46,117,182,0.12); }

        .card-header-blue {
            background: linear-gradient(135deg, #0a1628, #1a3a5c);
            padding: 16px 22px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-header-blue h3 { font-size:15px; font-weight:700; color:white; }
        .card-header-blue i { color:#7ab8f5; margin-right:8px; }

        /* ===== TABLE ===== */
        .table-responsive { overflow-x: auto; }
        table { width:100%; border-collapse:collapse; }
        table th {
            padding: 12px 20px; font-size: 11px; color: #aaa;
            text-transform: uppercase; letter-spacing: 1px;
            text-align: left; background: #fafbfd;
            border-bottom: 1px solid #f0f4f8;
        }
        table td {
            padding: 13px 20px; font-size: 13px; color: #555;
            border-bottom: 1px solid #f5f7fa;
        }
        table tr:last-child td { border-bottom: none; }
        table tr:hover td { background: #f8faff; }

        /* ===== BADGES ===== */
        .badge {
            padding: 4px 12px; border-radius: 20px;
            font-size: 11px; font-weight: 600; display: inline-block;
        }
        .badge-success { background: #edfaf1; color: #27ae60; }
        .badge-warning { background: #fef9ee; color: #f39c12; }
        .badge-danger { background: #fdf0ee; color: #e74c3c; }
        .badge-info { background: #eef4fd; color: #2e75b6; }
        .badge-secondary { background: #f0f4f8; color: #888; }

        /* ===== BUTTONS ===== */
        .btn {
            padding: 8px 16px; border-radius: 8px; font-size: 13px;
            font-weight: 600; cursor: pointer; border: none;
            transition: all 0.3s; display: inline-flex; align-items: center; gap: 6px;
            text-decoration: none;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: linear-gradient(135deg, #1a3a5c, #2e75b6); color: white; }
        .btn-primary:hover { box-shadow: 0 5px 15px rgba(46,117,182,0.3); }
        .btn-success { background: #edfaf1; color: #27ae60; border: 1px solid #a8e6c0; }
        .btn-warning { background: #fef9ee; color: #f39c12; border: 1px solid #fde8a0; }
        .btn-danger { background: #fdf0ee; color: #e74c3c; border: 1px solid #f5c0b8; }
        .btn-info { background: #eef4fd; color: #2e75b6; border: 1px solid #c0d8f0; }
        .btn-sm { padding: 5px 12px; font-size: 12px; }

        /* ===== SEARCH ===== */
        .search-input {
            padding: 9px 14px 9px 38px; border: 1.5px solid #e8edf2;
            border-radius: 10px; font-size: 13px; color: #333;
            outline: none; transition: all 0.3s; background: #fafbfd;
            width: 220px;
        }
        .search-input:focus { border-color: #2e75b6; box-shadow: 0 0 0 3px rgba(46,117,182,0.1); }
        .search-wrapper { position: relative; }
        .search-wrapper i {
            position: absolute; left: 12px; top: 50%;
            transform: translateY(-50%); color: #aaa; font-size: 13px;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 12px 18px; border-radius: 10px;
            font-size: 14px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: #edfaf1; border: 1px solid #a8e6c0; color: #27ae60; }
        .alert-danger { background: #fdf0ee; border: 1px solid #f5c0b8; color: #e74c3c; }

        /* ===== INFO BOX ===== */
        .info-box {
            background: white; border-radius: 14px; padding: 0;
            overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: flex; transition: all 0.3s;
        }
        .info-box:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(46,117,182,0.12); }
        .info-box-icon {
            width: 80px; display: flex; align-items: center;
            justify-content: center; font-size: 28px; color: white;
        }
        .info-box-content { padding: 15px; flex: 1; }
        .info-box-text { font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px; }
        .info-box-number { font-size: 26px; font-weight: 800; color: #1a3a5c; }

        /* ===== PAGINATION ===== */
        .pagination { display: flex; gap: 5px; justify-content: center; margin-top: 20px; }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from { opacity:0; transform: translateY(20px); }
            to { opacity:1; transform: translateY(0); }
        }
        .animate { animation: fadeInUp 0.5s ease both; }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f0f4f8; }
        ::-webkit-scrollbar-thumb { background: #c0d0e0; border-radius: 5px; }

        .btn-view-all {
            font-size: 12px; color: #2e75b6; text-decoration: none;
            padding: 5px 12px; border: 1px solid #d0e4f7;
            border-radius: 6px; transition: all 0.3s; background: #f0f8ff;
        }
        .btn-view-all:hover { background: #2e75b6; color: white; }

        {{ $styles ?? '' }}
    </style>
    {{ $head ?? '' }}
</head>
<body>
{{-- Loading Screen --}}
<div id="loadingScreen" style="
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: linear-gradient(135deg, #0a1628 0%, #1a3a5c 50%, #2e75b6 100%);
    z-index: 99999;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    transition: opacity 0.5s ease, visibility 0.5s ease;">

    {{-- Animated circles --}}
    <div style="position:absolute; width:300px; height:300px; border-radius:50%;
        border:1px solid rgba(255,255,255,0.05); animation:expandCircle 2s infinite;"></div>
    <div style="position:absolute; width:200px; height:200px; border-radius:50%;
        border:1px solid rgba(255,255,255,0.08); animation:expandCircle 2s infinite 0.5s;"></div>

    {{-- Logo --}}
    <div style="position:relative; z-index:1; text-align:center;">
        <div style="width:100px; height:100px; background:white; border-radius:24px;
            display:flex; align-items:center; justify-content:center;
            margin:0 auto 20px; box-shadow:0 0 50px rgba(46,117,182,0.5);
            animation:logoPulse 1.5s infinite;">
            <img src="{{ asset('images/logo.png') }}" alt="Logo"
                style="width:75px; height:75px; object-fit:contain;"
                onerror="this.parentElement.innerHTML='🏛️'; this.parentElement.style.fontSize='50px'">
        </div>

        <div style="color:white; font-size:22px; font-weight:800; letter-spacing:3px; margin-bottom:6px;">
            AOS — ABHT
        </div>
        <div style="color:rgba(255,255,255,0.5); font-size:12px; letter-spacing:2px; margin-bottom:30px;">
            ASSOCIATION DES ŒUVRES SOCIALES
        </div>

        {{-- Progress bar --}}
        <div style="width:200px; height:3px; background:rgba(255,255,255,0.1);
            border-radius:10px; overflow:hidden; margin:0 auto;">
            <div id="loadingBar" style="height:100%; width:0%; border-radius:10px;
                background:linear-gradient(90deg,#7ab8f5,white);
                transition:width 0.1s; box-shadow:0 0 10px rgba(122,184,245,0.8);"></div>
        </div>
        <div style="color:rgba(255,255,255,0.4); font-size:11px; margin-top:10px;" id="loadingText">
            Chargement...
        </div>
    </div>

</div>
{{-- ===== SIDEBAR ===== --}}
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="{{ asset('images/logo.png') }}" alt="Logo"
            onerror="this.style.display='none'">
        <div class="sidebar-logo-text">
            <strong>AOS — ABHT</strong>
            <span>
                @if(Auth::guard('adherent')->user()->isAdmin()) Administration
                @elseif(Auth::guard('adherent')->user()->isComptable()) Comptabilité
                @else Espace Membre
                @endif
            </span>
        </div>
    </div>

    <nav class="sidebar-nav">

        {{-- ===== ADMIN ===== --}}
        @if(Auth::guard('adherent')->user()->isAdmin())
            <div class="nav-section">Principal</div>
            <a href="{{ route('admin.dashboard') }}"
                class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            <div class="nav-section">Gestion</div>
            <a href="{{ route('adherents.index') }}"
                class="nav-item {{ request()->routeIs('adherents.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Adhérents
            </a>
            <a href="{{ route('agents.index') }}"
    class="nav-item {{ request()->routeIs('agents.*') ? 'active' : '' }}">
    <i class="fas fa-user-tie"></i> Agents
</a>
            <a href="{{ route('aides.index') }}"
                class="nav-item {{ request()->routeIs('aides.*') ? 'active' : '' }}">
                <i class="fas fa-gift"></i> Aides
                @php
                    try { $pending = \App\Models\AideBeneficiaire::where('statut','en_attente')->count(); }
                    catch(\Exception $e) { $pending = 0; }
                @endphp
                @if($pending > 0)
                    <span class="nav-badge">{{ $pending }}</span>
                @endif
            </a>
            <a href="{{ route('evenements.index') }}"
                class="nav-item {{ request()->routeIs('evenements.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Événements
            </a>
            <a href="{{ route('commissions.index') }}"
                class="nav-item {{ request()->routeIs('commissions.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> Commissions
                @php
                    try {
                        $pendingC = \App\Models\CommissionMembre::where('statut','en_attente')
                            ->whereHas('commission', fn($q) => $q->where('president_id', Auth::guard('adherent')->id()))
                            ->count();
                    } catch(\Exception $e) { $pendingC = 0; }
                @endphp
                @if($pendingC > 0)
                    <span class="nav-badge">{{ $pendingC }}</span>
                @endif
            </a>

            <div class="nav-section">Finances & Rapports</div>
            <a href="{{ route('financier.index') }}"
                class="nav-item {{ request()->routeIs('financier.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> Gestion Financière
                @php
                    try {
                        $b = \App\Models\Budget::anneeEnCours();
                        $isAlerte = $b->is_alerte && $b->montant_total > 0;
                    } catch(\Exception $e) { $isAlerte = false; }
                @endphp
                @if($isAlerte)
                    <span class="nav-badge" style="background:#f39c12;">⚠️</span>
                @endif
            </a>
            <a href="{{ route('statistiques.index') }}"
                class="nav-item {{ request()->routeIs('statistiques.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Statistiques
            </a>
            <a href="{{ route('parametres.index') }}"
    class="nav-item {{ request()->routeIs('parametres.*') ? 'active' : '' }}">
    <i class="fas fa-cog"></i> Paramètres
</a>

        {{-- ===== COMPTABLE ===== --}}
        @elseif(Auth::guard('adherent')->user()->isComptable())
            <div class="nav-section">Principal</div>
            <a href="{{ route('comptable.dashboard') }}"
                class="nav-item {{ request()->routeIs('comptable.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            <div class="nav-section">Finances</div>
            <a href="{{ route('financier.index') }}"
                class="nav-item {{ request()->routeIs('financier.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> Gestion Financière
                @php
                    try {
                        $b = \App\Models\Budget::anneeEnCours();
                        $isAlerte = $b->is_alerte && $b->montant_total > 0;
                    } catch(\Exception $e) { $isAlerte = false; }
                @endphp
                @if($isAlerte)
                    <span class="nav-badge" style="background:#f39c12;">⚠️</span>
                @endif
            </a>
            <a href="{{ route('statistiques.index') }}"
                class="nav-item {{ request()->routeIs('statistiques.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Statistiques & Rapports
            </a>

            <div class="nav-section">Gestion</div>
            <a href="{{ route('adherents.index') }}"
                class="nav-item {{ request()->routeIs('adherents.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Adhérents
            </a>
           <a href="{{ route('agents.index') }}"
    class="nav-item {{ request()->routeIs('agents.*') ? 'active' : '' }}">
    <i class="fas fa-user-tie"></i> Agents
</a>

            <a href="{{ route('aides.index') }}"
                class="nav-item {{ request()->routeIs('aides.*') ? 'active' : '' }}">
                <i class="fas fa-gift"></i> Aides
            </a>

        {{-- ===== MEMBRE ===== --}}
        @else
            <div class="nav-section">Mon Espace</div>
            <a href="{{ route('membre.dashboard') }}"
                class="nav-item {{ request()->routeIs('membre.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>

            <div class="nav-section">Mes Aides</div>
            <a href="{{ route('mes.aides') }}"
                class="nav-item {{ request()->routeIs('mes.aides') ? 'active' : '' }}">
                <i class="fas fa-hand-holding-heart"></i> Mes Aides
            </a>
            <a href="{{ route('mon.historique') }}"
                class="nav-item {{ request()->routeIs('mon.historique') ? 'active' : '' }}">
                <i class="fas fa-history"></i> Mon Historique
            </a>

            <div class="nav-section">Activités</div>
            <a href="{{ route('evenements.index') }}"
                class="nav-item {{ request()->routeIs('evenements.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Événements
            </a>


            <div class="nav-section">Commissions</div>
            <a href="{{ route('commissions.index') }}"
                class="nav-item {{ request()->routeIs('commissions.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> Mes Commissions
            </a>
        @endif

        <div class="nav-section">Compte</div>
        <a href="{{ route('profil') }}"
            class="nav-item {{ request()->routeIs('profil') ? 'active' : '' }}">
            <i class="fas fa-user-cog"></i> Mon Profil
        </a>

    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar" style="overflow:hidden; padding:0;">
    @if(Auth::guard('adherent')->user()->photo)
        <img src="{{ asset('photos/' . Auth::guard('adherent')->user()->photo) }}"
            style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
    @else
        <i class="fas fa-user"></i>
    @endif
</div>
            <div class="user-info">
                <strong>{{ Auth::guard('adherent')->user()->prenom }} {{ Auth::guard('adherent')->user()->nom }}</strong>
                <span>{{ ucfirst(Auth::guard('adherent')->user()->role) }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn" title="Déconnexion">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>
</div>

{{-- ===== MAIN ===== --}}
<div class="main" id="main">

    {{-- Topbar --}}
    <div class="topbar">
        <div class="topbar-left">
            <button class="toggle-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <h1>{{ $title ?? 'Dashboard' }}</h1>
                <p>{{ $subtitle ?? now()->format('d/m/Y') }}</p>
            </div>
        </div>
        <div style="display:flex; align-items:center; gap:15px;">
            {{ $topbarActions ?? '' }}
            <span style="font-size:13px; color:rgba(255,255,255,0.4);">
                <i class="fas fa-circle" style="color:#27ae60; font-size:8px;"></i>
                Système actif
            </span>
        </div>
    </div>

    {{-- Page Content --}}
    <div class="page-content">
        {{ $slot }}
    </div>

</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
    document.getElementById('main').classList.toggle('expanded');
}
</script>
{{ $scripts ?? '' }}
<style>
@keyframes expandCircle {
    0% { transform: scale(0.8); opacity: 0.5; }
    100% { transform: scale(1.5); opacity: 0; }
}
@keyframes logoPulse {
    0%, 100% { box-shadow: 0 0 30px rgba(46,117,182,0.5); transform: scale(1); }
    50% { box-shadow: 0 0 60px rgba(46,117,182,0.9); transform: scale(1.05); }
}
</style>

<script>
const loadingScreen = document.getElementById('loadingScreen');
const loadingBar = document.getElementById('loadingBar');
const loadingText = document.getElementById('loadingText');

const messages = ['Chargement...','Connexion sécurisée...','Préparation des données...','Presque prêt...'];
let progress = 0, msgIndex = 0, interval;

function startLoading() {
    loadingScreen.style.opacity = '1';
    loadingScreen.style.visibility = 'visible';
    progress = 0; msgIndex = 0;
    interval = setInterval(() => {
        progress += Math.random() * 15 + 5;
        if(progress > 95) progress = 95;
        loadingBar.style.width = progress + '%';
        if(progress > 30 && msgIndex === 0) { msgIndex=1; loadingText.textContent = messages[1]; }
        if(progress > 60 && msgIndex === 1) { msgIndex=2; loadingText.textContent = messages[2]; }
        if(progress > 85 && msgIndex === 2) { msgIndex=3; loadingText.textContent = messages[3]; }
    }, 100);
}

function stopLoading() {
    clearInterval(interval);
    loadingBar.style.width = '100%';
    setTimeout(() => {
        loadingScreen.style.opacity = '0';
        loadingScreen.style.visibility = 'hidden';
    }, 400);
}

// ✅ Show ONLY after login
@if(session('just_logged_in'))
    startLoading();
    setTimeout(stopLoading, 2000);
@else
    // Hide immediately
    loadingScreen.style.opacity = '0';
    loadingScreen.style.visibility = 'hidden';
@endif

// ✅ Show on slow pages (> 800ms)
let slowTimer = setTimeout(() => {
    if(document.readyState !== 'complete') {
        startLoading();
    }
}, 800);

window.addEventListener('load', () => {
    clearTimeout(slowTimer);
    if(loadingScreen.style.visibility !== 'hidden') {
        stopLoading();
    }
});

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
    document.getElementById('main').classList.toggle('expanded');
}
</script>
</body>
</html>
