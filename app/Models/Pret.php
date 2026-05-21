<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pret extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'adherent_id',
        'montant_total',
        'montant_rembourse',
        'montant_restant',
        'nb_echeances',
        'montant_echeance',
        'date_debut',
        'date_fin',
        'statut',
        'notes',
        'created_by',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'date_debut'        => 'date',
        'date_fin'          => 'date',
        'montant_total'     => 'decimal:2',
        'montant_rembourse' => 'decimal:2',
        'montant_restant'   => 'decimal:2',
        'montant_echeance'  => 'decimal:2',
    ];

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    public function remboursements()
    {
        return $this->hasMany(PretRemboursement::class);
    }

    public function auteur()
    {
        return $this->belongsTo(Adherent::class, 'created_by');
    }

    /**
     * Accessors
     * // Indicateurs de progression et badges de statut
     */
    public function getPourcentageRembourseAttribute()
    {
        if ($this->montant_total <= 0) return 0;
        return round(($this->montant_rembourse / $this->montant_total) * 100);
    }

    public function getStatutBadgeAttribute()
    {
        return match ($this->statut) {
            'en_cours'   => 'warning',
            'rembourse'  => 'success',
            'en_retard'  => 'danger',
            default      => 'secondary',
        };
    }
}
