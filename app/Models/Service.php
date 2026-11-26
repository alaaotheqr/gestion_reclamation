<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // Colonnes qu'on a le droit de remplir avec un formulaire
    protected $fillable = ['nom', 'description'];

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