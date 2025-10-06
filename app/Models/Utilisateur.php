<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nom', 'email', 'telephone', 'password', 'type'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'date_inscription' => 'datetime',
    ];

    public function citoyen()
    {
        return $this->hasOne(Citoyen::class);
    }

    public function association()
    {
        return $this->hasOne(Association::class);
    }

    public function getEstCitoyenAttribute()
    {
        return $this->type === 'citoyen';
    }

    public function getEstAssociationAttribute()
    {
        return $this->type === 'association';
    }
}