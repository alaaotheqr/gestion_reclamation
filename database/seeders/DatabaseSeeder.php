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

        // ---------- CATÉGORIES (les 4 du cahier des charges) ----------
        $cat = [];
        foreach (['Administrative', 'Technique', 'Service', 'Équipement'] as $nom) {
            $cat[$nom] = DB::table('categories')->insertGetId(['nom' => $nom, 'created_at' => $now, 'updated_at' => $now]);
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
        // [titre, description, catégorie, service]
        $exemples = [
            ['Erreur sur mon salaire', 'Mon salaire de ce mois est incomplet.', 'Administrative', $rh],
            ['Demande d\'attestation de travail', 'J\'ai besoin d\'une attestation pour ma banque.', 'Administrative', $rh],
            ['Problème de congés', 'Mes jours de congé ne sont pas à jour.', 'Administrative', $rh],
            ['Ordinateur en panne', 'Mon ordinateur ne s\'allume plus.', 'Technique', $info],
            ['Pas de connexion internet', 'Le Wi-Fi ne marche pas au 2e étage.', 'Technique', $info],
            ['Logiciel bloqué', 'Le logiciel de comptabilité se ferme tout seul.', 'Technique', $info],
            ['Retard de traitement', 'Ma demande n\'a toujours pas été traitée.', 'Service', $rh],
            ['Erreur de prestation', 'La livraison reçue ne correspond pas à la commande.', 'Service', $logi],
            ['Imprimante défectueuse', 'L\'imprimante du bureau fait des traces.', 'Équipement', $logi],
            ['Chaise de bureau manquante', 'Je n\'ai pas de chaise depuis mon arrivée.', 'Équipement', $logi],
        ];

        foreach ($exemples as [$titre, $description, $categorie, $service]) {
            $statut   = collect(['nouvelle', 'en_cours', 'resolue', 'rejetee'])->random(); // au hasard
            $priorite = collect(['basse', 'moyenne', 'haute'])->random();                  // au hasard
            $employe  = collect($demandeurs)->random();                                       // au hasard
            $agent    = $statut === 'nouvelle' ? null : $agents[$service];                  // pas d'agent si nouvelle
            $date     = now()->subDays(rand(1, 30));                                        // date dans le dernier mois

            $id = DB::table('reclamations')->insertGetId([
                'titre' => $titre, 'description' => $description,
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
