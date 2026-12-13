<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // Colonnes qu'on a le droit de remplir avec un formulaire
    protected $fillable = ['nom', 'description'];

    // Service conseillé selon le type de réclamation (type => nom du service).
    // Ce n'est qu'une SUGGESTION affichée à l'admin : c'est lui qui décide.
    // Si le service n'existe pas (ou a été renommé), aucune suggestion n'est faite.
    const SUGGESTIONS_PAR_TYPE = [
        // Administrative
        'Erreur de salaire'          => 'Ressources humaines',
        'Problème de congés'         => 'Ressources humaines',
        'Document administratif'     => 'Ressources humaines',
        // Technique
        'Panne d\'ordinateur'        => 'Informatique',
        'Problème réseau'            => 'Informatique',
        'Problème logiciel'          => 'Informatique',
        // Service (clients)
        'Problème de service client' => 'Logistique',
        'Retard de traitement'       => 'Ressources humaines',
        'Erreur de prestation'       => 'Logistique',
        // Équipement
        'Matériel défectueux'        => 'Logistique',
        'Équipement manquant'        => 'Logistique',
        'Maintenance nécessaire'     => 'Logistique',
    ];

    // Le service conseillé pour un type de réclamation (ou null)
    public static function suggererPourType(?string $type): ?self
    {
        $nom = self::SUGGESTIONS_PAR_TYPE[$type] ?? null;

        return $nom ? self::where('nom', $nom)->first() : null;
    }

    // Un service contient plusieurs agents
    public function agents()
    {
        return $this->hasMany(User::class, 'service_id');
    }

    // Un service reçoit plusieurs réclamations
    public function reclamations()
    {
        return $this->hasMany(Reclamation::class);
    }
}