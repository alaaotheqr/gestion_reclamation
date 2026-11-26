<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id', 'reclamation_id', 'message', 'est_lue'];

    protected $casts = ['est_lue' => 'boolean'];

    // La personne qui reçoit la notification
    public function destinataire()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class);
    }
}