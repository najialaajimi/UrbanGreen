<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Association extends Model
{
    use HasFactory;

    protected $fillable = [
        'utilisateur_id', 'numero_siret', 'domaine', 'date_creation', 'description'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class);
    }

    public function projets()
    {
        return $this->hasMany(Projet::class);
    }

    public function evenements()
    {
        return $this->hasMany(Evenement::class);
    }
}