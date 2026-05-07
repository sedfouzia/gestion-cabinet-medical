<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\Patient;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    // ─── Liste des rendez-vous ────────────────────────────────────────────
    public function index()
    {
        $rendezvous = RendezVous::with('patient')->orderBy('date', 'desc')->get();
        return view('admin.rendezvous.index', compact('rendezvous'));
    }

    // ─── Formulaire création ──────────────────────────────────────────────
    public function create()
    {
        $patients = Patient::orderBy('nom')->get();
        return view('admin.rendezvous.create', compact('patients'));
    }

    // ─── Enregistrer un rendez-vous ───────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'date'       => 'required|date',
            'heure'      => 'required',
            'motif'      => 'nullable|string|max:500',
            'statut'     => 'nullable|string|in:planifie,confirme,annule,termine',
        ]);

        RendezVous::create($request->all());

        return redirect()->route('admin.rendezvous.index')
            ->with('success', 'Rendez-vous ajouté avec succès.');
    }

    // ─── Afficher un rendez-vous ──────────────────────────────────────────
    public function show(RendezVous $rendezvous)
    {
        return view('admin.rendezvous.show', compact('rendezvous'));
    }

    // ─── Formulaire modification ──────────────────────────────────────────
    public function edit(RendezVous $rendezvous)
    {
        $patients = Patient::orderBy('nom')->get();
        return view('admin.rendezvous.edit', compact('rendezvous', 'patients'));
    }

    // ─── Mettre à jour ────────────────────────────────────────────────────
    public function update(Request $request, RendezVous $rendezvous)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'date'       => 'required|date',
            'heure'      => 'required',
            'motif'      => 'nullable|string|max:500',
            'statut'     => 'nullable|string|in:planifie,confirme,annule,termine',
        ]);

        $rendezvous->update($request->all());

        return redirect()->route('admin.rendezvous.index')
            ->with('success', 'Rendez-vous mis à jour.');
    }

    // ─── Supprimer ────────────────────────────────────────────────────────
    public function destroy(RendezVous $rendezvous)
    {
        $rendezvous->delete();

        return redirect()->route('admin.rendezvous.index')
            ->with('success', 'Rendez-vous supprimé.');
    }
}
