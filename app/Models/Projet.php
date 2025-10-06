<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'description', 'association_id', 'citoyen_id', 'localisation',
        'statut', 'objectif_plantes', 'plantes_actuelles', 'date_creation',
        'date_debut', 'date_fin'
    ];

    protected $casts = [
        'date_creation' => 'date',
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }

    public function citoyenProposant()
    {
        return $this->belongsTo(Citoyen::class, 'citoyen_id');
    }

    public function espacesVerts()
    {
        return $this->hasMany(EspaceVert::class);
    }

    public function participations()
    {
        return $this->hasMany(Participation::class);
    }

    public function evenements()
    {
        return $this->hasMany(Evenement::class);
    }

    public function getPourcentageCompletionAttribute()
    {
        if ($this->objectif_plantes == 0) return 0;
        return ($this->plantes_actuelles / $this->objectif_plantes) * 100;
    }
}