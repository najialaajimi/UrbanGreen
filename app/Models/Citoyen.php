<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citoyen extends Model
{
    use HasFactory;

    protected $fillable = [
        'utilisateur_id', 'adresse', 'quartier'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class);
    }

    public function projetsProposes()
    {
        return $this->hasMany(Projet::class, 'citoyen_id');
    }

    public function participations()
    {
        return $this->hasMany(Participation::class);
    }

    public function evenements()
    {
        return $this->belongsToMany(Evenement::class, 'evenement_participants', 'citoyen_id', 'evenement_id')
                    ->withPivot('statut')
                    ->withTimestamps();
    }
}