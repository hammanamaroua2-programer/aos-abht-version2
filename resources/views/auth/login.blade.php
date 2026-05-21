<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AOS-ABHT | Connexion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0a1628;
            overflow: hidden;
        }

        /* Animated background */
        .bg-animated {
            position: fixed;
            width: 100%; height: 100%;
            z-index: 0;
        }

        .bg-animated span {
            position: absolute;
            display: block;
            width: 20px; height: 20px;
            background: rgba(46, 117, 182, 0.15);
            animation: animate 25s linear infinite;
            bottom: -150px;
            border-radius: 4px;
        }

        .bg-animated span:nth-child(1) { left:25%; width:80px; height:80px; animation-delay:0s; }
        .bg-animated span:nth-child(2) { left:10%; width:20px; height:20px; animation-delay:2s; animation-duration:12s; }
        .bg-animated span:nth-child(3) { left:70%; width:20px; height:20px; animation-delay:4s; }
        .bg-animated span:nth-child(4) { left:40%; width:60px; height:60px; animation-delay:0s; animation-duration:18s; }
        .bg-animated span:nth-child(5) { left:65%; width:20px; height:20px; animation-delay:0s; }
        .bg-animated span:nth-child(6) { left:75%; width:110px; height:110px; animation-delay:3s; }
        .bg-animated span:nth-child(7) { left:35%; width:150px; height:150px; animation-delay:7s; }
        .bg-animated span:nth-child(8) { left:50%; width:25px; height:25px; animation-delay:15s; animation-duration:45s; }
        .bg-animated span:nth-child(9) { left:20%; width:15px; height:15px; animation-delay:2s; animation-duration:35s; }
        .bg-animated span:nth-child(10) { left:85%; width:150px; height:150px; animation-delay:0s; animation-duration:11s; }

        @keyframes animate {
            0% { transform: translateY(0) rotate(0deg); opacity:1; border-radius:0; }
            100% { transform: translateY(-1000px) rotate(720deg); opacity:0; border-radius:50%; }
        }

        /* Layout */
        .left-panel {
            width: 55%;
            background: linear-gradient(135deg, #0a1628 0%, #1a3a5c 50%, #2e75b6 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            position: relative;
            z-index: 1;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            right: -30px;
            top: 0;
            width: 60px;
            height: 100%;
            background: linear-gradient(135deg, #0a1628 0%, #1a3a5c 50%, #2e75b6 100%);
            clip-path: polygon(0 0, 0% 100%, 100% 50%);
            z-index: 2;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 50px;
            animation: fadeInDown 1s ease;
        }

        .logo-icon {
            width: 100px; height: 100px;
            background: rgba(255,255,255,0.1);
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 45px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 30px rgba(46,117,182,0.5);
            animation: pulse 3s infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 30px rgba(46,117,182,0.5); }
            50% { box-shadow: 0 0 60px rgba(46,117,182,0.9); }
        }

        .logo-title {
            color: white;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 3px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .logo-subtitle {
            color: rgba(255,255,255,0.7);
            font-size: 13px;
            letter-spacing: 2px;
            margin-top: 8px;
        }

        .features {
            width: 100%;
            animation: fadeInUp 1s ease 0.5s both;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            margin-bottom: 12px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            color: rgba(255,255,255,0.85);
            font-size: 14px;
            backdrop-filter: blur(5px);
            transition: all 0.3s;
        }

        .feature-item:hover {
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }

        .feature-icon {
            width: 40px; height: 40px;
            background: rgba(46,117,182,0.3);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7ab8f5;
            font-size: 16px;
            flex-shrink: 0;
        }

        /* Right panel - Login form */
        .right-panel {
            width: 45%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
            position: relative;
            z-index: 1;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            animation: fadeInRight 1s ease;
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-header h2 {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .login-header p {
            color: rgba(255,255,255,0.5);
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            color: rgba(255,255,255,0.7);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.4);
            font-size: 16px;
            transition: color 0.3s;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 46px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            color: white;
            font-size: 15px;
            transition: all 0.3s;
            outline: none;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.12);
            border-color: #2e75b6;
            box-shadow: 0 0 0 3px rgba(46,117,182,0.2);
        }

        .form-control:focus + i,
        .input-wrapper:focus-within i {
            color: #7ab8f5;
        }

        .form-control::placeholder { color: rgba(255,255,255,0.3); }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #1a3a5c, #2e75b6);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            margin-top: 10px;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover::before { left: 100%; }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(46,117,182,0.4);
        }

        .divider {
            text-align: center;
            color: rgba(255,255,255,0.3);
            font-size: 12px;
            margin: 25px 0;
            position: relative;
        }

        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: rgba(255,255,255,0.1);
        }
        .divider::before { left: 0; }
        .divider::after { right: 0; }

        .alert-error {
            background: rgba(231,76,60,0.15);
            border: 1px solid rgba(231,76,60,0.3);
            border-radius: 10px;
            padding: 12px 16px;
            color: #ff6b6b;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-text {
            text-align: center;
            color: rgba(255,255,255,0.3);
            font-size: 12px;
            margin-top: 30px;
        }

        @keyframes fadeInDown {
            from { opacity:0; transform: translateY(-30px); }
            to { opacity:1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity:0; transform: translateY(30px); }
            to { opacity:1; transform: translateY(0); }
        }
        @keyframes fadeInRight {
            from { opacity:0; transform: translateX(30px); }
            to { opacity:1; transform: translateX(0); }
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 40px 30px; }
        }
    </style>
