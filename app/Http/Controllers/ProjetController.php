<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\Participation;
use App\Models\EspaceVert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjetController extends Controller
{
    public function index()
    {
        $query = Projet::with(['association.utilisateur', 'participations'])
            ->withCount(['participations as participants_count' => function($query) {
                $query->where('statut', 'confirme');
            }]);

        // Filtres
        if (request('statut')) {
            $query->where('statut', request('statut'));
        }

        if (request('localisation')) {
            $query->where('localisation', 'like', '%' . request('localisation') . '%');
        }

        if (request('search')) {
            $query->where('nom', 'like', '%' . request('search') . '%')
                  ->orWhere('description', 'like', '%' . request('search') . '%');
        }

        $projets = $query->orderBy('created_at', 'desc')->paginate(12);

        return view('projets.index', compact('projets'));
    }

    public function create()
    {
        return view('projets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'localisation' => 'required|string|max:255',
            'objectif_plantes' => 'required|integer|min:1',
            'statut' => 'required|in:en_attente,actif,termine,annule',
            'date_debut' => 'nullable|date',
        ]);

        $user = Auth::user();

        $projet = Projet::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'localisation' => $request->localisation,
            'objectif_plantes' => $request->objectif_plantes,
            'statut' => $request->statut,
            'date_debut' => $request->date_debut,
            'date_creation' => now(),
            'association_id' => $user->association->id,
            'citoyen_id' => $user->estCitoyen ? $user->citoyen->id : null,
        ]);

        return redirect()->route('projets.show', $projet->id)
            ->with('success', 'Projet créé avec succès !');
    }

    public function show(Projet $projet)
    {
        $projet->load([
            'association.utilisateur', 
            'citoyenProposant.utilisateur',
            'espacesVerts.plantes',
            'participations.citoyen.utilisateur'
        ]);

        $userParticipation = null;
        if (Auth::user()->estCitoyen) {
            $userParticipation = Participation::where('citoyen_id', Auth::user()->citoyen->id)
                ->where('projet_id', $projet->id)
                ->first();
        }

        return view('projets.show', compact('projet', 'userParticipation'));
    }

    public function edit(Projet $projet)
    {
        $this->authorize('update', $projet);
        return view('projets.edit', compact('projet'));
    }

    public function update(Request $request, Projet $projet)
    {
        $this->authorize('update', $projet);

        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'localisation' => 'required|string|max:255',
            'objectif_plantes' => 'required|integer|min:1',
            'statut' => 'required|in:en_attente,actif,termine,annule',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after:date_debut',
        ]);

        $projet->update($request->all());

        return redirect()->route('projets.show', $projet->id)
            ->with('success', 'Projet mis à jour avec succès !');
    }

    public function destroy(Projet $projet)
    {
        $this->authorize('delete', $projet);
        
        $projet->delete();
        
        return redirect()->route('projets.index')
            ->with('success', 'Projet supprimé avec succès !');
    }

    public function participer(Request $request, Projet $projet)
    {
        if (!Auth::user()->estCitoyen) {
            return back()->with('error', 'Seuls les citoyens peuvent participer aux projets.');
        }

        $request->validate([
            'role' => 'required|in:benevole,coordinateur,expert,participant',
            'commentaires' => 'nullable|string',
        ]);

        $participation = Participation::create([
            'citoyen_id' => Auth::user()->citoyen->id,
            'projet_id' => $projet->id,
            'date_participation' => now(),
            'role' => $request->role,
            'statut' => 'en_attente',
            'commentaires' => $request->commentaires,
        ]);

        return back()->with('success', 'Votre demande de participation a été envoyée !');
    }

    public function gererParticipations(Projet $projet)
    {
        $this->authorize('manage', $projet);
        
        $participations = $projet->participations()
            ->with('citoyen.utilisateur')
            ->get();
            
        return view('projets.participations', compact('projet', 'participations'));
    }
}