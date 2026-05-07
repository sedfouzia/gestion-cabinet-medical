<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'sexe',
        'telephone',
        'email',
        'adresse',
        'antecedents',
        'groupe_sanguin',
        'mutuelle',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    // ── Relations ──────────────────────────

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    public function ordonnances()
    {
        return $this->hasMany(Ordonnance::class);
    }

    public function rendezvous()
    {
        return $this->hasMany(RendezVous::class);
    }

    // ── Accessors ──────────────────────────

    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    public function getAgeAttribute(): int
    {
        return $this->date_naissance->age;
    }

    // ── Scopes ─────────────────────────────

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('nom',       'like', "%{$term}%")
              ->orWhere('prenom',  'like', "%{$term}%")
              ->orWhere('telephone','like', "%{$term}%")
              ->orWhere('email',   'like', "%{$term}%");
        });
    }
}
