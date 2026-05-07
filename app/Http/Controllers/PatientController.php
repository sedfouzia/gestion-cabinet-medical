<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // ─── Dashboard patient (redirige vers liste) ──────────────────────────
    public function dashboard()
    {
        return redirect()->route('admin.patients.index');
    }

    // ─── Liste des patients ───────────────────────────────────────────────
    public function index()
    {
        $patients = Patient::orderBy('created_at', 'desc')->get();
        return view('admin.patients.index', compact('patients'));
    }

    // ─── Formulaire création ──────────────────────────────────────────────
    public function create()
    {
        return view('admin.patients.create');
    }

    // ─── Enregistrer un patient ───────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'nom'            => 'required|string|max:255',
            'prenom'         => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'sexe'           => 'required|in:Homme,Femme',
            'telephone'      => 'nullable|string|max:20',
            'adresse'        => 'nullable|string',
            'email'          => 'nullable|email|max:255',
            'antecedents'    => 'nullable|string',
        ]);

        Patient::create($request->all());

        return redirect()->route('admin.patients.index')
            ->with('success', 'Patient ajouté avec succès.');
    }

    // ─── Afficher un patient ──────────────────────────────────────────────
    public function show(Patient $patient)
    {
        return view('admin.patients.show', compact('patient'));
    }

    // ─── Formulaire modification ──────────────────────────────────────────
    public function edit(Patient $patient)
    {
        return view('admin.patients.edit', compact('patient'));
    }

    // ─── Mettre à jour un patient ─────────────────────────────────────────
    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'nom'            => 'required|string|max:255',
            'prenom'         => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'sexe'           => 'required|in:Homme,Femme',
            'telephone'      => 'nullable|string|max:20',
            'adresse'        => 'nullable|string',
            'email'          => 'nullable|email|max:255',
            'antecedents'    => 'nullable|string',
        ]);

        $patient->update($request->all());

        return redirect()->route('admin.patients.index')
            ->with('success', 'Patient mis à jour avec succès.');
    }

    // ─── Supprimer un patient ─────────────────────────────────────────────
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('admin.patients.index')
            ->with('success', 'Patient supprimé avec succès.');
    }
}