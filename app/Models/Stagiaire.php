<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stagiaire extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom', 'prenom', 'cin', 'date_naissance', 'telephone',
        'email', 'adresse', 'photo', 'niveau_etude', 'etablissement', 'specialite',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function stages()
    {
        return $this->hasMany(Stage::class);
    }

    public function scopeRecherche($query, $terme)
    {
        return $query->where(function ($q) use ($terme) {
            $q->where('nom', 'like', "%$terme%")
              ->orWhere('prenom', 'like', "%$terme%")
              ->orWhere('cin', 'like', "%$terme%")
              ->orWhere('specialite', 'like', "%$terme%")
              ->orWhere('etablissement', 'like', "%$terme%");
        });
    }
}