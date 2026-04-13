<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Stage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'stagiaire_id', 'departement_id', 'encadrant_id', 'theme',
        'date_debut', 'date_fin', 'duree_jours', 'type_stage', 'statut',
        'convention_signee', 'rapport_remis', 'note_finale', 'appreciation',
    ];

    protected $casts = [
        'date_debut'        => 'date',
        'date_fin'          => 'date',
        'convention_signee' => 'boolean',
        'rapport_remis'     => 'boolean',
    ];

    public function setDateFinAttribute($value)
    {
        $this->attributes['date_fin'] = $value;
        if (!empty($this->attributes['date_debut']) && !empty($value)) {
            $debut = Carbon::parse($this->attributes['date_debut']);
            $fin   = Carbon::parse($value);
            $this->attributes['duree_jours'] = $debut->diffInDays($fin);
        }
    }

    public function scopeEnCours($query)
    {
        return $query->where('statut', 'En_cours');
    }

    public function scopeTermines($query)
    {
        return $query->where('statut', 'Terminé');
    }

    public function stagiaire()
    {
        return $this->belongsTo(Stagiaire::class);
    }

    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function encadrant()
    {
        return $this->belongsTo(Encadrant::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            'En_attente' => 'secondary',
            'En_cours'   => 'primary',
            'Terminé'    => 'success',
            'Annulé'     => 'danger',
            default      => 'secondary',
        };
    }
}