<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Utilisateur;
use App\Models\Citoyen;
use App\Models\Association;
use App\Models\Projet;
use App\Models\Evenement;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    public function run()
    {
        // Créer un citoyen
        $citoyenUser = Utilisateur::create([
            'nom' => 'Jean Dupont',
            'email' => 'jean.dupont@email.com',
            'telephone' => '0123456789',
            'password' => Hash::make('password'),
            'type' => 'citoyen',
        ]);

        $citoyen = Citoyen::create([
            'utilisateur_id' => $citoyenUser->id,
            'adresse' => '123 Rue de la Ville',
            'quartier' => 'Centre-ville',
        ]);

        // Créer une association
        $associationUser = Utilisateur::create([
            'nom' => 'Association Verte',
            'email' => 'contact@association-verte.org',
            'telephone' => '0987654321',
            'password' => Hash::make('password'),
            'type' => 'association',
        ]);

        $association = Association::create([
            'utilisateur_id' => $associationUser->id,
            'numero_siret' => '12345678901234',
            'domaine' => 'Environnement',
            'date_creation' => '2020-01-15',
        ]);

        // Créer un projet
        $projet = Projet::create([
            'nom' => 'Jardin Communautaire du Centre',
            'description' => 'Création d\'un jardin communautaire accessible à tous les habitants du quartier.',
            'association_id' => $association->id,
            'citoyen_id' => $citoyen->id,
            'localisation' => 'Centre-ville',
            'statut' => 'actif',
            'objectif_plantes' => 150,
            'plantes_actuelles' => 45,
            'date_creation' => now(),
            'date_debut' => now()->subMonth(),
        ]);

        // Créer un événement
        $evenement = Evenement::create([
            'association_id' => $association->id,
            'projet_id' => $projet->id,
            'nom' => 'Plantation d\'arbres fruitiers',
            'description' => 'Venez nous aider à planter des arbres fruitiers dans le jardin communautaire.',
            'date_debut' => now()->addWeek(),
            'date_fin' => now()->addWeek()->addHours(3),
            'type' => 'plantation',
            'participants_max' => 20,
            'lieu' => 'Jardin Communautaire du Centre',
        ]);

        // Inscrire le citoyen à l'événement
        $citoyen->evenements()->attach($evenement->id, [
            'statut' => 'confirme'
        ]);

        $this->command->info('Données de test créées avec succès!');
        $this->command->info('Citoyen: jean.dupont@email.com / password');
        $this->command->info('Association: contact@association-verte.org / password');
    }
}