@extends('layouts.app')

@section('title', 'Tableau de bord')

@php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::user();
@endphp

@push('styles')
<style>
    :root {
        --gold:        #C9A84C;
        --gold-light:  #E8C97A;
        --dark:        #0A0E1A;
        --dark-card:   #0F1525;
        --dark-border: #1E2740;
        --text:        #E8EAF0;
        --text-muted:  #6B7A99;
        --sidebar-w:   260px;
    }

    body { display: flex; min-height: 100vh; }

    /* ── Sidebar ─────────────────────────────────────────────── */
    .sidebar {
        width: var(--sidebar-w);
        background: var(--dark-card);
        border-right: 1px solid var(--dark-border);
        display: flex;
        flex-direction: column;
        position: fixed;
        inset: 0 auto 0 0;
        z-index: 100;
    }

    .sidebar-brand {
        padding: 28px 24px 24px;
        border-bottom: 1px solid var(--dark-border);
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .sidebar-brand svg {
        width: 36px; height: 36px;
        flex-shrink: 0;
        filter: drop-shadow(0 0 8px rgba(201,168,76,0.35));
    }

    .sidebar-brand-text h2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.3rem;
        font-weight: 400;
        color: var(--text);
        letter-spacing: 0.06em;
    }

    .sidebar-brand-text h2 span { color: var(--gold); }

    .sidebar-brand-text p {
        font-size: 0.68rem;
        color: var(--text-muted);
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-top: 2px;
    }

    .sidebar-nav {
        flex: 1;
        padding: 20px 12px;
        overflow-y: auto;
    }

    .nav-section-title {
        font-size: 0.65rem;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--text-muted);
        padding: 10px 12px 6px;
        opacity: 0.6;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        border-radius: 8px;
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 400;
        transition: all 0.2s;
        margin-bottom: 2px;
        cursor: pointer;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
    }

    .nav-item:hover {
        background: rgba(201,168,76,0.07);
        color: var(--text);
    }

    .nav-item.active {
        background: rgba(201,168,76,0.12);
        color: var(--gold);
        border-left: 2px solid var(--gold);
    }

    .nav-item .nav-icon {
        font-size: 1rem;
        width: 20px;
        text-align: center;
        flex-shrink: 0;
    }

    .sidebar-footer {
        padding: 16px 12px;
        border-top: 1px solid var(--dark-border);
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        border-radius: 8px;
        margin-bottom: 8px;
    }

    .user-avatar {
        width: 36px; height: 36px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        color: var(--dark);
        font-weight: 700;
        flex-shrink: 0;
    }

    .user-details h4 {
        font-size: 0.82rem;
        color: var(--text);
        font-weight: 500;
    }

    .user-details p {
        font-size: 0.7rem;
        color: var(--text-muted);
        margin-top: 1px;
    }

    /* ── Contenu principal ───────────────────────────────────── */
    .main-content {
        margin-left: var(--sidebar-w);
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .topbar {
        background: var(--dark-card);
        border-bottom: 1px solid var(--dark-border);
        padding: 16px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 50;
    }

    .topbar h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        font-weight: 300;
        color: var(--text);
        letter-spacing: 0.05em;
    }

    .topbar-date {
        font-size: 0.78rem;
        color: var(--text-muted);
    }

    .page-body {
        padding: 32px;
        flex: 1;
    }

    /* ── Cartes stats ────────────────────────────────────────── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        border-radius: 12px;
        padding: 24px;
        position: relative;
        overflow: hidden;
        animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) both;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--gold), var(--gold-light));
        opacity: 0;
        transition: opacity 0.3s;
    }

    .stat-card:hover::before { opacity: 1; }

    .stat-card:nth-child(1) { animation-delay: 0.05s; }
    .stat-card:nth-child(2) { animation-delay: 0.10s; }
    .stat-card:nth-child(3) { animation-delay: 0.15s; }
    .stat-card:nth-child(4) { animation-delay: 0.20s; }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .stat-icon {
        font-size: 1.6rem;
        margin-bottom: 14px;
    }

    .stat-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2.2rem;
        font-weight: 300;
        color: var(--gold);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        letter-spacing: 0.1em;
        text-transform: uppercase;
        margin-top: 6px;
    }

    /* ── Section activité récente ────────────────────────────── */
    .section-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.2rem;
        font-weight: 400;
        color: var(--text);
        letter-spacing: 0.05em;
        margin-bottom: 16px;
    }

    .card {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        padding: 16px 24px;
        border-bottom: 1px solid var(--dark-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-header h3 {
        font-size: 0.85rem;
        color: var(--text);
        font-weight: 500;
        letter-spacing: 0.05em;
    }

    .badge {
        font-size: 0.7rem;
        padding: 3px 10px;
        border-radius: 20px;
        background: rgba(201,168,76,0.12);
        color: var(--gold);
        border: 1px solid rgba(201,168,76,0.25);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        padding: 12px 24px;
        font-size: 0.7rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--text-muted);
        text-align: left;
        border-bottom: 1px solid var(--dark-border);
        font-weight: 500;
    }

    td {
        padding: 14px 24px;
        font-size: 0.85rem;
        color: var(--text);
        border-bottom: 1px solid rgba(30,39,64,0.5);
    }

    tr:last-child td { border-bottom: none; }

    tr:hover td { background: rgba(201,168,76,0.03); }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 500;
    }

    .status-confirmed {
        background: rgba(46,204,113,0.1);
        color: #6effa8;
        border: 1px solid rgba(46,204,113,0.2);
    }

    .status-pending {
        background: rgba(201,168,76,0.1);
        color: var(--gold-light);
        border: 1px solid rgba(201,168,76,0.2);
    }

    .status-cancelled {
        background: rgba(231,76,60,0.1);
        color: #ff8a8a;
        border: 1px solid rgba(231,76,60,0.2);
    }

    /* Bouton déconnexion */
    .btn-logout {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        background: rgba(231,76,60,0.08);
        border: 1px solid rgba(231,76,60,0.2);
        border-radius: 8px;
        color: #ff8a8a;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s;
        width: 100%;
        font-family: 'DM Sans', sans-serif;
    }

    .btn-logout:hover {
        background: rgba(231,76,60,0.15);
    }
