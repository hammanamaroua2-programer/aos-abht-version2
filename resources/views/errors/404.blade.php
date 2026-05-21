<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AOS-ABHT | Page introuvable</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0a1628 0%, #1a3a5c 50%, #2e75b6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Animated background circles */
        .bg-circle {
            position: fixed;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.05);
            animation: expandCircle 4s infinite;
        }
        .bg-circle:nth-child(1) { width:600px; height:600px; top:50%; left:50%; transform:translate(-50%,-50%); animation-delay:0s; }
        .bg-circle:nth-child(2) { width:450px; height:450px; top:50%; left:50%; transform:translate(-50%,-50%); animation-delay:0.8s; }
        .bg-circle:nth-child(3) { width:300px; height:300px; top:50%; left:50%; transform:translate(-50%,-50%); animation-delay:1.6s; }

        @keyframes expandCircle {
            0% { transform: translate(-50%,-50%) scale(0.8); opacity:0.5; }
            100% { transform: translate(-50%,-50%) scale(1.3); opacity:0; }
        }

        /* Floating particles */
        .particle {
            position: fixed;
            width: 4px; height: 4px;
            background: rgba(122,184,245,0.6);
            border-radius: 50%;
            animation: float linear infinite;
        }

        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity:0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(720deg); opacity:0; }
        }

        /* Main container */
        .container {
            text-align: center;
            position: relative;
            z-index: 10;
            padding: 40px;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from { opacity:0; transform:translateY(30px); }
            to { opacity:1; transform:translateY(0); }
        }

        /* Logo */
        .logo-box {
            width: 100px; height: 100px;
            background: white;
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 25px;
            box-shadow: 0 0 50px rgba(46,117,182,0.6);
            animation: logoPulse 2s infinite;
        }

        @keyframes logoPulse {
            0%, 100% { box-shadow: 0 0 30px rgba(46,117,182,0.5); transform: scale(1); }
            50% { box-shadow: 0 0 70px rgba(46,117,182,0.9); transform: scale(1.05); }
        }

        .logo-box img {
            width: 75px; height: 75px;
            object-fit: contain;
        }

        /* 404 Number */
        .error-number {
            font-size: 130px;
            font-weight: 900;
            color: transparent;
            background: linear-gradient(135deg, #7ab8f5, white, #7ab8f5);
            -webkit-background-clip: text;
            background-clip: text;
            line-height: 1;
            margin-bottom: 5px;
            animation: shimmer 3s infinite;
            background-size: 200% auto;
        }

        @keyframes shimmer {
            0% { background-position: 0% center; }
            50% { background-position: 100% center; }
            100% { background-position: 0% center; }
        }

        /* Glitch effect */
        .error-number {
            position: relative;
        }
        .error-number::before,
        .error-number::after {
            content: '404';
            position: absolute;
            top: 0; left: 0; right: 0;
            background: linear-gradient(135deg, #7ab8f5, white, #7ab8f5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .error-number::before {
            animation: glitch1 3s infinite;
            clip-path: polygon(0 0, 100% 0, 100% 35%, 0 35%);
        }
        .error-number::after {
            animation: glitch2 3s infinite;
            clip-path: polygon(0 65%, 100% 65%, 100% 100%, 0 100%);
        }

        @keyframes glitch1 {
            0%, 90%, 100% { transform: translate(0); }
            92% { transform: translate(-3px, 2px); }
            94% { transform: translate(3px, -2px); }
            96% { transform: translate(-2px, 0); }
        }
        @keyframes glitch2 {
            0%, 90%, 100% { transform: translate(0); }
            92% { transform: translate(3px, -2px); }
            94% { transform: translate(-3px, 2px); }
            96% { transform: translate(2px, 0); }
        }

        .association {
            color: rgba(255,255,255,0.4);
            font-size: 12px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .title {
            color: white;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .subtitle {
            color: rgba(255,255,255,0.6);
            font-size: 15px;
            margin-bottom: 35px;
            line-height: 1.6;
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }

        .btn {
            padding: 13px 28px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: white;
            color: #1a3a5c;
            box-shadow: 0 4px 20px rgba(255,255,255,0.2);
        }
        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(255,255,255,0.3);
        }

        .btn-secondary {
            background: rgba(255,255,255,0.1);
            color: white;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-4px);
        }

        /* Quick links */
        .quick-links {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .quick-link {
            padding: 8px 16px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            color: rgba(255,255,255,0.6);
            font-size: 12px;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .quick-link:hover {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateY(-2px);
        }

        /* Divider */
        .divider {
            width: 60px; height: 3px;
            background: linear-gradient(90deg, transparent, #7ab8f5, transparent);
            margin: 20px auto;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    {{-- Background circles --}}
    <div class="bg-circle"></div>
    <div class="bg-circle"></div>
    <div class="bg-circle"></div>

    {{-- Main --}}
    <div class="container">

        {{-- Logo --}}
        <div class="logo-box">
            <img src="{{ asset('images/logo.png') }}" alt="Logo"
                onerror="this.parentElement.innerHTML='🏛️'; this.parentElement.style.fontSize='50px'">
        </div>

        <div class="association">AOS — ABHT · Association des Œuvres Sociales</div>

        {{-- 404 --}}
        <div class="error-number">404</div>

        <div class="divider"></div>

        <div class="title">Page introuvable</div>
        <div class="subtitle">
            La page que vous cherchez n'existe pas<br>
            ou a été déplacée.
        </div>

        {{-- Buttons --}}
        <div class="btn-group">
            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            @auth('adherent')
                @if(Auth::guard('adherent')->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                @elseif(Auth::guard('adherent')->user()->isComptable())
                    <a href="{{ route('comptable.dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('membre.dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-home"></i> Mon Espace
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </a>
            @endauth
        </div>

        {{-- Quick links --}}
        @auth('adherent')
        <div class="quick-links">
            @if(Auth::guard('adherent')->user()->isAdmin() || Auth::guard('adherent')->user()->isComptable())
            <a href="{{ route('adherents.index') }}" class="quick-link">
                <i class="fas fa-users"></i> Adhérents
            </a>
            <a href="{{ route('aides.index') }}" class="quick-link">
                <i class="fas fa-gift"></i> Aides
            </a>
            <a href="{{ route('financier.index') }}" class="quick-link">
                <i class="fas fa-money-bill-wave"></i> Financier
            </a>
            @endif
            <a href="{{ route('evenements.index') }}" class="quick-link">
                <i class="fas fa-calendar-alt"></i> Événements
            </a>
            <a href="{{ route('commissions.index') }}" class="quick-link">
                <i class="fas fa-users-cog"></i> Commissions
            </a>
            <a href="{{ route('profil') }}" class="quick-link">
                <i class="fas fa-user-cog"></i> Profil
            </a>
        </div>
        @endauth

    </div>

    <script>
    // Generate particles
    for(let i = 0; i < 20; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.left = Math.random() * 100 + 'vw';
        p.style.animationDuration = (Math.random() * 10 + 8) + 's';
        p.style.animationDelay = (Math.random() * 10) + 's';
        p.style.width = p.style.height = (Math.random() * 4 + 2) + 'px';
        document.body.appendChild(p);
    }
    </script>

</body>
</html>


