<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AideBeneficiaire extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'aide_id',
        'adherent_id',
        'montant_accorde',
        'nb_cheques',
        'mode_paiement',
        'numero_cheque',
        'statut',
        'note',
        'date_traitement',
        'estivage_type',
        'estivage_ville',
        'estivage_mois',
        'choix_fait',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'date_traitement' => 'date',
        'choix_fait'      => 'boolean',
    ];

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function aide()
    {
        return $this->belongsTo(Aide::class);
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    /**
     * Accessors
     * // Badges pour l'affichage du statut
     */
    public function getStatutBadgeAttribute()
    {
        return match ($this->statut) {
            'approuve'   => 'success',
            'en_attente' => 'warning',
            'refuse'     => 'danger',
            default      => 'secondary',
        };
    }
}
