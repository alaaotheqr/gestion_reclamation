<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    protected $fillable = [
        'titre', 'description', 'priorite', 'statut',
        'user_id', 'agent_id', 'service_id', 'categorie_id',
    ];

    // L'employé qui a créé la réclamation
    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // L'agent qui traite la réclamation
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function piecesJointes()
    {
        return $this->hasMany(PieceJointe::class);
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function historiques()
    {
        return $this->hasMany(Historique::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}