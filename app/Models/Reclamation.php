<?php

namespace App\Models;

use App\Mail\NouvelleReponseMail;
use App\Mail\StatutChangeMail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;

class Reclamation extends Model
{
    // Les statuts : code en base => texte affiché
    const STATUTS = [
        'nouvelle' => 'En attente',
        'en_cours' => 'En cours',
        'resolue'  => 'Résolue',
        'rejetee'  => 'Rejetée',
    ];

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

    // ---------- STATUT / SUIVI ----------

    // Texte du statut (ex : nouvelle → En attente)
    public function libelleStatut()
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Change le statut + écrit l'historique + crée la notification + envoie l'email.
     * À utiliser partout (admin, agent...) pour que le suivi reste cohérent.
     * Retourne false si le statut est déjà le même.
     */
    public function changerStatut(string $nouveauStatut, User $auteur)
    {
        $ancienStatut = $this->statut;

        if ($ancienStatut === $nouveauStatut) {
            return false;
        }

        $this->update(['statut' => $nouveauStatut]);

        Historique::create([
            'reclamation_id' => $this->id,
            'user_id'        => $auteur->id,
            'action'         => "Statut changé : $ancienStatut → $nouveauStatut",
        ]);

        // On prévient le demandeur (sauf s'il a fait le changement lui-même)
        if ($this->user_id !== $auteur->id) {
            Notification::create([
                'user_id'        => $this->user_id,
                'reclamation_id' => $this->id,
                'message'        => "Votre réclamation « {$this->titre} » est passée au statut : " . self::STATUTS[$nouveauStatut],
            ]);

            $this->envoyerEmail(new StatutChangeMail($this, $ancienStatut, $nouveauStatut));
        }

        return true;
    }

    /**
     * Ajoute une réponse officielle de l'administration + historique + notification + email.
     */
    public function ajouterReponse(string $contenu, User $auteur)
    {
        $this->commentaires()->create([
            'user_id'     => $auteur->id,
            'contenu'     => $contenu,
            'est_reponse' => true,
        ]);

        Historique::create([
            'reclamation_id' => $this->id,
            'user_id'        => $auteur->id,
            'action'         => 'Réponse ajoutée',
        ]);

        if ($this->user_id !== $auteur->id) {
            Notification::create([
                'user_id'        => $this->user_id,
                'reclamation_id' => $this->id,
                'message'        => "Nouvelle réponse sur votre réclamation « {$this->titre} »",
            ]);

            $this->envoyerEmail(new NouvelleReponseMail($this, $contenu));
        }
    }

    // Envoie l'email au demandeur. Si l'envoi échoue, l'application continue (erreur dans storage/logs).
    private function envoyerEmail($mail)
    {
        try {
            Mail::to($this->auteur->email)->send($mail);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
