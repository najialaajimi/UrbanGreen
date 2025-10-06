<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plante extends Model
{
    use HasFactory;

    protected $fillable = [
        'espace_vert_id', 'nom', 'espece', 'type', 'date_plantation',
        'besoins_entretien', 'etat', 'notes'
    ];

    protected $casts = [
        'date_plantation' => 'date',
    ];

    public function espaceVert()
    {
        return $this->belongsTo(EspaceVert::class);
    }
}