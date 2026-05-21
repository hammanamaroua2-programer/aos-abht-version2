<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'titre',
        'description',
        'date_evenement',
        'heure_debut',
        'heure_fin',
        'lieu',
        'places_total',
        'places_restantes',
        'statut',
        'created_by',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'date_evenement' => 'date',
    ];

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function createur()
    {
        return $this->belongsTo(Adherent::class, 'created_by');
    }

    public function inscriptions()
    {
        return $this->hasMany(EvenementInscription::class);
    }

    public function adherents()
    {
        return $this->belongsToMany(Adherent::class, 'evenement_inscriptions')
            ->withPivot('statut')
            ->withTimestamps();
    }

    /**
     * Helper Methods
     * // Vérification de l'inscription d'un adhérent
     */
    public function isInscrit($adherentId)
    {
        return $this->inscriptions()
            ->where('adherent_id', $adherentId)
            ->where('statut', 'inscrit')
            ->exists();
    }

    /**
     * Accessors
     * // Badges et libellés pour l'affichage du statut
     */
    public function getStatutBadgeAttribute()
    {
        return match ($this->statut) {
            'ouvert'  => 'success',
            'ferme'   => 'warning',
            'annule'  => 'danger',
            default   => 'secondary',
        };
    }

    public function getStatutLabelAttribute()
    {
        return match ($this->statut) {
            'ouvert'  => '🟢 Ouvert',
            'ferme'   => '🟡 Fermé',
            'annule'  => '🔴 Annulé',
            default   => $this->statut,
        };
    }
}
