<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PieceJointe extends Model
{
    // Le nom de la table, car Laravel devinerait "piece_jointes"
    protected $table = 'pieces_jointes';

    protected $fillable = ['reclamation_id', 'nom_fichier', 'chemin', 'type'];

    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class);
    }
}