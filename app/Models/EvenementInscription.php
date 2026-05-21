<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvenementInscription extends Model
{
    protected $fillable = [
        'evenement_id',
        'adherent_id',
        'statut',
    ];

    public function evenement()
    {
        return $this->belongsTo(Evenement::class);
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }
}
