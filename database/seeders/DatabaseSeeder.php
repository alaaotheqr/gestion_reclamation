<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $mdp = Hash::make('password'); // même mot de passe pour tous les comptes de test

        // ---------- SERVICES ----------
        $info = DB::table('services')->insertGetId(['nom' => 'Informatique', 'description' => 'Pannes, réseau et logiciels', 'created_at' => $now, 'updated_at' => $now]);
        $rh   = DB::table('services')->insertGetId(['nom' => 'Ressources humaines', 'description' => 'Salaires, congés et documents', 'created_at' => $now, 'updated_at' => $now]);
        $logi = DB::table('services')->insertGetId(['nom' => 'Logistique', 'description' => 'Matériel et équipements', 'created_at' => $now, 'updated_at' => $now]);

        // ---------- CATÉGORIES ----------
        // nom => public cible (employe, client ou tous)
        $categories = [
            'Administrative' => 'employe',
            'Équipement'     => 'employe',
            'Technique'      => 'tous',
            'Service'        => 'client',
        ];
        $cat = [];
        foreach ($categories as $nom => $public) {
            $cat[$nom] = DB::table('categories')->insertGetId(['nom' => $nom, 'public_cible' => $public, 'created_at' => $now, 'updated_at' => $now]);
        }

        // ---------- UTILISATEURS ----------
        $nouvelUser = function ($nom, $prenom, $email, $role, $service = null) use ($mdp, $now) {
            return DB::table('users')->insertGetId([
                'name' => $nom, 'prenom' => $prenom, 'email' => $email, 'password' => $mdp,
                'role' => $role, 'service_id' => $service, 'created_at' => $now, 'updated_at' => $now,
            ]);
        };

        $admin = $nouvelUser('Idrissi', 'Nadia', 'admin@test.com', 'admin');

        $agents = [
            $info => $nouvelUser('Bennani', 'Karim', 'karim@test.com', 'agent', $info),
            $rh   => $nouvelUser('Tazi', 'Salma', 'salma@test.com', 'agent', $rh),
            $logi => $nouvelUser('Fassi', 'Omar', 'omar@test.com', 'agent', $logi),
        ];

        $employes = [
            $nouvelUser('Alaoui', 'Mohamed', 'mohamed@test.com', 'employe'),
            $nouvelUser('Amrani', 'Sara', 'sara@test.com', 'employe'),
            $nouvelUser('Chraibi', 'Youssef', 'youssef@test.com', 'employe'),
        ];
        $clients = [
            $nouvelUser('Berrada', 'Lina', 'lina@test.com', 'client'),
            $nouvelUser('Ouazzani', 'Hamza', 'hamza@test.com', 'client'),
        ];

        // Les personnes qui peuvent déposer une réclamation : employés + clients
        $demandeurs = array_merge($employes, $clients);

        // ---------- RÉCLAMATIONS ----------
        // [titre, description, catégorie, type, service]
        $exemples = [
            ['Erreur sur mon salaire', 'Mon salaire de ce mois est incomplet.', 'Administrative', 'Erreur de salaire', $rh],
            ['Problème de congés', 'Mes jours de congé ne sont pas à jour.', 'Administrative', 'Problème de congés', $rh],
            ['Demande d\'attestation de travail', 'J\'ai besoin d\'une attestation pour ma banque.', 'Administrative', 'Document administratif', $rh],
            ['Ordinateur en panne', 'Mon ordinateur ne s\'allume plus.', 'Technique', 'Panne d\'ordinateur', $info],
            ['Pas de connexion internet', 'La connexion internet ne marche pas.', 'Technique', 'Problème réseau', $info],
            ['Logiciel bloqué', 'Le logiciel se ferme tout seul.', 'Technique', 'Problème logiciel', $info],
            ['Accueil insatisfaisant', 'Je n\'ai pas obtenu de réponse du service client.', 'Service', 'Problème de service client', $logi],
            ['Demande en retard', 'Ma demande n\'a toujours pas été traitée.', 'Service', 'Retard de traitement', $rh],
            ['Commande non conforme', 'La prestation reçue ne correspond pas à ma demande.', 'Service', 'Erreur de prestation', $logi],
            ['Imprimante défectueuse', 'L\'imprimante du bureau fait des traces.', 'Équipement', 'Matériel défectueux', $logi],
            ['Chaise de bureau manquante', 'Je n\'ai pas de chaise depuis mon arrivée.', 'Équipement', 'Équipement manquant', $logi],
            ['Climatiseur à entretenir', 'Le climatiseur du bureau a besoin d\'un entretien.', 'Équipement', 'Maintenance nécessaire', $logi],
        ];

        foreach ($exemples as [$titre, $description, $categorie, $type, $service]) {
            $statut   = collect(['nouvelle', 'en_cours', 'resolue', 'rejetee'])->random(); // au hasard
            $priorite = collect(['basse', 'moyenne', 'haute'])->random();                  // au hasard
            // le demandeur doit avoir le droit d'utiliser la catégorie
            $employe  = collect(match ($categories[$categorie]) {
                'employe' => $employes,
                'client'  => $clients,
                default   => $demandeurs,
            })->random();
            $agent    = $statut === 'nouvelle' ? null : $agents[$service];                  // pas d'agent si nouvelle
            $date     = now()->subDays(rand(1, 30));                                        // date dans le dernier mois

            $id = DB::table('reclamations')->insertGetId([
                'titre' => $titre, 'type' => $type, 'description' => $description,
                'priorite' => $priorite, 'statut' => $statut,
                'user_id' => $employe, 'agent_id' => $agent,
                'service_id' => $agent ? $service : null,
                'categorie_id' => $cat[$categorie],
                'created_at' => $date, 'updated_at' => $date,
            ]);

            // Historique : création
            DB::table('historiques')->insert(['reclamation_id' => $id, 'user_id' => $employe, 'action' => 'Réclamation créée', 'created_at' => $date, 'updated_at' => $date]);

            if ($agent) {
                // Historique : attribution + changement de statut
                DB::table('historiques')->insert(['reclamation_id' => $id, 'user_id' => $admin, 'action' => 'Attribuée à un agent', 'created_at' => $date, 'updated_at' => $date]);
                DB::table('historiques')->insert(['reclamation_id' => $id, 'user_id' => $agent, 'action' => "Statut changé : nouvelle → $statut", 'created_at' => $date, 'updated_at' => $date]);

                // Notification à l'employé
                DB::table('notifications')->insert(['user_id' => $employe, 'reclamation_id' => $id, 'message' => "Votre réclamation « $titre » est passée au statut : $statut", 'est_lue' => false, 'created_at' => $date, 'updated_at' => $date]);
            }

            if (in_array($statut, ['resolue', 'rejetee'])) {
                // Réponse officielle de l'agent
                $reponse = $statut === 'resolue' ? 'Le problème a été réglé. Merci de votre patience.' : 'Votre demande ne peut pas être acceptée.';
                DB::table('commentaires')->insert(['reclamation_id' => $id, 'user_id' => $agent, 'contenu' => $reponse, 'est_reponse' => true, 'created_at' => $date, 'updated_at' => $date]);
            }
        }
    }
}