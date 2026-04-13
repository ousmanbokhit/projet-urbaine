<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — AUO Gestion Stagiaires</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            min-height: 100vh;
            display: flex;
            font-family: 'Segoe UI', sans-serif;
        }
        .left-panel {
            width: 55%;
            background: linear-gradient(160deg, #004d26 0%, #006633 50%, #008844 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,.05);
            top: -100px;
            right: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,.05);
            bottom: -80px;
            left: -80px;
        }
        .left-panel .logo {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            animation: fadeInDown .8s ease;
        }
        .left-panel h1 {
            color: #fff;
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: .5rem;
            animation: fadeInDown 1s ease;
        }
        .left-panel p {
            color: rgba(255,255,255,.8);
            text-align: center;
            font-size: .95rem;
            animation: fadeInDown 1.2s ease;
        }
        .left-panel .stats {
            display: flex;
            gap: 2rem;
            margin-top: 3rem;
            animation: fadeInUp 1.4s ease;
        }
        .left-panel .stat {
            text-align: center;
            color: #fff;
        }
        .left-panel .stat .num {
            font-size: 2rem;
            font-weight: 700;
        }
        .left-panel .stat .lbl {
            font-size: .75rem;
            opacity: .8;
        }
        .right-panel {
            width: 45%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            padding: 2rem;
        }
        .login-box {
            width: 100%;
            max-width: 400px;
        }
        .login-box h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: .3rem;
        }
        .login-box .subtitle {
            color: #666;
            font-size: .9rem;
            margin-bottom: 2rem;
        }
        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .95rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            border-color: #006633;
            box-shadow: 0 0 0 3px rgba(0,102,51,.15);
        }
        .input-group-text {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px 0 0 10px;
            color: #006633;
        }
        .input-group .form-control {
            border-radius: 0 10px 10px 0;
            border-left: none;
        }
        .btn-login {
            background: #006633;
            border: none;
            border-radius: 10px;
            color: #fff;
            padding: .75rem;
            font-size: 1rem;
            font-weight: 600;
            width: 100%;
            transition: background .2s, transform .1s;
        }
        .btn-login:hover {
            background: #004d26;
            color: #fff;
            transform: translateY(-1px);
        }
        .btn-login:active { transform: translateY(0); }
        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
            color: #aaa;
            font-size: .8rem;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }
        .role-badges {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .role-badge {
            background: #e6f2eb;
            color: #006633;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: .75rem;
            font-weight: 600;
            cursor: pointer;
            border: 1.5px solid transparent;
            transition: all .2s;
        }
        .role-badge:hover {
            border-color: #006633;
            background: #d0e8d8;
        }
        @keyframes fadeInDown {
            from { opacity:0; transform:translateY(-20px); }
            to   { opacity:1; transform:translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity:0; transform:translateY(20px); }
            to   { opacity:1; transform:translateY(0); }
        }
        @media(max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; }
        }
    </style>
</head>
<body>

<!-- Panel gauche -->
<div class="left-panel">
    <div class="logo">🏛️</div>
    <h1>Agence Urbaine d'Oujda</h1>
    <p>Système de gestion des stagiaires<br>Plateforme administrative officielle</p>
    <div class="stats">
        <div class="stat">
            <div class="num">50+</div>
            <div class="lbl">Stagiaires</div>
        </div>
        <div class="stat">
            <div class="num">6</div>
            <div class="lbl">Départements</div>
        </div>
        <div class="stat">
            <div class="num">80+</div>
            <div class="lbl">Stages</div>
        </div>
    </div>
</div>

<!-- Panel droit -->
<div class="right-panel">
    <div class="login-box">
        <h2>Bon retour ! 👋</h2>
        <p class="subtitle">Connectez-vous à votre espace de gestion</p>

        @if($errors->any())
        <div class="alert alert-danger py-2 mb-3" style="border-radius:10px;">
            <i class="bi bi-exclamation-triangle me-2"></i>Email ou mot de passe incorrect.
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:.9rem;">Adresse email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email') }}" placeholder="email@auo.ma" autofocus required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:.9rem;">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control"
                        placeholder="••••••••" required>
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember" style="color:#666;">
                    Se souvenir de moi
                </label>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
            </button>
        </form>

        <div class="divider">Connexion rapide</div>

        <div class="role-badges">
            <div class="role-badge" onclick="remplir('admin@auo.ma')">
                👑 Admin
            </div>
            <div class="role-badge" onclick="remplir('gestionnaire@auo.ma')">
                📋 Gestionnaire
            </div>
            <div class="role-badge" onclick="remplir('consultant@auo.ma')">
                👁️ Consultant
            </div>
        </div>

        <div class="text-center mt-4" style="font-size:.75rem;color:#aaa;">
            © {{ date('Y') }} Agence Urbaine d'Oujda<br>
            Accès réservé au personnel autorisé
        </div>
    </div>
</div>

<script>
function remplir(email) {
    document.querySelector('input[name=email]').value = email;
    document.querySelector('input[name=password]').value = 'Admin@2025';
}
</script>
</body>
</html>