<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Facture {{ $facture->numero }}</title>
<style>
    /* ── Reset & Base ─────────────────────────────────────────── */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
        color: #1C2340;
        background: #ffffff;
    }

    /* ── Bande décorative top ──────────────────────────────────── */
    .top-accent {
        height: 8px;
        background: #0B3D6B;
        width: 100%;
    }
    .top-accent-line {
        height: 2px;
        background: #C9A84C;
        width: 100%;
    }

    .page { padding: 32px 48px 36px 48px; }

    /* ── En-tête ───────────────────────────────────────────────── */
    .header {
        display: table;
        width: 100%;
        margin-bottom: 28px;
        padding-bottom: 22px;
        border-bottom: 2px solid #E8EDF5;
    }
    .header-left  { display: table-cell; vertical-align: middle; width: 60%; }
    .header-right { display: table-cell; vertical-align: top; text-align: right; width: 40%; }

    /* Logo bloc */
    .logo-wrap {
        display: table;
        margin-bottom: 10px;
    }
    .logo-svg  { display: table-cell; vertical-align: middle; padding-right: 14px; }
    .logo-text { display: table-cell; vertical-align: middle; }

    .cabinet-name {
        font-size: 18px;
        font-weight: bold;
        color: #0B3D6B;
        letter-spacing: 1px;
        text-transform: uppercase;
        line-height: 1.2;
    }
    .cabinet-name span { color: #C9A84C; }

    .cabinet-subtitle {
        font-size: 9px;
        color: #7A8BA8;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        margin-top: 3px;
    }

    .cabinet-info {
        margin-top: 10px;
        font-size: 9px;
        color: #8899AA;
        line-height: 1.8;
        border-left: 2px solid #C9A84C;
        padding-left: 10px;
    }

    /* Bloc numéro facture */
    .facture-ref-box {
        background: #0B3D6B;
        color: #fff;
        padding: 14px 18px;
        border-radius: 4px;
        margin-bottom: 10px;
        display: inline-block;
        min-width: 180px;
    }
    .facture-ref-label {
        font-size: 7.5px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #C9A84C;
        margin-bottom: 5px;
    }
    .facture-ref-numero {
        font-size: 18px;
        font-weight: bold;
        color: #fff;
        letter-spacing: 1px;
    }
    .facture-ref-date {
        font-size: 9px;
        color: #A8BFDA;
        margin-top: 5px;
    }

    /* Badge statut */
    .statut-badge {
        display: inline-block;
        padding: 5px 16px;
        border-radius: 3px;
        font-size: 8.5px;
        font-weight: bold;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-top: 6px;
    }
    .statut-payee    { background: #D4EDDA; color: #155724; border-left: 3px solid #28A745; }
    .statut-impayee  { background: #F8D7DA; color: #721C24; border-left: 3px solid #DC3545; }
    .statut-partielle{ background: #FFF3CD; color: #7D5A00; border-left: 3px solid #C9A84C; }

    /* ── Grille Patient / Détails ───────────────────────────────── */
    .info-section { margin-bottom: 26px; }

    .info-grid { display: table; width: 100%; }
    .info-cell  {
        display: table-cell;
        vertical-align: top;
        width: 50%;
    }
    .info-cell + .info-cell { padding-left: 16px; }

    .info-box {
        border: 1px solid #D8E3F0;
        border-radius: 4px;
        overflow: hidden;
    }
    .info-box-header {
        background: #F0F5FB;
        border-bottom: 1px solid #D8E3F0;
        padding: 7px 14px;
        font-size: 7.5px;
        font-weight: bold;
        color: #0B3D6B;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .info-box-header.gold { background: #FBF6E9; border-bottom-color: #E8D9AA; color: #7D5A00; }

    .info-box-body { padding: 12px 14px; }
    .info-box-body p {
        font-size: 10px;
        color: #3D4F66;
        margin-bottom: 4px;
        line-height: 1.6;
    }
    .info-box-body p strong { color: #1C2340; font-size: 11px; }

    /* ── Tableau prestations ───────────────────────────────────── */
    .section-label {
        font-size: 7.5px;
        font-weight: bold;
        color: #0B3D6B;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        margin-bottom: 8px;
        padding-bottom: 6px;
        border-bottom: 1px solid #D8E3F0;
    }

    .prestations-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 6px;
        font-size: 10.5px;
    }
    .prestations-table thead tr { background: #0B3D6B; }
    .prestations-table thead th {
        padding: 10px 16px;
        text-align: left;
        font-size: 8px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #fff;
        font-weight: bold;
    }
    .prestations-table thead th.right { text-align: right; }

    .prestations-table tbody tr { background: #fff; }
    .prestations-table tbody tr.alt { background: #F5F9FF; }
    .prestations-table tbody td {
        padding: 11px 16px;
        border-bottom: 1px solid #E8EDF5;
        color: #3D4F66;
        vertical-align: middle;
    }
    .prestations-table tbody td.amount {
        text-align: right;
        font-weight: bold;
        color: #0B3D6B;
        font-size: 11px;
    }
    .prestation-desc { font-size: 11px; color: #1C2340; font-weight: bold; margin-bottom: 2px; }
    .prestation-sub  { font-size: 9px; color: #8899AA; }

    /* ── Totaux ───────────────────────────────────────────────── */
    .totaux-section { margin-top: 8px; margin-bottom: 26px; }

    .totaux-table {
        width: 260px;
        margin-left: auto;
        border-collapse: collapse;
        font-size: 10px;
        border: 1px solid #D8E3F0;
        border-radius: 4px;
        overflow: hidden;
    }
    .totaux-table tr td { padding: 7px 14px; border-bottom: 1px solid #E8EDF5; }
    .totaux-table tr:last-child td { border-bottom: none; }
    .totaux-table tr td:first-child { color: #6B7A99; }
    .totaux-table tr td:last-child  { text-align: right; font-weight: bold; color: #1C2340; }

    .totaux-table .row-paye td { background: #F0FBF4; }
    .totaux-table .row-paye td:first-child { color: #155724; }
    .totaux-table .row-paye td:last-child  { color: #155724; }

    .totaux-table .row-total { background: #0B3D6B; }
    .totaux-table .row-total td {
        color: #fff !important;
        font-size: 12px;
        font-weight: bold;
        padding: 10px 14px;
        border-bottom: none;
    }
    .totaux-table .row-total td:first-child { color: #C9A84C !important; letter-spacing: 1px; text-transform: uppercase; font-size: 8px; }

    .totaux-table .row-reste { background: #FFF8E6; }
    .totaux-table .row-reste td:first-child { color: #7D5A00; }
    .totaux-table .row-reste td:last-child  { color: #7D5A00; }

    /* ── Mode de paiement ──────────────────────────────────────── */
    .paiement-section {
        margin-bottom: 20px;
        font-size: 9.5px;
        color: #6B7A99;
    }
    .paiement-badge {
        display: inline-block;
        background: #EDF2FB;
        color: #0B3D6B;
        padding: 3px 12px;
        border-radius: 2px;
        font-size: 9px;
        font-weight: bold;
        text-transform: capitalize;
        letter-spacing: 0.5px;
        border: 1px solid #C4D4E8;
        margin-left: 6px;
    }

    /* ── Notes ─────────────────────────────────────────────────── */
    .notes-box {
        border: 1px solid #D8E3F0;
        border-left: 3px solid #C9A84C;
        background: #FFFCF2;
        padding: 11px 14px;
        margin-bottom: 24px;
        font-size: 9.5px;
        line-height: 1.7;
        color: #5A6677;
    }

    /* ── Mention rôle admin ─────────────────────────────────────── */
    .admin-notice {
        background: #EDF2FB;
        border: 1px solid #C4D4E8;
        border-left: 3px solid #0B3D6B;
        padding: 8px 14px;
        font-size: 9px;
        color: #0B3D6B;
        margin-bottom: 22px;
        letter-spacing: 0.3px;
    }

    /* ── Pied de page ───────────────────────────────────────────── */
    .footer {
        display: table;
        width: 100%;
        border-top: 2px solid #E8EDF5;
        padding-top: 16px;
        margin-top: 28px;
    }
    .footer-left {
        display: table-cell;
        width: 55%;
        vertical-align: bottom;
        font-size: 8.5px;
        color: #AAB4C4;
        line-height: 1.8;
    }
    .footer-right {
        display: table-cell;
        width: 45%;
        text-align: right;
        vertical-align: top;
    }
    .signature-label {
        font-size: 8px;
        color: #AAB4C4;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 40px;
    }
    .signature-line {
        border-bottom: 1px solid #8899AA;
        width: 170px;
        margin-left: auto;
    }
    .signature-sub {
        font-size: 7.5px;
        color: #C4CFD8;
        margin-top: 4px;
        text-align: right;
    }

    /* ── Filigrane ─────────────────────────────────────────────── */
    .watermark {
        position: fixed;
        top: 48%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-40deg);
        font-size: 90px;
        font-weight: bold;
        color: rgba(11, 61, 107, 0.035);
        letter-spacing: 8px;
        text-transform: uppercase;
        white-space: nowrap;
        pointer-events: none;
        z-index: 0;
    }

    /* ── Séparateur décoratif ───────────────────────────────────── */
    .gold-rule {
        height: 1px;
        background: #C9A84C;
        opacity: 0.35;
        margin: 18px 0;
    }
</style>
</head>
<body>

<div class="watermark">CABINET MÉDICAL</div>

<!-- Bandes décoratives -->
<div class="top-accent"></div>
<div class="top-accent-line"></div>

<div class="page">

    <!-- ─── En-tête ─────────────────────────────────────────── -->
    <div class="header">
        <div class="header-left">
            <div class="logo-wrap">
                <!-- Logo SVG médical -->
                <div class="logo-svg">
                    <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="26" cy="26" r="25" stroke="#0B3D6B" stroke-width="1.5" fill="#F0F5FB"/>
                        <!-- Croix médicale -->
                        <rect x="21" y="13" width="10" height="26" rx="2" fill="#0B3D6B"/>
                        <rect x="13" y="21" width="26" height="10" rx="2" fill="#0B3D6B"/>
                        <!-- Point or central -->
                        <circle cx="26" cy="26" r="4" fill="#C9A84C"/>
                        <!-- Arc décoratif -->
                        <path d="M 12 40 Q 26 48 40 40" stroke="#C9A84C" stroke-width="1" fill="none" opacity="0.6"/>
                    </svg>
                </div>
                <div class="logo-text">
                    <div class="cabinet-name">Cabinet <span>Médical</span></div>
                    <div class="cabinet-subtitle">Médecine Générale · Tanger</div>
                </div>
            </div>
            <div class="cabinet-info">
                Avenue Exemple, Résidence Al Bahr · Tanger 90000, Maroc<br>
                Tél : +212 5XX-XXXXXX &nbsp;·&nbsp; Email : contact@cabinet-medical.ma<br>
                IF : 00000000 &nbsp;·&nbsp; ICE : 000000000000000 &nbsp;·&nbsp; RC : 000000
            </div>
        </div>

        <div class="header-right">
            @php
                $statutClass = match($facture->statut) {
                    'payee'     => 'statut-payee',
                    'impayee'   => 'statut-impayee',
                    'partielle' => 'statut-partielle',
                    default     => 'statut-impayee',
                };
                $statutLabel = match($facture->statut) {
                    'payee'     => '✔  Payée',
                    'impayee'   => '✘  Impayée',
                    'partielle' => '◑  Partielle',
                    default     => $facture->statut,
                };
            @endphp

            <div class="facture-ref-box">
                <div class="facture-ref-label">Facture N°</div>
                <div class="facture-ref-numero">{{ $facture->numero }}</div>
                <div class="facture-ref-date">
                    Émise le {{ \Carbon\Carbon::parse($facture->date_facture)->locale('fr')->isoFormat('D MMMM YYYY') }}
                </div>
            </div>
            <br>
            <span class="statut-badge {{ $statutClass }}">{{ $statutLabel }}</span>
        </div>
    </div>

    <!-- ─── Info Patient + Détails ──────────────────────────── -->
    <div class="info-section">
        <div class="info-grid">
            <div class="info-cell">
                <div class="info-box">
                    <div class="info-box-header">Facturé à</div>
                    <div class="info-box-body">
                        <p><strong>{{ optional($facture->patient)->nom ?? '—' }} {{ optional($facture->patient)->prenom ?? '' }}</strong></p>
                        @if(optional($facture->patient)->telephone)
                            <p>📞 {{ $facture->patient->telephone }}</p>
                        @endif
                        @if(optional($facture->patient)->email)
                            <p>✉ {{ $facture->patient->email }}</p>
                        @endif
                        @if(optional($facture->patient)->adresse)
                            <p>📍 {{ $facture->patient->adresse }}</p>
                        @endif
                        @if(optional($facture->patient)->date_naissance)
                            <p>Né(e) le : {{ \Carbon\Carbon::parse($facture->patient->date_naissance)->format('d/m/Y') }}</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="info-cell">
                <div class="info-box">
                    <div class="info-box-header gold">Informations de facturation</div>
                    <div class="info-box-body">
                        <p><strong>Numéro :</strong> {{ $facture->numero }}</p>
                        <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</p>
                        <p><strong>Statut :</strong> {{ ucfirst($facture->statut) }}</p>
                        @if($facture->mode_paiement)
                            <p><strong>Mode de paiement :</strong> {{ ucfirst($facture->mode_paiement) }}</p>
                        @endif
                        <p><strong>Généré le :</strong> {{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="gold-rule"></div>

    <!-- ─── Prestations ──────────────────────────────────────── -->
    <div class="section-label">Détail des prestations</div>
    <table class="prestations-table">
        <thead>
            <tr>
                <th style="width:65%">Description</th>
                <th style="width:20%; text-align:center;">Date</th>
                <th class="right" style="width:15%">Montant</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="prestation-desc">Consultation médicale</div>
                    <div class="prestation-sub">
                        Médecine générale · Cabinet Médical Tanger
                    </div>
                </td>
                <td style="text-align:center; color:#6B7A99; font-size:9.5px;">
                    {{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}
                </td>
                <td class="amount">{{ number_format($facture->montant, 2, ',', ' ') }} MAD</td>
            </tr>
        </tbody>
    </table>

    <!-- ─── Totaux ────────────────────────────────────────────── -->
    <div class="totaux-section">
        <table class="totaux-table">
            <tr>
                <td>Montant HT</td>
                <td>{{ number_format($facture->montant, 2, ',', ' ') }} MAD</td>
            </tr>
            <tr>
                <td>TVA (0%)</td>
                <td>0,00 MAD</td>
            </tr>
            @if($facture->montant_paye && $facture->montant_paye > 0)
            <tr class="row-paye">
                <td>Montant payé</td>
                <td>− {{ number_format($facture->montant_paye, 2, ',', ' ') }} MAD</td>
            </tr>
            @endif
            <tr class="row-total">
                <td>Total TTC</td>
                <td>{{ number_format($facture->montant, 2, ',', ' ') }} MAD</td>
            </tr>
            @if($facture->statut === 'partielle' && $facture->montant_paye)
            <tr class="row-reste">
                <td>Reste à payer</td>
                <td>{{ number_format($facture->montant - $facture->montant_paye, 2, ',', ' ') }} MAD</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- ─── Mode de paiement ─────────────────────────────────── -->
    @if($facture->mode_paiement)
    <div class="paiement-section">
        Mode de règlement :
        <span class="paiement-badge">
            @php
                $modeLabel = match($facture->mode_paiement) {
                    'especes'  => '💵 Espèces',
                    'cheque'   => '📄 Chèque',
                    'virement' => '🏦 Virement',
                    'carte'    => '💳 Carte bancaire',
                    default    => ucfirst($facture->mode_paiement),
                };
            @endphp
            {{ $modeLabel }}
        </span>
    </div>
    @endif

    <!-- ─── Notes ────────────────────────────────────────────── -->
    @if($facture->notes)
    <div class="section-label">Notes &amp; Observations</div>
    <div class="notes-box">{{ $facture->notes }}</div>
    @endif

    <!-- ─── Mention admin (document confidentiel) ─────────────── -->
    @if(isset($role) && $role === 'admin')
    <div class="admin-notice">
        🔒 &nbsp;Document réservé à un usage interne — Impression administrative uniquement.
        Ce document ne constitue pas un justificatif transmis au patient.
    </div>
    @endif

    <div class="gold-rule"></div>
    <p style="text-align:center; margin-top:20px;">
    <a href="{{ route('medecin.factures.index') }}">
        Retour à la liste des factures
    </a>
</p>

    <!-- ─── Pied de page ─────────────────────────────────────── -->
    <div class="footer">
        <div class="footer-left">
            Cabinet Médical · Tanger, Maroc<br>
            Document généré automatiquement le {{ \Carbon\Carbon::now()->locale('fr')->isoFormat('D MMMM YYYY [à] HH:mm') }}<br>
            Ce document tient lieu de facture officielle. Merci de votre confiance.
        </div>
        <div class="footer-right">
            <div class="signature-label">Signature &amp; Cachet du Médecin</div>
            <div class="signature-line"></div>
            <div class="signature-sub">Dr. ________________________</div>
        </div>
    </div>

</div>
</body>
</html>
