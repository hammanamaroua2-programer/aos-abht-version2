<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'question',
        'options',
        'visible_pour',
        'date_fin',
        'statut',
        'created_by'
    ];

    /**
     * @var array
     */
    protected $casts = [
        'options'  => 'array',
        'date_fin' => 'date',
    ];

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function reponses()
    {
        return $this->hasMany(VoteReponse::class);
    }

    public function commentaires()
    {
        return $this->hasMany(VoteCommentaire::class)->with('adherent')->latest();
    }

    public function createur()
    {
        return $this->belongsTo(Adherent::class, 'created_by');
    }

    /**
     * Helper Methods
     * // Méthodes utilitaires pour la gestion des votes
     */
    public function aVote($adherentId): bool
    {
        return $this->reponses->contains('adherent_id', $adherentId);
    }

    public function choixDe($adherentId): ?string
    {
        return $this->reponses->where('adherent_id', $adherentId)->first()?->choix;
    }

    public function peutVoir(Adherent $adherent): bool
    {
        if ($adherent->role === 'admin') return true;
        if ($this->visible_pour === 'tous') return true;
        if ($this->visible_pour === 'bureau') return $adherent->is_bureau;
        return false;
    }

    public function peutVoter(Adherent $adherent): bool
    {
        if ($this->statut !== 'ouvert') return false;
        if ($this->visible_pour === 'bureau') return $adherent->is_bureau;
        return true;
    }

    /**
     * Accessors
     * // Calcul des résultats du vote
     */
    public function getResultatsAttribute(): array
    {
        $resultats = [];
        foreach ($this->options as $option) {
            $resultats[$option] = $this->reponses->where('choix', $option)->count();
        }
        return $resultats;
    }
}
