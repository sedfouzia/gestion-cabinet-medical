<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    use HasFactory;

    protected $table = 'rendezvous';

    protected $fillable = [
        'patient_id',
        'date',
        'heure',
        'motif',
        'statut',  // 'attente', 'confirme', 'annule', 'termine'
        'notes',
        'duree',   // minutes
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // ── Relations ──────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // ── Scopes ─────────────────────────────

    public function scopeAujourdhui($query)
    {
        return $query->whereDate('date', today());
    }

    public function scopeSemaine($query)
    {
        return $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeAVenir($query)
    {
        return $query->whereDate('date', '>=', today());
    }
}
