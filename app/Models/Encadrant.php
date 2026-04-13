<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Encadrant extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'poste', 'email', 'telephone', 'departement_id'
    ];

    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function stages()
    {
        return $this->hasMany(Stage::class);
    }
}