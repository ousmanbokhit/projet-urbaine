<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'stage_id', 'type_document', 'nom_fichier', 'chemin', 'date_upload'
    ];

    protected $casts = [
        'date_upload' => 'datetime',
    ];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }
}