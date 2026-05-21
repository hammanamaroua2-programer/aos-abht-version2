<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoteReponse extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'vote_id',
        'adherent_id',
        'choix'
    ];

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    public function vote()
    {
        return $this->belongsTo(Vote::class);
    }
}
