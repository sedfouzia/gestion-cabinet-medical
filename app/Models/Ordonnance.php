<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ordonnance extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'date',
        'medicaments', // JSON
        'notes',
        'diagnostic',
    ];

    protected $casts = [
        'date'        => 'date',
        'medicaments' => 'array',
    ];

    // ── Relations ──────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // ── Scopes ─────────────────────────────

    public function scopeDuMois($query)
    {
        return $query->whereMonth('date', now()->month)
                     ->whereYear('date',  now()->year);
    }
}
