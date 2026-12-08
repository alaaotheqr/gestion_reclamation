<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'prenom', 'email', 'password', 'role', 'service_id', 'est_actif'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'est_actif' => 'boolean',
        ];
    }

    // ---------- RELATIONS ----------

    // Le service de l'agent
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Les réclamations créées par l'employé
    public function reclamations()
    {
        return $this->hasMany(Reclamation::class, 'user_id');
    }

    // Les réclamations traitées par l'agent
    public function reclamationsTraitees()
    {
        return $this->hasMany(Reclamation::class, 'agent_id');
    }

    // Les commentaires écrits par l'utilisateur
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class, 'user_id');
    }

    // Notifications de l'application (nom différent de "notifications", déjà utilisé par Laravel)
    public function mesNotifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    // ---------- RÔLES ----------

    public function estAdmin()
    {
        return $this->role === 'admin';
    }

    public function estAgent()
    {
        return $this->role === 'agent';
    }

    public function estEmploye()
    {
        return $this->role === 'employe';
    }
        public function estClient()
    {
        return $this->role === 'client';
    }

    // Employé ou client = mêmes droits (déposer et suivre des réclamations)
    public function estDemandeur()
    {
        return in_array($this->role, ['employe', 'client']);
    }

    // ---------- AFFICHAGE ----------

    // Prénom + nom
    public function nomComplet()
    {
        return trim($this->prenom . ' ' . $this->name);
    }

    // Nom du rôle à afficher
    public function libelleRole()
    {
        return match ($this->role) {
            'admin'  => 'Administrateur',
            'agent'  => 'Agent',
            'employe' => 'Employé',
            'client' => 'Client (citoyen)',
            default  => $this->role,
        };
    }
}
