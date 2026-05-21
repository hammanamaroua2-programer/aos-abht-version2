<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PretRemboursement extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'pret_id',
        'montant',
        'date_remboursement',
        'mode_paiement',
        'numero_cheque',
        'notes',
        'created_by',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'date_remboursement' => 'date',
        'montant'            => 'decimal:2',
    ];

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function pret()
    {
        return $this->belongsTo(Pret::class);
    }

    public function auteur()
    {
        return $this->belongsTo(Adherent::class, 'created_by');
    }
}
