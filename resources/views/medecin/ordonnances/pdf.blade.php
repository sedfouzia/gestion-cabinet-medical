<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ordonnance #{{ $ordonnance->id }}</title>
<style>
    /* ── Reset & Base ─────────────────────────────────── */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
        color: #1a1a2e;
        background: #ffffff;
        padding: 0;
    }

    /* ── Bande décorative latérale gauche ───────────────── */
    /*.sidebar-accent {
        position: fixed;
        top: 0; left: 0;
        width: 8px;
        height: 100%;
        background: linear-gradient(180deg, #1a6b4a 0%, #2d9e6f 50%, #1a6b4a 100%);
    }

    /* ── Wrapper principal ──────────────────────────────── */
 .page {
    padding: 30px 40px 30px 55px;
    border-left: 8px solid #1a6b4a;
}
        
    

    /* ── En-tête ────────────────────────────────────────── */
    .header {
        display: table;
        width: 100%;
        margin-bottom: 28px;
        padding-bottom: 20px;
        border-bottom: 2px solid #1a6b4a;
    }

    .header-left {
        display: table-cell;
        vertical-align: middle;
        width: 60%;
    }

    .header-right {
        display: table-cell;
        vertical-align: middle;
        text-align: right;
        width: 40%;
    }

    .cabinet-name {
        font-size: 20px;
        font-weight: bold;
        color: #1a6b4a;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .cabinet-subtitle {
        font-size: 10px;
        color: #666;
        margin-top: 3px;
        letter-spacing: 0.5px;
    }

    .doc-label {
        font-size: 10px;
        color: #888;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .doc-number {
        font-size: 22px;
        font-weight: bold;
        color: #1a6b4a;
        margin-top: 2px;
    }

    .doc-date {
        font-size: 10px;
        color: #555;
        margin-top: 4px;
    }

    /* ── Titre central ──────────────────────────────────── */
    .title-band {
        background: #1a6b4a;
        color: #ffffff;
        text-align: center;
        padding: 10px 20px;
        font-size: 14px;
        font-weight: bold;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 24px;
    }

    /* ── Carte patient ──────────────────────────────────── */
    .patient-card {
        border: 1px solid #d4edda;
        border-left: 4px solid #1a6b4a;
        background: #f0faf5;
        padding: 12px 16px;
        margin-bottom: 22px;
        border-radius: 0 4px 4px 0;
    }

    .patient-card-label {
        font-size: 9px;
        color: #1a6b4a;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        font-weight: bold;
        margin-bottom: 4px;
    }

    .patient-name {
        font-size: 14px;
        font-weight: bold;
        color: #1a2e1f;
    }

    /* ── Diagnostic ─────────────────────────────────────── */
    .diagnostic-box {
        border: 1px solid #e8d5b0;
        background: #fffbf0;
        padding: 10px 14px;
        margin-bottom: 22px;
        border-radius: 3px;
    }

    .diagnostic-box strong {
        color: #8a6000;
        font-size: 9px;
        letter-spacing: 1px;
        text-transform: uppercase;
        display: block;
        margin-bottom: 3px;
    }

    /* ── Section titre ──────────────────────────────────── */
    .section-title {
        font-size: 11px;
        font-weight: bold;
        color: #1a6b4a;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
        padding-bottom: 5px;
        border-bottom: 1px solid #a8d5be;
    }

    /* ── Tableau médicaments ────────────────────────────── */
    .med-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 22px;
        font-size: 10.5px;
    }

    .med-table thead tr {
        background: #1a6b4a;
        color: #ffffff;
    }

    .med-table thead th {
        padding: 9px 12px;
        text-align: left;
        font-size: 9px;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-weight: bold;
    }

    .med-table tbody tr:nth-child(even) {
        background: #f0faf5;
    }

    .med-table tbody tr:nth-child(odd) {
        background: #ffffff;
    }

    .med-table tbody td {
        padding: 9px 12px;
        border-bottom: 1px solid #d4edda;
        color: #1a1a2e;
    }

    .med-table tbody tr:last-child td {
        border-bottom: 2px solid #1a6b4a;
    }

    .med-nom {
        font-weight: bold;
        color: #1a2e1f;
    }

    .med-badge {
        display: inline-block;
        background: #e8f5ee;
        color: #1a6b4a;
        padding: 2px 7px;
        border-radius: 10px;
        font-size: 9px;
        font-weight: bold;
    }

    /* ── Notes / Conseils ───────────────────────────────── */
    .notes-box {
        border: 1px solid #ccc;
        background: #fafafa;
        padding: 12px 14px;
        margin-bottom: 30px;
        border-radius: 3px;
        font-size: 10.5px;
        line-height: 1.6;
        color: #444;
    }

    /* ── Pied de page ───────────────────────────────────── */
 .footer {
    margin-top: 40px;
    display: table;
    width: 100%;
    border-top: 1px solid #d4edda;
    padding-top: 14px;
}

    

    .footer-left {
        display: table-cell;
        width: 60%;
        vertical-align: bottom;
        font-size: 9px;
        color: #999;
    }

    .footer-right {
        display: table-cell;
        width: 40%;
        text-align: right;
        vertical-align: top;
    }

    .signature-label {
        font-size: 9px;
        color: #888;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-align: center;
        margin-bottom: 40px;
    }

    .signature-line {
        border-bottom: 1px solid #333;
        width: 160px;
        margin: 0 0 0 auto;
    }

    .signature-text {
        font-size: 9px;
        color: #666;
        text-align: center;
        margin-top: 5px;
        font-style: italic;
    }

    /* ── Filigrane "CONFIDENTIEL" ───────────────────────── */
   /* .watermark {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 72px;
        font-weight: bold;
        color: rgba(26, 107, 74, 0.04);
        letter-spacing: 8px;
        text-transform: uppercase;
        white-space: nowrap;
        pointer-events: none;
        z-index: -1;
    }*/
