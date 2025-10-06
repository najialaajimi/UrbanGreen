<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participation extends Model
{
    use HasFactory;

    protected $fillable = [
        'citoyen_id', 'projet_id', 'date_participation', 'role',
        'statut', 'heures_contribuees', 'commentaires'
    ];

    protected $casts = [
        'date_participation' => 'date',
    ];

    public function citoyen()
    {
        return $this->belongsTo(Citoyen::class);
    }

    public function projet()
    {
        return $this->belongsTo(Projet::class);
    }
}