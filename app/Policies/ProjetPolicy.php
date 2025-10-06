<?php

namespace App\Policies;

use App\Models\Projet;
use App\Models\Utilisateur;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjetPolicy
{
    use HandlesAuthorization;

    public function viewAny(Utilisateur $user)
    {
        return true;
    }

    public function view(Utilisateur $user, Projet $projet)
    {
        return true;
    }

    public function create(Utilisateur $user)
    {
        return $user->estAssociation || $user->estCitoyen;
    }

    public function update(Utilisateur $user, Projet $projet)
    {
        if ($user->estAssociation) {
            return $projet->association_id === $user->association->id;
        }
        return false;
    }

    public function delete(Utilisateur $user, Projet $projet)
    {
        return $this->update($user, $projet);
    }

    public function manage(Utilisateur $user, Projet $projet)
    {
        return $this->update($user, $projet);
    }
}