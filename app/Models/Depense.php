<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'annee',
        'titre',
        'montant',
        'categorie',
        'type',
        'reference_id',
        'reference_type',
        'date_depense',
        'description',
        'created_by',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'date_depense' => 'date',
        'montant'      => 'decimal:2',
    ];

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function auteur()
    {
        return $this->belongsTo(Adherent::class, 'created_by');
    }

    /**
     * Accessors
     * // Icônes et libellés pour l'affichage des catégories
     */
    public function getCategorieIconAttribute()
    {
        return match ($this->categorie) {
            'aide'       => '🎁',
            'evenement'  => '📅',
            'achat'      => '🛒',
            'salaire'    => '👔',
            'loyer'      => '🏢',
            'autre'      => '📋',
            default      => '💰',
        };
    }

    public function getCategorieLabelAttribute()
    {
        return match ($this->categorie) {
            'aide'       => 'Aide',
            'evenement'  => 'Événement',
            'achat'      => 'Achat',
            'salaire'    => 'Salaire',
            'loyer'      => 'Loyer',
            'autre'      => 'Autre',
            default      => $this->categorie,
        };
    }
}
