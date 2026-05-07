@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@600&display=swap');

    .form-card {
        background: white;
        border-radius: 16px;
        padding: 36px;
        box-shadow: 0 1px 6px rgba(0,0,0,0.07);
        max-width: 680px;
        font-family: 'DM Sans', sans-serif;
    }

    .form-card h1 {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        color: #1e293b;
        margin-bottom: 28px;
    }

    .form-card label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 6px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-card input,
    .form-card select,
    .form-card textarea {
        width: 100%;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        color: #374151;
        outline: none;
        transition: border-color 0.2s;
        background: #f8fafc;
    }

    .form-card input:focus,
    .form-card select:focus,
    .form-card textarea:focus {
        border-color: #1e293b;
        background: white;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }

    .form-group { margin-bottom: 18px; }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 28px;
    }

    .btn-save {
        background: #1e293b;
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-save:hover { background: #334155; }

    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        border: none;
        padding: 12px 28px;
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: background 0.2s;
    }

    .btn-cancel:hover { background: #e2e8f0; color: #475569; }
</style>

<div class="form-card">
    <h1>📅 Nouveau Rendez-vous</h1>

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.rendezvous.store') }}" method="POST">
        @csrf

        {{-- Patient --}}
        <div class="form-group">
            <label>👤 Patient</label>
            <select name="patient_id" required>
                <option value="">-- Sélectionner un patient --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                        {{ $patient->nom }} {{ $patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Date & Heure --}}
        <div class="form-row">
            <div>
                <label>📆 Date</label>
                <input type="date" name="date" value="{{ old('date') }}" required min="{{ date('Y-m-d') }}">
            </div>
            <div>
                <label>🕐 Heure</label>
                <input type="time" name="heure" value="{{ old('heure') }}" required>
            </div>
        </div>

        {{-- Motif & Statut --}}
        <div class="form-row">
            <div>
                <label>📝 Motif</label>
                <input type="text" name="motif" value="{{ old('motif') }}" placeholder="Ex: Consultation générale">
            </div>
            <div>
                <label>🔖 Statut</label>
                <select name="statut">
                    <option value="planifie"  {{ old('statut') == 'planifie'  ? 'selected' : '' }}>Planifie</option>
                    <option value="confirme"  {{ old('statut') == 'confirme'  ? 'selected' : '' }}>Confirme</option>
                    <option value="annule"    {{ old('statut') == 'annule'    ? 'selected' : '' }}>Annule</option>
                    <option value="termine"   {{ old('statut') == 'termine'   ? 'selected' : '' }}>Termine</option>
                </select>
            </div>
        </div>

        {{-- Actions --}}
        <div class="form-actions">
            <button type="submit" class="btn-save">✅ Enregistrer</button>
            <a href="{{ route('admin.rendezvous.index') }}" class="btn-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection
