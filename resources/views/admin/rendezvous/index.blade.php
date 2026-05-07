@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@600&display=swap');

    .rdv-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }

    .rdv-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 26px;
        color: #1e293b;
        margin: 0;
    }

    .btn-add {
        background: #1e293b;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.2s;
    }

    .btn-add:hover { background: #334155; color: white; }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: white;
        border-radius: 14px;
        padding: 20px;
        border-left: 4px solid;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }

    .stat-card.planifie  { border-color: #3b82f6; }
    .stat-card.confirme  { border-color: #10b981; }
    .stat-card.annule    { border-color: #ef4444; }
    .stat-card.termine   { border-color: #8b5cf6; }

    .stat-card .stat-number {
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        color: #1e293b;
        line-height: 1;
    }

    .stat-card .stat-label {
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        color: #94a3b8;
        margin-top: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .rdv-table-wrap {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    .rdv-table-wrap table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'DM Sans', sans-serif;
    }

    .rdv-table-wrap thead {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }

    .rdv-table-wrap thead th {
        padding: 14px 18px;
        text-align: left;
        font-size: 11px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .rdv-table-wrap tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s;
    }

    .rdv-table-wrap tbody tr:hover { background: #f8fafc; }
    .rdv-table-wrap tbody tr:last-child { border-bottom: none; }

    .rdv-table-wrap tbody td {
        padding: 14px 18px;
        font-size: 14px;
        color: #374151;
        vertical-align: middle;
    }

    .patient-name {
        font-weight: 600;
        color: #1e293b;
    }

    .patient-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #1e293b;
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        margin-right: 10px;
    }

    .badge-statut {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-planifie  { background: #dbeafe; color: #1d4ed8; }
    .badge-confirme  { background: #d1fae5; color: #065f46; }
    .badge-annule    { background: #fee2e2; color: #991b1b; }
    .badge-termine   { background: #ede9fe; color: #5b21b6; }

    .action-btns { display: flex; gap: 8px; }

    .btn-edit, .btn-del {
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: opacity 0.2s;
    }

    .btn-edit { background: #e0f2fe; color: #0369a1; }
    .btn-edit:hover { background: #bae6fd; color: #0369a1; }
    .btn-del  { background: #fee2e2; color: #dc2626; }
    .btn-del:hover { background: #fecaca; color: #dc2626; }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
        font-family: 'DM Sans', sans-serif;
    }

    .empty-state .icon { font-size: 48px; margin-bottom: 12px; }
    .empty-state p { font-size: 15px; }

    .search-bar {
        background: white;
        border-radius: 12px;
        padding: 12px 18px;
        margin-bottom: 18px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .search-bar input {
        border: none;
        outline: none;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        color: #374151;
        flex: 1;
        background: transparent;
    }

    .search-bar select {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 12px;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        color: #374151;
        outline: none;
    }
</style>

{{-- HEADER --}}
<div class="rdv-header">
    <h1>📅 Rendez-vous</h1>
    <a href="{{ route('admin.rendezvous.create') }}" class="btn-add">+ Nouveau rendez-vous</a>
</div>

{{-- STATS --}}
<div class="stats-row">
    <div class="stat-card planifie">
        <div class="stat-number">{{ $rendezvous->where('statut', 'planifie')->count() }}</div>
        <div class="stat-label">planifies</div>
    </div>
    <div class="stat-card confirme">
        <div class="stat-number">{{ $rendezvous->where('statut', 'confirme')->count() }}</div>
        <div class="stat-label">confirmes</div>
    </div>
    <div class="stat-card annule">
        <div class="stat-number">{{ $rendezvous->where('statut', 'annule')->count() }}</div>
        <div class="stat-label">annules</div>
    </div>
    <div class="stat-card termine">
        <div class="stat-number">{{ $rendezvous->where('statut', 'termine')->count() }}</div>
        <div class="stat-label">termines</div>
    </div>
</div>

{{-- SEARCH --}}
<div class="search-bar">
    <span>🔍</span>
    <input type="text" id="searchInput" placeholder="Rechercher un patient, motif...">
    <select id="filterStatut" onchange="filterTable()">
        <option value="">Tous les statuts</option>
        <option value="planifie">Planifie</option>
        <option value="confirme">Confirme</option>
        <option value="annule">Annule</option>
        <option value="termine">Termine</option>
    </select>
</div>

{{-- TABLE --}}
<div class="rdv-table-wrap">
    @if($rendezvous->isEmpty())
        <div class="empty-state">
            <div class="icon">📭</div>
            <p>Aucun rendez-vous enregistré.</p>
            <a href="{{ route('admin.rendezvous.create') }}" class="btn-add" style="display:inline-block;margin-top:12px;">
                + Ajouter le premier rendez-vous
            </a>
        </div>
    @else
    <table id="rdvTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Patient</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Motif</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rendezvous as $rdv)
            <tr>
                <td style="color:#94a3b8;font-size:12px;">{{ $loop->iteration }}</td>
                <td>
                    <div style="display:flex;align-items:center;">
                        <div class="patient-avatar">
                            {{ strtoupper(substr($rdv->patient->nom ?? 'P', 0, 1)) }}
                        </div>
                        <div>
                            <div class="patient-name">
                                {{ $rdv->patient->nom ?? '—' }} {{ $rdv->patient->prenom ?? '' }}
                            </div>
                            <div style="font-size:11px;color:#94a3b8;">
                                {{ $rdv->patient->telephone ?? '' }}
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <strong>{{ \Carbon\Carbon::parse($rdv->date)->format('d/m/Y') }}</strong>
                    <div style="font-size:11px;color:#94a3b8;">
                        {{ \Carbon\Carbon::parse($rdv->date)->locale('fr')->isoFormat('dddd') }}
                    </div>
                </td>
                <td>🕐 {{ $rdv->heure }}</td>
                <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    {{ $rdv->motif ?? '—' }}
                </td>
                <td>
                    <span class="badge-statut badge-{{ $rdv->statut ?? 'planifie' }}">
                        {{ $rdv->statut ?? 'planifie' }}
                    </span>
                </td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('admin.rendezvous.edit', $rdv->id) }}" class="btn-edit">✏️ Modifier</a>
                        <form method="POST" action="{{ route('admin.rendezvous.destroy', $rdv->id) }}"
                              onsubmit="return confirm('Supprimer ce rendez-vous ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-del">🗑️ Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', filterTable);

function filterTable() {
    const search  = document.getElementById('searchInput').value.toLowerCase();
    const statut  = document.getElementById('filterStatut').value.toLowerCase();
    const rows    = document.querySelectorAll('#rdvTable tbody tr');

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const matchSearch = text.includes(search);
        const matchStatut = statut === '' || text.includes(statut);
        row.style.display = matchSearch && matchStatut ? '' : 'none';
    });
}
</script>
@endsection
