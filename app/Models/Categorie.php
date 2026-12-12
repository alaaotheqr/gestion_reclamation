<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = ['nom', 'public_cible'];

    // Types de réclamations du cahier des charges, rangés par catégorie
    const TYPES = [
        'Administrative' => ['Erreur de salaire', 'Problème de congés', 'Document administratif'],
        'Technique'      => ['Panne d\'ordinateur', 'Problème réseau', 'Problème logiciel'],
        'Service'        => ['Problème de service client', 'Retard de traitement', 'Erreur de prestation'],
        'Équipement'     => ['Matériel défectueux', 'Équipement manquant', 'Maintenance nécessaire'],
    ];

    // Seulement les catégories autorisées pour ce rôle (+ celles ouvertes à tous)
    public function scopeAccessibleA($query, string $role)
    {
        return $query->whereIn('public_cible', [$role, 'tous']);
    }

    // Une catégorie contient plusieurs réclamations
    public function reclamations()
    {
        return $this->hasMany(Reclamation::class);
    }
}