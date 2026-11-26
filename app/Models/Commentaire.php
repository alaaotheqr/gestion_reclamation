<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    protected $fillable = ['reclamation_id', 'user_id', 'contenu', 'est_reponse'];

    // Transforme 0/1 en vrai/faux
    protected $casts = ['est_reponse' => 'boolean'];

    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class);
    }

    // La personne qui a écrit le commentaire
    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}