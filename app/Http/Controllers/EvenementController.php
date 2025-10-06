<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Projet;
use App\Models\Citoyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate; // Ajoutez cette ligne
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EvenementController extends Controller
{
    /**
     * Afficher la liste des événements
     */
    public function index()
    {
        $query = Evenement::with(['association.utilisateur', 'projet', 'participants.utilisateur'])
            ->withCount(['participants as participants_count' => function($query) {
                $query->where('statut', 'confirme');
            }]);

        // Filtres
        if (request('type')) {
            $query->where('type', request('type'));
        }

        if (request('search')) {
            $query->where(function($q) {
                $q->where('nom', 'like', '%' . request('search') . '%')
                  ->orWhere('description', 'like', '%' . request('search') . '%')
                  ->orWhere('lieu', 'like', '%' . request('search') . '%');
            });
        }

        // Pour les citoyens, montrer seulement les événements à venir
        if (Auth::user()->estCitoyen) {
            $query->where('date_debut', '>=', now());
        }

        $evenements = $query->orderBy('date_debut', 'asc')->paginate(12);

        return view('evenements.index', compact('evenements'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
{
    // Vérifier que l'utilisateur est une association
    if (!Auth::user()->estAssociation) {
        return redirect()->route('evenements.index')
            ->with('error', 'Seules les associations peuvent créer des événements.');
    }

    $projets = Projet::where('association_id', Auth::user()->association->id)
        ->where('statut', 'actif')
        ->orderBy('nom')
        ->get();

    return view('evenements.create', compact('projets'));
}

    /**
     * Enregistrer un nouvel événement
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'date_debut' => 'required|date|after:now',
            'date_fin' => 'required|date|after:date_debut',
            'type' => 'required|in:plantation,entretien,formation,reunion,festival',
            'participants_max' => 'required|integer|min:1|max:1000',
            'lieu' => 'required|string|max:255',
            'projet_id' => 'nullable|exists:projets,id',
        ], [
            'date_debut.after' => 'La date de début doit être dans le futur.',
            'date_fin.after' => 'La date de fin doit être après la date de début.',
            'participants_max.min' => 'Le nombre de participants doit être au moins de 1.',
            'participants_max.max' => 'Le nombre de participants ne peut pas dépasser 1000.',
        ]);

        try {
            DB::beginTransaction();

            $evenement = Evenement::create([
                'nom' => $request->nom,
                'description' => $request->description,
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin,
                'type' => $request->type,
                'participants_max' => $request->participants_max,
                'lieu' => $request->lieu,
                'projet_id' => $request->projet_id,
                'association_id' => Auth::user()->association->id,
            ]);

            DB::commit();

            return redirect()->route('evenements.show', $evenement->id)
                ->with('success', 'Événement créé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la création de l\'événement: ' . $e->getMessage())
                         ->withInput();
        }
    }

    /**
     * Afficher un événement spécifique
     */
    public function show(Evenement $evenement)
    {
        $evenement->load([
            'association.utilisateur',
            'projet.association.utilisateur',
            'participants.utilisateur'
        ]);

        $userInscrit = false;
        $userParticipation = null;

        if (Auth::user()->estCitoyen) {
            $userInscrit = $evenement->participants()
                ->where('citoyen_id', Auth::user()->citoyen->id)
                ->exists();
        }

        // Statistiques pour l'organisateur
        $statistiques = null;
        if (Auth::user()->estAssociation && $evenement->association_id === Auth::user()->association->id) {
            $statistiques = [
                'total_inscrits' => $evenement->participants()->count(),
                'inscrits_confirmes' => $evenement->participants()->wherePivot('statut', 'confirme')->count(),
                'places_restantes' => $evenement->participants_max - $evenement->participants()->wherePivot('statut', 'confirme')->count(),
                'taux_remplissage' => $evenement->participants_max > 0 ? 
                    round(($evenement->participants()->wherePivot('statut', 'confirme')->count() / $evenement->participants_max) * 100, 2) : 0,
            ];
        }

        return view('evenements.show', compact('evenement', 'userInscrit', 'statistiques'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Evenement $evenement)
    {
        // Remplacer $this->authorize() par Gate::authorize()
        
        $projets = Projet::where('association_id', Auth::user()->association->id)
            ->where('statut', 'actif')
            ->get();

        return view('evenements.edit', compact('evenement', 'projets'));
    }

    /**
     * Mettre à jour un événement
     */
    public function update(Request $request, Evenement $evenement)
    {
                Gate::authorize('update', $evenement);

        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'type' => 'required|in:plantation,entretien,formation,reunion,festival',
            'participants_max' => 'required|integer|min:1|max:1000',
            'lieu' => 'required|string|max:255',
            'projet_id' => 'nullable|exists:projets,id',
        ], [
            'date_fin.after' => 'La date de fin doit être après la date de début.',
            'participants_max.min' => 'Le nombre de participants doit être au moins de 1.',
        ]);

        try {
            DB::beginTransaction();

            // Vérifier qu'on ne réduit pas le nombre de places en dessous du nombre d'inscrits
            $inscritsConfirmes = $evenement->participants()->wherePivot('statut', 'confirme')->count();
            if ($request->participants_max < $inscritsConfirmes) {
                return back()->with('error', 'Impossible de réduire le nombre de places en dessous du nombre d\'inscrits confirmés (' . $inscritsConfirmes . ')')
                             ->withInput();
            }

            $evenement->update($request->all());

            DB::commit();

            return redirect()->route('evenements.show', $evenement->id)
                ->with('success', 'Événement mis à jour avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la mise à jour de l\'événement: ' . $e->getMessage())
                         ->withInput();
        }
    }

    /**
     * Supprimer un événement
     */
    public function destroy(Evenement $evenement)
    {
        $this->authorize('delete', $evenement);

        try {
            DB::beginTransaction();

            // Désinscrire tous les participants
            $evenement->participants()->detach();

            $evenement->delete();

            DB::commit();

            return redirect()->route('evenements.index')
                ->with('success', 'Événement supprimé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la suppression de l\'événement: ' . $e->getMessage());
        }
    }

    /**
     * Inscrire un citoyen à un événement
     */
    public function inscrire(Request $request, Evenement $evenement)
    {
        if (!Auth::user()->estCitoyen) {
            return back()->with('error', 'Seuls les citoyens peuvent s\'inscrire aux événements.');
        }

        // Vérifier si l'événement est dans le futur
        if ($evenement->date_debut < now()) {
            return back()->with('error', 'Impossible de s\'inscrire à un événement déjà passé.');
        }

        // Vérifier si déjà inscrit
        if ($evenement->participants()->where('citoyen_id', Auth::user()->citoyen->id)->exists()) {
            return back()->with('error', 'Vous êtes déjà inscrit à cet événement.');
        }

        // Vérifier les places disponibles
        $inscritsConfirmes = $evenement->participants()->wherePivot('statut', 'confirme')->count();
        if ($inscritsConfirmes >= $evenement->participants_max) {
            return back()->with('error', 'Désolé, cet événement est complet.');
        }

        try {
            DB::beginTransaction();

            $evenement->participants()->attach(Auth::user()->citoyen->id, [
                'statut' => 'confirme'
            ]);

            DB::commit();

            return back()->with('success', 'Inscription confirmée ! Vous êtes maintenant inscrit à cet événement.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de l\'inscription: ' . $e->getMessage());
        }
    }

    /**
     * Désinscrire un citoyen d'un événement
     */
    public function desinscrire(Evenement $evenement)
    {
        if (!Auth::user()->estCitoyen) {
            return back()->with('error', 'Action non autorisée.');
        }

        // Vérifier si inscrit
        if (!$evenement->participants()->where('citoyen_id', Auth::user()->citoyen->id)->exists()) {
            return back()->with('error', 'Vous n\'êtes pas inscrit à cet événement.');
        }

        try {
            DB::beginTransaction();

            $evenement->participants()->detach(Auth::user()->citoyen->id);

            DB::commit();

            return back()->with('success', 'Désinscription effectuée.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la désinscription: ' . $e->getMessage());
        }
    }

    /**
     * Gérer les participants d'un événement
     */
    public function gestionParticipants(Evenement $evenement)
    {
        $this->authorize('manage', $evenement);
        
        $participants = $evenement->participants()
            ->with('utilisateur')
            ->get();

        $statistiques = [
            'total' => $participants->count(),
            'confirmes' => $participants->where('pivot.statut', 'confirme')->count(),
            'en_attente' => $participants->where('pivot.statut', 'en_attente')->count(),
            'refuses' => $participants->where('pivot.statut', 'refuse')->count(),
        ];

        return view('evenements.participants', compact('evenement', 'participants', 'statistiques'));
    }

    /**
     * Changer le statut d'un participant
     */
    public function changerStatutParticipant(Request $request, Evenement $evenement, Citoyen $citoyen)
    {
        $this->authorize('manage', $evenement);

        $request->validate([
            'statut' => 'required|in:confirme,refuse,en_attente'
        ]);

        try {
            $evenement->participants()->updateExistingPivot($citoyen->id, [
                'statut' => $request->statut
            ]);

            return back()->with('success', 'Statut du participant mis à jour.');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la mise à jour du statut: ' . $e->getMessage());
        }
    }

    /**
     * Exporter la liste des participants
     */
    public function exporterParticipants(Evenement $evenement)
    {
        $this->authorize('manage', $evenement);

        $participants = $evenement->participants()
            ->with('utilisateur')
            ->get();

        $filename = "participants_{$evenement->nom}_" . now()->format('Y-m-d') . ".csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($participants) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nom', 'Email', 'Téléphone', 'Statut', 'Date d\'inscription']);

            foreach ($participants as $participant) {
                fputcsv($file, [
                    $participant->utilisateur->nom,
                    $participant->utilisateur->email,
                    $participant->utilisateur->telephone,
                    $participant->pivot->statut,
                    $participant->pivot->created_at->format('d/m/Y H:i')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}