</style>
</head>
<body>

<!-- Filigrane -->
<!--<div class="watermark">CONFIDENTIEL</div> -->

<!-- Bande verte latérale -->
<!--<div class="sidebar-accent"></div> -->

<div class="page">

    <!-- ─── En-tête ──────────────────────────────────────── -->
    <div class="header">
        <div class="header-left">
            <div class="cabinet-name">🏥 Cabinet Médical</div>
            <div class="cabinet-subtitle">Médecine Générale · Tanger, Maroc</div>
            <div style="margin-top:6px; font-size:9px; color:#888;">
                Tél : +212 5XX-XXXXXX &nbsp;|&nbsp; Email : cabinet@exemple.ma
            </div>
        </div>
        <div class="header-right">
            <div class="doc-label">Ordonnance</div>
            <div class="doc-number">#{{ str_pad($ordonnance->id, 4, '0', STR_PAD_LEFT) }}</div>
            <div class="doc-date">{{ \Carbon\Carbon::parse($ordonnance->date)->format('d/m/Y') }}</div>
        </div>
    </div>

    <!-- ─── Bandeau titre ─────────────────────────────────── -->
    <div class="title-band">ORDONNANCE MÉDICALE</div>

    @php
        $meds = $ordonnance->medicaments;
        if (is_string($meds)) { $meds = json_decode($meds, true); }
        $meds = $meds ?? [];
        $patientNom    = optional($ordonnance->patient)->nom    ?? 'Inconnu';
        $patientPrenom = optional($ordonnance->patient)->prenom ?? '';
    @endphp

    <!-- ─── Patient ──────────────────────────────────────── -->
    <div class="patient-card">
        <div class="patient-card-label">Patient</div>
        <div class="patient-name">{{ $patientNom }} {{ $patientPrenom }}</div>
    </div>

    <!-- ─── Diagnostic (si présent) ──────────────────────── -->
    @if($ordonnance->diagnostic)
    <div class="diagnostic-box">
        <strong>Diagnostic</strong>
        {{ $ordonnance->diagnostic }}
    </div>
    @endif

    <!-- ─── Médicaments ───────────────────────────────────── -->
    <div class="section-title">Prescription médicamenteuse</div>

    @if(!empty($meds))
    <table class="med-table">
        <thead>
            <tr>
                <th style="width:30%">Médicament</th>
                <th style="width:22%">Dosage</th>
                <th style="width:26%">Fréquence</th>
                <th style="width:22%">Durée</th>
            </tr>
        </thead>
        <tbody>
            @foreach($meds as $i => $med)
            <tr>
                <td>
                    <span style="color:#1a6b4a; font-weight:bold; margin-right:5px;">{{ $i + 1 }}.</span>
                    <span class="med-nom">{{ $med['nom'] ?? '' }}</span>
                </td>
                <td><span class="med-badge">{{ $med['dose'] ?? '' }}</span></td>
                <td>{{ $med['frequence'] ?? '' }}</td>
                <td>{{ $med['duree'] ?? '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="color:#999; font-style:italic; margin-bottom:20px;">Aucun médicament enregistré.</p>
    @endif

    <!-- ─── Notes / Conseils ──────────────────────────────── -->
    @if($ordonnance->notes)
    <div class="section-title">Conseils & Notes</div>
    <div class="notes-box">{{ $ordonnance->notes }}</div>
    @endif

    <!-- ─── Pied de page ──────────────────────────────────── -->
    <div class="footer">
        <div class="footer-left">
            <div>Document généré le {{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }}</div>
            <div style="margin-top:3px;">Ce document est confidentiel et réservé au patient désigné.</div>
        </div>
        <div class="footer-right">
            <div class="signature-label">Signature &amp; Cachet du Médecin</div>
            <div class="signature-line"></div>
            <div class="signature-text">Dr. ____________________</div>
        </div>
    </div>

</div>
</body>
</html>