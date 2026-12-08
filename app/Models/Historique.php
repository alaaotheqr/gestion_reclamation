<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    protected $fillable = ['reclamation_id', 'user_id', 'action'];

    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class);
    }

    // La personne qui a fait l'action
    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Texte lisible : remplace les codes (en_cours...) par les libellés (En cours...)
    public function actionLisible()
    {
        return strtr($this->action, Reclamation::STATUTS);
    }
}
