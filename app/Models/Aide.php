<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aide extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'titre',
        'type',
        'autre_description',
        'description',
        'photo',
        'montant_fixe',
        'nb_cheques',
        'mode',
        'modes',
        'statut',
        'date_limite',
        'max_beneficiaires',
        'created_by',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'date_limite'  => 'date',
        'montant_fixe' => 'decimal:2',
    ];

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function createur()
    {
        return $this->belongsTo(Adherent::class, 'created_by');
    }

    public function beneficiaires()
    {
        return $this->hasMany(AideBeneficiaire::class);
    }

    public function adherents()
    {
        return $this->belongsToMany(Adherent::class, 'aide_beneficiaires')
            ->withPivot('montant_accorde', 'nb_cheques', 'statut', 'note')
            ->withTimestamps();
    }

    /**
     * Accessors
     * // Libellés et badges pour l'affichage
     */
    public function getTypeLabelAttribute()
    {
        return match ($this->type) {
            'entree_scolaire' => '🎒 Entrée Scolaire',
            'hajj'            => '🕌 Hajj',
            'naissance'       => '👶 Naissance',
            'mariage'         => '💍 Mariage',
            'deces'           => '🖤 Décès',
            'panier_ramadan'  => '🌙 Panier Ramadan',
            'pret'            => '💰 Prêt',
            'estivage'        => '🏖️ Aide Estivage',
            'autre'           => '📋 ' . ($this->autre_description ?? 'Autre'),
            default           => $this->type,
        };
    }

    public function getModeLabelAttribute()
    {
        return match ($this->mode) {
            'annonce'  => '📢 Annoncée',
            'directe'  => '🎯 Directe',
            default    => $this->mode,
        };
    }

    public function getStatutBadgeAttribute()
    {
        return match ($this->statut) {
            'ouvert' => 'success',
            'ferme'  => 'danger',
            default  => 'secondary',
        };
    }
}