</head>
<body>

    <div class="bg-animated">
        <span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span><span></span>
    </div>

    <!-- Left Panel -->
    <div class="left-panel">
        <div class="logo-container">
            <div class="logo-icon">
    <img src="{{ asset('images/logo.png') }}"
         alt="AOS-ABHT Logo"
         style="width:70px; height:70px; object-fit:contain;">
</div>
            <div class="logo-title">AOS — ABHT</div>
            <div class="logo-subtitle">ASSOCIATION DES ŒUVRES SOCIALES</div>
            <div class="logo-subtitle" style="margin-top:5px;">AGENCE DU BASSIN HYDRAULIQUE DU TENSIFT</div>
        </div>

        <div class="features">
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-users"></i></div>
                <div>
                    <strong>Gestion des Adhérents</strong>
                    <div style="font-size:12px; opacity:0.6; margin-top:2px;">Suivi complet des membres</div>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-file-alt"></i></div>
                <div>
                    <strong>Gestion des Demandes</strong>
                    <div style="font-size:12px; opacity:0.6; margin-top:2px;">Traitement rapide et efficace</div>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                <div>
                    <strong>Événements & Activités</strong>
                    <div style="font-size:12px; opacity:0.6; margin-top:2px;">Organisation et inscriptions</div>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
                <div>
                    <strong>Rapports Financiers</strong>
                    <div style="font-size:12px; opacity:0.6; margin-top:2px;">Suivi du budget en temps réel</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <div class="login-box">
            <div class="login-header">
                <h2>Bienvenue </h2>
                <p>Connectez-vous à votre espace personnel</p>
            </div>

            @if(session('success'))
                <div class="alert-error" style="background:rgba(39,174,96,0.15); border-color:rgba(39,174,96,0.3); color:#2ecc71;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Adresse Email</label>
                    <div class="input-wrapper">
                        <input type="email" name="email" class="form-control"
                            placeholder="exemple@abht.ma"
                            value="{{ old('email') }}" required autofocus>
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>Mot de passe</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" id="password"
                            class="form-control" placeholder="••••••••" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <label style="display:flex; align-items:center; gap:8px; color:rgba(255,255,255,0.5); font-size:13px; cursor:pointer;">
                        <input type="checkbox" name="remember" style="width:15px; height:15px;">
                        Se souvenir de moi
                    </label>
                    <span style="color:rgba(255,255,255,0.3); font-size:13px;">
                        Accès réservé aux membres
                    </span>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> &nbsp; SE CONNECTER
                </button>
            </form>

            <div class="footer-text">
                © 2025 AOS-ABHT — Tous droits réservés<br>
                <span style="color:rgba(255,255,255,0.2);">Agence du Bassin Hydraulique du Tensift — Marrakech</span>
            </div>
        </div>
    </div>

</body>
</html>
