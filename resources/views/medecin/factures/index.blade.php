@extends('layouts.app')

@section('title', 'Factures')

@php
    use Illuminate\Support\Facades\Auth;
    $role      = Auth::user()->role ?? 'admin';
    $isMedecin = $role === 'medecin';
    $isAdmin   = $role === 'admin';
    $prefix    = $isMedecin ? 'medecin.' : 'admin.';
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
    }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 26px;
        flex-wrap: wrap;
        gap: 14px;
    }

    .page-header h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.8rem;
        font-weight: 300;
        color: var(--text);
        letter-spacing: 0.05em;
    }

    .page-header h1 span { color: var(--gold); }

    /* ── Boutons ──────────────────────────────────────────────── */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        border-radius: 8px;
        font-size: 0.83rem;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        border: none;
        font-family: inherit;
        transition: all 0.18s;
    }
    .btn-primary {
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        color: #0A0E1A;
    }
    .btn-primary:hover { opacity: 0.88; }
    .btn-outline {
        background: transparent;
        border: 1px solid var(--dark-border);
        color: var(--text-muted);
    }
    .btn-outline:hover { border-color: rgba(201,168,76,0.4); color: var(--gold); }

    /* ── Stats ──────────────────────────────────────────────────── */
    .totaux-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .totaux-card {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        border-radius: 10px;
        padding: 18px 20px;
        animation: fadeUp 0.4s cubic-bezier(0.16,1,0.3,1) both;
    }
    .totaux-card:nth-child(1) { animation-delay:.04s; }
    .totaux-card:nth-child(2) { animation-delay:.08s; }
    .totaux-card:nth-child(3) { animation-delay:.12s; }
    .totaux-card:nth-child(4) { animation-delay:.16s; }

    @keyframes fadeUp {
        from { opacity:0; transform:translateY(12px); }
        to   { opacity:1; transform:translateY(0); }
    }

    .totaux-card .tc-label {
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.14em;
        color: var(--text-muted);
        margin-bottom: 8px;
    }
    .totaux-card .tc-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.7rem;
        font-weight: 300;
        line-height: 1;
    }
    .tc-gold   { color: var(--gold); }
    .tc-green  { color: #6effa8; }
    .tc-red    { color: #ff8a8a; }
    .tc-blue   { color: #7EB5FF; }

    /* ── Filtres ─────────────────────────────────────────────── */
    .filters-bar {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-input, .filter-select {
        background: rgba(255,255,255,0.04);
        border: 1px solid var(--dark-border);
        border-radius: 7px;
        padding: 8px 13px;
        font-size: 0.82rem;
        color: var(--text);
        font-family: inherit;
        outline: none;
        transition: border-color 0.18s;
    }
    .filter-input:focus, .filter-select:focus {
        border-color: rgba(201,168,76,0.45);
    }
    .filter-input { min-width: 220px; }
    .filter-select { min-width: 140px; }

    .filter-input::placeholder { color: var(--text-muted); }
    .filter-select option       { background: #0F1525; color: var(--text); }

    .btn-filter {
        padding: 8px 16px;
        background: rgba(201,168,76,0.1);
        border: 1px solid rgba(201,168,76,0.28);
        border-radius: 7px;
        color: var(--gold);
        font-size: 0.82rem;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.18s;
        text-decoration: none;
    }
    .btn-filter:hover { background: rgba(201,168,76,0.18); }

    /* ── Tableau ─────────────────────────────────────────────── */
    .table-card {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .table-header {
        padding: 14px 22px;
        border-bottom: 1px solid var(--dark-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .table-header h3 { font-size: 0.84rem; color: var(--text); font-weight: 500; }

    .role-indicator {
        font-size: 0.7rem;
        padding: 3px 11px;
        border-radius: 20px;
        font-weight: 500;
    }
    .ri-medecin { background:rgba(59,130,246,0.12); color:#7EB5FF; border:1px solid rgba(59,130,246,0.22); }
    .ri-admin   { background:rgba(160,174,192,0.1);  color:#CBD5E1; border:1px solid rgba(160,174,192,0.2); }

    table { width: 100%; border-collapse: collapse; }
    th {
        padding: 11px 20px;
        font-size: 0.67rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--text-muted);
        text-align: left;
        border-bottom: 1px solid var(--dark-border);
        font-weight: 500;
    }
    td {
        padding: 13px 20px;
        font-size: 0.84rem;
        color: var(--text);
        border-bottom: 1px solid rgba(30,39,64,0.4);
        vertical-align: middle;
    }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: rgba(201,168,76,0.022); }

    .numero-cell {
        font-family: 'DM Mono', monospace;
        font-size: 0.76rem;
        color: var(--text-muted);
        letter-spacing: 0.05em;
    }

    .patient-name { font-weight: 500; color: var(--text); }
    .patient-sub  { font-size: 0.72rem; color: var(--text-muted); margin-top: 2px; }

    .montant-cell { font-weight: 600; color: var(--gold); font-size: 0.9rem; }
    .montant-paye { font-size: 0.73rem; color: #6effa8; margin-top: 2px; }

    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 500;
    }
    .sb-payee    { background:rgba(46,204,113,0.1); color:#6effa8; border:1px solid rgba(46,204,113,0.2); }
    .sb-impayee  { background:rgba(231,76,60,0.1);  color:#ff8a8a; border:1px solid rgba(231,76,60,0.2); }
    .sb-partielle{ background:rgba(201,168,76,0.12);color:var(--gold-light); border:1px solid rgba(201,168,76,0.25); }

    .actions-cell { white-space: nowrap; }

    .act-btn {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 11px;
        border-radius: 6px;
        font-size: 0.73rem;
        text-decoration: none;
        transition: all 0.16s;
        border: 1px solid var(--dark-border);
        color: var(--text-muted);
        background: transparent;
        cursor: pointer;
        font-family: inherit;
        margin-right: 3px;
    }
    .act-btn:hover        { background:rgba(201,168,76,0.08); border-color:rgba(201,168,76,0.35); color:var(--gold); }
    .act-btn.pdf:hover    { background:rgba(59,130,246,0.08); border-color:rgba(59,130,246,0.35); color:#7EB5FF; }
    .act-btn.print:hover  { background:rgba(160,174,192,0.08); border-color:rgba(160,174,192,0.3); color:#CBD5E1; }
    .act-btn.del:hover    { background:rgba(231,76,60,0.08); border-color:rgba(231,76,60,0.3); color:#ff8a8a; }

    /* ── Pagination ──────────────────────────────────────────── */
    .pagination-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-top: 1px solid var(--dark-border);
        font-size: 0.8rem;
        color: var(--text-muted);
        flex-wrap: wrap;
        gap: 10px;
    }

    /* ── Vide ────────────────────────────────────────────────── */
    .empty-state {
        text-align: center;
        padding: 50px 22px;
        color: var(--text-muted);
    }
    .empty-state .ei { font-size: 2.5rem; margin-bottom: 12px; opacity: 0.45; }
    .empty-state p   { font-size: 0.9rem; }

    /* ── Tooltip admin ───────────────────────────────────────── */
    .admin-notice {
        background: rgba(160,174,192,0.07);
        border: 1px solid rgba(160,174,192,0.18);
        border-left: 3px solid #CBD5E1;
        padding: 10px 16px;
        border-radius: 7px;
        font-size: 0.78rem;
        color: #A0AEC0;
        margin-bottom: 18px;
    }
</style>
@endpush

@section('content')
<div style="padding: 28px 30px;">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h1>Factures <span>/ Facturation</span></h1>
            <p style="font-size:0.8rem; color:var(--text-muted); margin-top:4px;">
                @if($isMedecin)
                    Gérez et téléchargez vos factures en PDF
                @else
                    Consultez et imprimez les factures
                @endif
            </p>
        </div>
        <div style="display:flex; gap:10px; align-items:center;">
            @if($isMedecin)
            <a href="{{ route('medecin.factures.create') }}" class="btn btn-primary">
                ＋ Nouvelle facture
            </a>
            @endif
        </div>
    </div>

    {{-- Notice admin --}}
    @if($isAdmin)
    <div class="admin-notice">
        🖨 &nbsp;<strong>Mode administrateur</strong> — Vous pouvez consulter et imprimer les factures.
        Le téléchargement PDF est réservé aux médecins.
    </div>
    @endif

    {{-- Flash --}}
    @if(session('success'))
    <div style="background:rgba(46,204,113,0.1); border:1px solid rgba(46,204,113,0.2); color:#6effa8;
                padding:11px 18px; border-radius:8px; margin-bottom:20px; font-size:0.84rem;">
        ✔ {{ session('success') }}
    </div>
    @endif

    {{-- Totaux --}}
    <div class="totaux-grid">
        <div class="totaux-card">
            <div class="tc-label">Total général</div>
            <div class="tc-value tc-gold">{{ number_format($totaux['total'], 2, ',', ' ') }} <small style="font-size:0.9rem;">MAD</small></div>
        </div>
        <div class="totaux-card">
            <div class="tc-label">Payées</div>
            <div class="tc-value tc-green">{{ number_format($totaux['payees'], 2, ',', ' ') }} <small style="font-size:0.9rem;">MAD</small></div>
        </div>
        <div class="totaux-card">
            <div class="tc-label">Impayées</div>
            <div class="tc-value tc-red">{{ number_format($totaux['impayees'], 2, ',', ' ') }} <small style="font-size:0.9rem;">MAD</small></div>
        </div>
        <div class="totaux-card">
            <div class="tc-label">Ce mois</div>
            <div class="tc-value tc-blue">{{ number_format($totaux['ce_mois'], 2, ',', ' ') }} <small style="font-size:0.9rem;">MAD</small></div>
        </div>
    </div>

    {{-- Filtres --}}
    <form method="GET" action="{{ route($prefix . 'factures.index') }}">
        <div class="filters-bar">
            <input type="text" name="search" class="filter-input"
                   placeholder="🔍 Rechercher un patient…"
                   value="{{ $search ?? '' }}">

            <select name="statut" class="filter-select">
                <option value="">Tous les statuts</option>
                <option value="payee"     {{ ($statut ?? '') === 'payee'     ? 'selected' : '' }}>✔ Payée</option>
                <option value="impayee"   {{ ($statut ?? '') === 'impayee'   ? 'selected' : '' }}>✘ Impayée</option>
                <option value="partielle" {{ ($statut ?? '') === 'partielle' ? 'selected' : '' }}>◑ Partielle</option>
            </select>

            <input type="month" name="mois" class="filter-select"
                   value="{{ $mois ?? '' }}"
                   style="color:var(--text-muted);">

            <button type="submit" class="btn-filter">Filtrer</button>

            @if($search || $statut || $mois)
            <a href="{{ route($prefix . 'factures.index') }}" class="btn-filter" style="background:transparent; color:var(--text-muted); border-color:var(--dark-border);">
                ✕ Reset
            </a>
            @endif
        </div>
    </form>

    {{-- Tableau --}}
    <div class="table-card">
        <div class="table-header">
            <h3>Liste des factures</h3>
            @if($isMedecin)
                <span class="role-indicator ri-medecin">⬇ Téléchargement PDF</span>
            @else
                <span class="role-indicator ri-admin">🖨 Impression uniquement</span>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Patient</th>
                    <th>Montant</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Mode</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($factures as $facture)
                <tr>
                    <td class="numero-cell">{{ $facture->numero }}</td>
                    <td>
                        <div class="patient-name">
                            {{ optional($facture->patient)->nom }}
                            {{ optional($facture->patient)->prenom }}
                        </div>
                    </td>
                    <td>
                        <div class="montant-cell">{{ number_format($facture->montant, 2, ',', ' ') }} MAD</div>
                        @if($facture->montant_paye && $facture->montant_paye > 0)
                        <div class="montant-paye">Payé : {{ number_format($facture->montant_paye, 2, ',', ' ') }} MAD</div>
                        @endif
                    </td>
                    <td style="color:var(--text-muted); font-size:0.8rem;">
                        {{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}
                    </td>
                    <td>
                        @php
                            $sc = match($facture->statut) {
                                'payee'     => 'sb-payee',
                                'impayee'   => 'sb-impayee',
                                'partielle' => 'sb-partielle',
                                default     => '',
                            };
                            $sl = match($facture->statut) {
                                'payee'     => '✔ Payée',
                                'impayee'   => '✘ Impayée',
                                'partielle' => '◑ Partielle',
                                default     => ucfirst($facture->statut),
                            };
                        @endphp
                        <span class="status-badge {{ $sc }}">{{ $sl }}</span>
                    </td>
                    <td style="color:var(--text-muted); font-size:0.8rem;">
                        @if($facture->mode_paiement)
                            @php
                                $ml = match($facture->mode_paiement) {
                                    'especes'  => '💵 Espèces',
                                    'cheque'   => '📄 Chèque',
                                    'virement' => '🏦 Virement',
                                    'carte'    => '💳 Carte',
                                    default    => ucfirst($facture->mode_paiement),
                                };
                            @endphp
                            {{ $ml }}
                        @else
                            <span style="opacity:0.4;">—</span>
                        @endif
                    </td>
                    <td class="actions-cell">
                        {{-- Voir --}}
                        <a href="{{ route($prefix . 'factures.show', $facture) }}"
                           class="act-btn" title="Voir">👁</a>

                        @if($isMedecin)
                        {{-- Médecin : modifier --}}
                        <a href="{{ route('medecin.factures.edit', $facture) }}"
                           class="act-btn" title="Modifier">✏️</a>
                        {{-- Médecin : télécharger PDF --}}
                        <a href="{{ route('medecin.medecin.factures.pdf', $facture) }}"
                           class="act-btn pdf" title="Télécharger PDF">⬇ PDF</a>
                        {{-- Médecin : supprimer --}}
                        <form action="{{ route('medecin.factures.destroy', $facture) }}"
                              method="POST" style="display:inline;"
                              onsubmit="return confirm('Supprimer la facture {{ $facture->numero }} ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="act-btn del" title="Supprimer">🗑</button>
                        </form>

                        @else
                        {{-- Admin : modifier --}}
                        <a href="{{ route('admin.factures.edit', $facture) }}"
                           class="act-btn" title="Modifier">✏️</a>
                        {{-- Admin : imprimer (ouvre PDF inline dans navigateur) --}}
                        <a href="{{ route('admin.medecin.factures.pdf', $facture) }}"
                           target="_blank"
                           class="act-btn print" title="Imprimer">🖨 Imprimer</a>
                        {{-- Admin : supprimer --}}
                        <form action="{{ route('admin.factures.destroy', $facture) }}"
                              method="POST" style="display:inline;"
                              onsubmit="return confirm('Supprimer la facture {{ $facture->numero }} ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="act-btn del" title="Supprimer">🗑</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="ei">💳</div>
                            <p>Aucune facture trouvée</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($factures->hasPages())
        <div class="pagination-wrap">
            <span>{{ $factures->total() }} facture(s) — Page {{ $factures->currentPage() }} / {{ $factures->lastPage() }}</span>
            <div>{{ $factures->links() }}</div>
        </div>
        @endif
    </div>

</div>
@endsection
