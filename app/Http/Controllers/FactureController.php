<?php
namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{   private function viewPrefix(): string
     {
        $role = Auth::user()->role ?? 'admin';

        return match ($role) {
            'medecin' => 'medecin.factures',
            'patient' => 'medecin.factures',
            default   => 'admin.factures',
        };
    }

    private function routePrefix(): string
    {
        $role = Auth::user()->role ?? 'admin';

        return match ($role) {
            'medecin' => 'medecin.factures',
            'patient' => 'medecin.factures',
            default   => 'medecin.factures',
        };
    }

    // ── LISTE ─────────────────────────────

    public function index(Request $request)
    {
        $search = $request->input('search');
        $statut = $request->input('statut');
        $mois   = $request->input('mois');

        $factures = Facture::with('patient')
            ->when($search, function ($q) use ($search) {
                $q->whereHas('patient', function ($p) use ($search) {
                    $p->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%");
                });
            })
            ->when($statut, fn($q) => $q->where('statut', $statut))
            ->when($mois, function ($q) use ($mois) {
                $q->whereMonth('date_facture', substr($mois, 5, 2))
                  ->whereYear('date_facture', substr($mois, 0, 4));
            })
            ->latest('date_facture')
            ->paginate(15)
            ->appends($request->query());

        $totaux = [
            'total'    => Facture::sum('montant'),
            'payees'   => Facture::where('statut', 'payee')->sum('montant'),
            'impayees' => Facture::where('statut', 'impayee')->sum('montant'),
            'ce_mois'  => Facture::whereMonth('date_facture', now()->month)
                                 ->whereYear('date_facture', now()->year)
                                 ->sum('montant'),
        ];

        return view('medecin.factures.index', compact(
            'factures', 'search', 'statut', 'mois', 'totaux'
        ));
    }

    // ── CREATE ────────────────────────────

    public function create(Request $request)
    {
        $patients   = Patient::orderBy('nom')->get();
        $patient_id = $request->input('patient_id');

        return view($this->viewPrefix() . '.create', compact('patients', 'patient_id'));
     
{
    return 'medecin.factures';
}
    }

    // ── STORE ─────────────────────────────

    public function store(Request $request)
{
    $data = $request->validate([
        'patient_id'    => 'required|exists:patients,id',
        'date_facture'  => 'required|date',
        'montant'       => 'required|numeric|min:0',
        'montant_paye'  => 'nullable|numeric|min:0',
        'mode_paiement' => 'nullable|in:especes,cheque,virement,carte',
        'notes'         => 'nullable|string',
    ]);

    // 🔥 statut automatique
    $montantPaye = $data['montant_paye'] ?? 0;

    if ($montantPaye >= $data['montant']) {
        $data['statut'] = 'payee';
    } elseif ($montantPaye > 0) {
        $data['statut'] = 'partielle';
    } else {
        $data['statut'] = 'impayee';
    }

    // 🔢 numéro
    $year = now()->year;

    $last = Facture::whereYear('created_at', $year)
        ->orderByDesc('id')
        ->first();

    $nextNumber = $last ? ((int) substr($last->numero, -4)) + 1 : 1;

    $data['numero'] = 'FAC-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

    $facture = Facture::create($data);

    // 🚀 PDF DIRECT
    return $this->pdf($facture);
     
}
    // ── SHOW ──────────────────────────────

    public function show(Facture $facture)
    {
        $facture->load('patient');

        return view($this->viewPrefix() . '.show', compact('facture'));
    }

    // ── EDIT ──────────────────────────────

    public function edit(Facture $facture)
    {
        $patients = Patient::orderBy('nom')->get();

        return view($this->viewPrefix() . '.edit', compact('facture', 'patients'));
    }

    // ── UPDATE ────────────────────────────

    public function update(Request $request, Facture $facture)
    {
        $data = $request->validate([
            'patient_id'    => 'required|exists:patients,id',
            'date_facture'  => 'required|date',
            'montant'       => 'required|numeric|min:0',
            'montant_paye'  => 'nullable|numeric|min:0',
            'statut'        => 'required|in:payee,impayee,partielle',
            'mode_paiement' => 'nullable|in:especes,cheque,virement,carte',
            'notes'         => 'nullable|string',
        ]);

        $facture->update($data);

        return redirect()->route('medecin.factures.index', $facture)
            ->with('success', 'Facture mise à jour.');
    }

    // ── DELETE ────────────────────────────

    public function destroy(Facture $facture)
    {
        $numero = $facture->numero;
        $facture->delete();

        return redirect()->route('medecin.factures.index')
            ->with('success', "Facture {$numero} supprimée.");
    }

    // ── PDF ───────────────────────────────
    // Admin  → stream inline (impression uniquement, pas de téléchargement)
    // Médecin → force download

    public function pdf(Facture $facture)
    {
        $facture->load('patient');

        $role = Auth::user()->role ?? 'admin';

        $pdf = Pdf::loadView('medecin.factures.pdf', [
            'facture' => $facture,
            'role'    => $role,
        ])->setPaper('a4', 'portrait');

        if ($role === 'admin') {
            // Inline : s'ouvre dans le navigateur → l'admin peut imprimer (Ctrl+P)
            // Content-Disposition: inline empêche le bouton "Télécharger" natif du viewer
            return response($pdf->output(), 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="facture-' . $facture->numero . '.pdf"',
                'X-Frame-Options'     => 'SAMEORIGIN',
                // Désactive la sauvegarde dans Chrome PDF viewer
                'Content-Security-Policy' => "default-src 'self'",
            ]);
        }

        // Médecin : téléchargement forcé
        return $pdf->download("facture-{$facture->numero}.pdf");
    }

    // ── MARQUER PAYÉE ─────────────────────

    public function marquerPayee(Facture $facture)
    {
        $facture->update([
            'statut'       => 'payee',
            'montant_paye' => $facture->montant,
        ]);

        return back()->with('success', "Facture {$facture->numero} marquée comme payée.");
    }
}
