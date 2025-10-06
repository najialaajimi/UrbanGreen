<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EspaceVert extends Model
{
    use HasFactory;

    protected $fillable = [
        'projet_id', 'nom', 'type', 'superficie', 'adresse', 'date_creation', 'description'
    ];

    protected $casts = [
        'date_creation' => 'date',
        'superficie' => 'decimal:2',
    ];

    public function projet()
    {
        return $this->belongsTo(Projet::class);
    }

    public function plantes()
    {
        return $this->hasMany(Plante::class);
    }

    public function getNombrePlantesAttribute()
    {
        return $this->plantes()->count();
    }
}