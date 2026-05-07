<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'numero',
        'date_facture',
        'montant',
        'montant_paye',
        'statut',   // 'payee', 'impayee', 'partielle'
        'notes',
        'mode_paiement', // 'especes', 'cheque', 'virement', 'carte'
    ];

    protected $casts = [
        'date_facture'  => 'date',
        'montant'       => 'decimal:2',
        'montant_paye'  => 'decimal:2',
    ];

    // ── Boot ───────────────────────────────

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($facture) {
            $facture->numero = static::genererNumero();
        });
    }

    // ── Relations ──────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // ── Accessors ──────────────────────────

    public function getMontantRestantAttribute(): float
    {
        return max(0, $this->montant - ($this->montant_paye ?? 0));
    }

    public function getStatutBadgeClassAttribute(): string
    {
        return match ($this->statut) {
            'payee'     => 'badge-payee',
            'impayee'   => 'badge-impayee',
            'partielle' => 'badge-partielle',
            default     => 'badge-attente',
        };
    }

    // ── Scopes ─────────────────────────────

    public function scopePayees($query)
    {
        return $query->where('statut', 'payee');
    }

    public function scopeImpayees($query)
    {
        return $query->where('statut', 'impayee');
    }

    public function scopeDuMois($query)
    {
        return $query->whereMonth('date_facture', now()->month)
                     ->whereYear('date_facture',  now()->year);
    }

    // ── Helpers ────────────────────────────

    public static function genererNumero(): string
    {
        $last = static::query()->latest()->first();
        $seq  = $last ? (intval(substr($last->numero, -4)) + 1) : 1;
        return 'FAC-' . now()->format('Ym') . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}

