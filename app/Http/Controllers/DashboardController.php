<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projet;
use App\Models\Evenement;
use App\Models\Participation;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $data = [];

        if ($user->estCitoyen) {
            $citoyen = $user->citoyen;
            
            if ($citoyen) {
                $data['projetsParticipes'] = Participation::where('citoyen_id', $citoyen->id)
                    ->where('statut', 'confirme')
                    ->count();
                    
                $data['heuresContribuees'] = Participation::where('citoyen_id', $citoyen->id)
                    ->where('statut', 'confirme')
                    ->sum('heures_contribuees');
                    
                // Correction : utiliser la relation plutôt qu'une requête directe
                $data['evenementsInscrits'] = $citoyen->evenements()
                    ->wherePivot('statut', 'confirme')
                    ->count();
            } else {
                $data['projetsParticipes'] = 0;
                $data['heuresContribuees'] = 0;
                $data['evenementsInscrits'] = 0;
            }
        }

        if ($user->estAssociation) {
            $association = $user->association;
            
            if ($association) {
                $data['projetsCrees'] = $association->projets()->count();
                $data['benevolesTotal'] = Participation::whereIn('projet_id', $association->projets->pluck('id'))
                    ->where('statut', 'confirme')
                    ->distinct('citoyen_id')
                    ->count('citoyen_id');
                    
                $data['evenementsInscrits'] = $association->evenements()->count();
            } else {
                $data['projetsCrees'] = 0;
                $data['benevolesTotal'] = 0;
                $data['evenementsInscrits'] = 0;
            }
        }

        // Projets récents pour tous
        $data['projetsRecents'] = Projet::with(['association.utilisateur', 'participations'])
            ->where('statut', 'actif')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Événements à venir pour tous
        $data['evenementsRecents'] = Evenement::with(['association.utilisateur', 'participants'])
            ->where('date_debut', '>=', now())
            ->orderBy('date_debut', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard', $data);
    }
}