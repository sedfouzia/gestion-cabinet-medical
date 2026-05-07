<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Ordonnance;
use App\Models\Facture;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index()
    {
        $stats = [
            'patients'          => Patient::count(),
            'ordonnances_mois'  => Ordonnance::duMois()->count(),
            'factures_impayees' => Facture::impayees()->count(),
        ];

        $dernieres_ordonnances = Ordonnance::with('patient')
            ->latest('date')
            ->take(5)
            ->get();

        return view('medecin.dashboard', compact('stats', 'dernieres_ordonnances'));
    }
}