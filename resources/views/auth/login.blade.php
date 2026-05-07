<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — MediCab</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #0D1B2A;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Décor de fond */
        .bg-orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(80px);
        }
        .orb-1 { width:500px;height:500px;background:radial-gradient(circle,rgba(201,168,76,0.12),transparent 70%);top:-100px;right:-100px; }
        .orb-2 { width:400px;height:400px;background:radial-gradient(circle,rgba(30,45,69,0.8),transparent 70%);bottom:-80px;left:-80px; }
        .orb-3 { width:300px;height:300px;background:radial-gradient(circle,rgba(201,168,76,0.06),transparent 70%);bottom:50px;right:20%; }

        /* Grid décoratif */
        .bg-grid {
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(201,168,76,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(201,168,76,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }

        .login-card {
            background: rgba(22,32,51,0.92);
            border: 1px solid rgba(201,168,76,0.2);
            border-radius: 20px;
            padding: 48px 44px;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 10;
            backdrop-filter: blur(20px);
            box-shadow: 0 30px 80px rgba(0,0,0,0.5), inset 0 1px 0 rgba(201,168,76,0.1);
            animation: fadeInUp 0.5s ease both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-logo {
            text-align: center;
            margin-bottom: 36px;
        }

        .logo-icon {
            width: 64px; height: 64px;
            border-radius: 18px;
            background: linear-gradient(135deg, #C9A84C, #A87D2A);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 16px;
            box-shadow: 0 8px 24px rgba(201,168,76,0.35);
        }

        .login-logo h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 700;
            color: #C9A84C;
            letter-spacing: 1px;
        }

        .login-logo p {
            font-size: 12px;
            color: #8FA0B5;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(201,168,76,0.3), transparent);
            margin-bottom: 32px;
        }

        .form-label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #8FA0B5;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
            margin-bottom: 20px;
        }

        .input-wrap i {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #8FA0B5;
            font-size: 16px;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            background: rgba(13,27,42,0.6);
            border: 1.5px solid rgba(201,168,76,0.15);
            border-radius: 10px;
            padding: 12px 14px 12px 42px;
            font-size: 14px;
            color: #FAFBFC;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.25s;
        }

        .form-input::placeholder { color: #4A5A6A; }

        .form-input:focus {
            outline: none;
            border-color: rgba(201,168,76,0.5);
            background: rgba(13,27,42,0.8);
            box-shadow: 0 0 0 3px rgba(201,168,76,0.10);
        }

        .form-input.is-invalid {
            border-color: rgba(239,68,68,0.6);
        }

        .error-msg {
            font-size: 12px;
            color: #F87171;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        .remember-row input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: #C9A84C;
            cursor: pointer;
        }

        .remember-row label {
            font-size: 13px;
            color: #8FA0B5;
            cursor: pointer;
            user-select: none;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #C9A84C, #A87D2A);
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-size: 14px;
            font-weight: 700;
            color: white;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            letter-spacing: 0.5px;
            transition: all 0.25s;
            box-shadow: 0 4px 16px rgba(201,168,76,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(201,168,76,0.45);
        }

        .btn-login:active { transform: translateY(0); }

        .alert-danger {
            background: rgba(220,38,38,0.1);
            border: 1px solid rgba(220,38,38,0.3);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            color: #FCA5A5;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .demo-info {
            margin-top: 24px;
            text-align: center;
            font-size: 11.5px;
            color: #4A5A6A;
            border-top: 1px solid rgba(201,168,76,0.08);
            padding-top: 20px;
        }

        .demo-info strong { color: #C9A84C; }
    </style>
</head>
<body>

<div class="bg-grid"></div>
<div class="bg-orb orb-1"></div>
<div class="bg-orb orb-2"></div>
<div class="bg-orb orb-3"></div>

<div class="login-card">
    <div class="login-logo">
        <div class="logo-icon">🏥</div>
        <h1>MediCab</h1>
        <p>Cabinet Médical</p>
    </div>

    <div class="divider"></div>

    @if($errors->any())
        <div class="alert-danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ $errors->first() }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div>
            <label class="form-label">Adresse Email</label>
            <div class="input-wrap">
                <i class="bi bi-envelope"></i>
                <input
                    type="email"
                    name="email"
                    class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    value="{{ old('email', 'admin@cabinet.ma') }}"
                    placeholder="docteur@cabinet.ma"
                    autofocus
                    required
                >
            </div>
            @error('email')
                <div class="error-msg"><i class="bi bi-x-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="form-label">Mot de passe</label>
            <div class="input-wrap">
                <i class="bi bi-lock"></i>
                <input
                    type="password"
                    name="password"
                    class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="••••••••"
                    required
                >
            </div>
            @error('password')
                <div class="error-msg"><i class="bi bi-x-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="remember-row">
            <input type="checkbox" name="remember" id="remember" value="1">
            <label for="remember">Se souvenir de moi</label>
        </div>

        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right"></i>
            Se connecter
        </button>
    </form>

    <div class="demo-info">
        Demo : <strong>admin@cabinet.ma</strong> / <strong>password123</strong>
    </div>
</div>

</body>
</html>