</style>
@endpush

@section('content')

{{-- Sidebar --}}
<aside class="sidebar">
    {{-- Logo --}}
    <div class="sidebar-brand">
        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="32" cy="32" r="31" stroke="#C9A84C" stroke-width="1"/>
            <path d="M32 14 L32 50 M14 32 L50 32" stroke="#C9A84C" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="32" cy="32" r="6" fill="none" stroke="#C9A84C" stroke-width="1.5"/>
        </svg>
        <div class="sidebar-brand-text">
            <h2>Medi<span>Admin</span></h2>
            <p>Cabinet Médical</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">
        <div class="nav-section-title">Principal</div>

        <a href="{{ route('admin.dashboard') }}" class="nav-item active">
            <span class="nav-icon">📊</span> Tableau de bord
        </a>
        <a href="#" class="nav-item">
            <span class="nav-icon">👥</span> Patients
        </a>
        <a href="#" class="nav-item">
            <span class="nav-icon">📅</span> Rendez-vous
        </a>
        <a href="#" class="nav-item">
            <span class="nav-icon">🩺</span> Consultations
        </a>

        <div class="nav-section-title" style="margin-top:12px;">Gestion</div>

        <a href="{{ route('medecin.ordonnances.index') }}" class="nav-item">
            <span class="nav-icon">💊</span> Ordonnances
        </a>
        <a href="{{ route('medecin.factures.index') }}" class="nav-item">
    <span class="nav-icon">💳</span> Facturation
</a>
        <a href="#" class="nav-item">
            <span class="nav-icon">⚙️</span> Paramètres
        </a>
    </nav>

    {{-- Utilisateur connecté --}}
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
            </div>
            <div class="user-details">
                <h4>{{ $user->name ?? 'Administrateur' }}</h4>
                <p>{{ $user->email ?? '' }}</p>
            </div>
        </div>

        {{-- Formulaire de déconnexion --}}
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <span>🚪</span> Se déconnecter
            </button>
        </form>
    </div>
</aside>

{{-- Contenu principal --}}
<main class="main-content">

    {{-- Barre supérieure --}}
    <div class="topbar">
        <h1>Tableau de bord</h1>
        <div class="topbar-date">
            {{ ucfirst(\Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM YYYY')) }}
        </div>
    </div>

    <div class="page-body">

        {{-- Stats --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-value">—</div>
                <div class="stat-label">Patients</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-value">—</div>
                <div class="stat-label">RDV aujourd'hui</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🩺</div>
                <div class="stat-value">—</div>
                <div class="stat-label">Consultations</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💳</div>
                <div class="stat-value">—</div>
                <div class="stat-label">Factures en attente</div>
            </div>
        </div>

        {{-- Tableau RDV récents --}}
        <h2 class="section-title">Rendez-vous récents</h2>
        <div class="card">
            <div class="card-header">
                <h3>Derniers rendez-vous</h3>
                <span class="badge">Aujourd'hui</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Heure</th>
                        <th>Motif</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Remplacer par @foreach($rendezvous as $rdv) quand les données seront disponibles --}}
                    <tr>
                        <td colspan="4" style="text-align:center; color:var(--text-muted); padding:32px;">
                            Aucun rendez-vous pour le moment
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</main>

@endsection
