<?php

namespace App\Policies;

use App\Models\Evenement;
use App\Models\Utilisateur;
use Illuminate\Auth\Access\HandlesAuthorization;

class EvenementPolicy
{
    use HandlesAuthorization;

    public function viewAny(Utilisateur $user)
    {
        return true;
    }

    public function view(Utilisateur $user, Evenement $evenement)
    {
        return true;
    }

    public function create(Utilisateur $user)
    {
        return $user->estAssociation;
    }

    public function update(Utilisateur $user, Evenement $evenement)
    {
        return $user->estAssociation && $evenement->association_id === $user->association->id;
    }

    public function delete(Utilisateur $user, Evenement $evenement)
    {
        return $this->update($user, $evenement);
    }

    public function manage(Utilisateur $user, Evenement $evenement)
    {
        return $this->update($user, $evenement);
    }
}