<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description', 'chef_departement'];

    public function encadrants()
    {
        return $this->hasMany(Encadrant::class);
    }

    public function stages()
    {
        return $this->hasMany(Stage::class);
    }
}