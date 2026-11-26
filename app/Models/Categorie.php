<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = ['nom'];

    // Une catégorie contient plusieurs réclamations
    public function reclamations()
    {
        return $this->hasMany(Reclamation::class);
    }
}