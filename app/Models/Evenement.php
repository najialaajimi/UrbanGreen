<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    use HasFactory;

    protected $fillable = [
        'association_id', 'projet_id', 'nom', 'description', 'date_debut',
        'date_fin', 'type', 'participants_max', 'lieu'
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
    ];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }

    public function projet()
    {
        return $this->belongsTo(Projet::class);
    }

    public function participants()
    {
        return $this->belongsToMany(Citoyen::class, 'evenement_participants', 'evenement_id', 'citoyen_id')
                    ->withPivot('statut')
                    ->withTimestamps();
    }

    // Accessor pour éviter l'erreur
    public function getNombreParticipantsAttribute()
    {
        return $this->participants()->wherePivot('statut', 'confirme')->count();
    }

    public function getPlacesRestantesAttribute()
    {
        return $this->participants_max - $this->nombre_participants;
    }
}