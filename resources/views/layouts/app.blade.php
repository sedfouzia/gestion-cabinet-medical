<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cabinet Médical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #1e293b;
            color: white;
            padding: 20px;
            z-index: 100;
        }
        .sidebar h4 {
            padding: 10px 0 20px;
            border-bottom: 1px solid #334155;
            margin-bottom: 10px;
        }
        .sidebar a {
            display: block;
            color: #cbd5e1;
            padding: 10px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 4px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #334155;
            color: white;
        }
        .content {
            margin-left: 260px;
            padding: 20px;
        }
        .topbar {
            background: white;
            border-bottom: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #1e293b;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }
        .badge-role {
            font-size: 10px;
            padding: 3px 8px;
            border-radius: 20px;
            background: #334155;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <h4>🏥 Cabinet</h4>

        {{-- ── MENU ADMIN ── --}}
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('admin.patients.index') }}">👤 Patients</a>
            <a href="{{ route('admin.rendezvous.index') }}">📅 Rendez-vous</a>
            <a href="{{ route('medecin.ordonnances.index') }}">📄 Ordonnances</a>
            <a href="{{ route('admin.factures.index') }}">🧾 Factures</a>

        {{-- ── MENU MÉDECIN ── --}}
        @elseif(Auth::user()->role === 'medecin')
            <a href="{{ route('medecin.dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('medecin.patients.index') }}">👤 Patients</a>
            <a href="{{ route('medecin.rendezvous.index') }}">📅 Rendez-vous</a>
            <a href="{{ route('medecin.ordonnances.index') }}">📄 Ordonnances</a>

        {{-- ── MENU PATIENT ── --}}
        @elseif(Auth::user()->role === 'patient')
            <a href="{{ route('patient.dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('patient.ordonnances.index') }}">📄 Mes Ordonnances</a>
            <a href="{{ route('patient.factures.index') }}">🧾 Mes Factures</a>
            <a href="{{ route('patient.rendezvous.index') }}">📅 Mes Rendez-vous</a>
        @endif

    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="content">

        {{-- TOPBAR --}}
        <div class="topbar">
            <div>
                <span class="text-muted">Bienvenue, <strong>{{ Auth::user()->name }}</strong></span>
                <span class="badge-role ms-2">{{ Auth::user()->role }}</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <span class="text-muted">{{ Auth::user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Se déconnecter</button>
                </form>
            </div>
        </div>

        {{-- Messages flash --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                ❌ {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- CONTENU --}}
        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
