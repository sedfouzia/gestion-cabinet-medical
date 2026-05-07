<?php

namespace App\Http\Controllers;

use App\Models\Ordonnance;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class OrdonnanceController extends Controller
{
    // ── HELPERS RÔLE ──────────────────────────────────────────────────────────

    private function viewPrefix(): string
    {
        $role = Auth::user()->role ?? 'admin';

        return match ($role) {
            'medecin' => 'medecin.ordonnances',
            'patient' => 'patient.ordonnances',
            default   => 'admin.ordonnances',
        };
    }

    private function routePrefix(): string
    {
        $role = Auth::user()->role ?? 'admin';

        return match ($role) {
            'medecin' => 'medecin.',
            'patient' => 'patient.',
            default   => 'admin.',
        };
    }

    // ── LISTE ─────────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $search = $request->input('search');

        $ordonnances = Ordonnance::with('patient')
            ->when($search, function ($q) use ($search) {
                $q->whereHas('patient', function ($p) use ($search) {
                    $p->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%");
                });
            })
            ->latest('date')
            ->paginate(15)
            ->appends($request->query());

        return view($this->viewPrefix() . '.index', compact('ordonnances', 'search'));
    }

    // ── CREATE ────────────────────────────────────────────────────────────────

    public function create(Request $request)
    {
        $patients   = Patient::orderBy('nom')->get();
        $patient_id = $request->input('patient_id');

        return view($this->viewPrefix() . '.create', compact('patients', 'patient_id'));
    }

    // ── STORE ─────────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id'              => 'required|exists:patients,id',
            'date'                    => 'required|date',
            'diagnostic'              => 'nullable|string|max:500',
            'notes'                   => 'nullable|string',          // "conseils" dans le form → renommé notes
            'medicaments'             => 'required|array|min:1',
            'medicaments.*.nom'       => 'required|string|max:150',
            'medicaments.*.dose'      => 'required|string|max:100',
            'medicaments.*.frequence' => 'required|string|max:100',
            'medicaments.*.duree'     => 'required|string|max:100',
        ]);

       // $data['medicaments'] = json_encode($data['medicaments']);

        $ordonnance = Ordonnance::create($data);

        return redirect()->route($this->routePrefix() . 'ordonnances.show', $ordonnance)
            ->with('success', 'Ordonnance créée avec succès.');
    }

    // ── SHOW ──────────────────────────────────────────────────────────────────

    public function show(Ordonnance $ordonnance)
    {
        $ordonnance->load('patient');

        return view($this->viewPrefix() . '.show', compact('ordonnance'));
    }

    // ── EDIT ──────────────────────────────────────────────────────────────────

    public function edit(Ordonnance $ordonnance)
    {
        $patients = Patient::orderBy('nom')->get();

        return view($this->viewPrefix() . '.edit', compact('ordonnance', 'patients'));
    }

    // ── UPDATE ────────────────────────────────────────────────────────────────

    public function update(Request $request, Ordonnance $ordonnance)
    {
        $data = $request->validate([
            'patient_id'              => 'required|exists:patients,id',
            'date'                    => 'required|date',
            'diagnostic'              => 'nullable|string|max:500',
            'notes'                   => 'nullable|string',
            'medicaments'             => 'required|array|min:1',
            'medicaments.*.nom'       => 'required|string|max:150',
            'medicaments.*.dose'      => 'required|string|max:100',
            'medicaments.*.frequence' => 'required|string|max:100',
            'medicaments.*.duree'     => 'required|string|max:100',
        ]);

        //$data['medicaments'] = json_encode($data['medicaments']);

        $ordonnance->update($data);

        return redirect()->route($this->routePrefix() . 'ordonnances.show', $ordonnance)
            ->with('success', 'Ordonnance mise à jour.');
    }

    // ── DELETE ────────────────────────────────────────────────────────────────

    public function destroy(Ordonnance $ordonnance)
    {
        $ordonnance->delete();

        return redirect()->route($this->routePrefix() . 'ordonnances.index')
            ->with('success', 'Ordonnance supprimée.');
    }

    // ── PDF ───────────────────────────────────────────────────────────────────

   public function pdf(Ordonnance $ordonnance)
{
    $ordonnance->load('patient');

    // Plus rien à décoder, le cast $casts = ['medicaments' => 'array'] s'en charge

    $pdf = Pdf::loadView('medecin.ordonnances.pdf', compact('ordonnance'))
        ->setPaper('a4', 'portrait');

    return $pdf->stream("ordonnance-{$ordonnance->id}.pdf");
}
}