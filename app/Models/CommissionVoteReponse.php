<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionVoteReponse extends Model
{
    protected $fillable = [
        'vote_id', 'adherent_id', 'choix',
    ];

    public function vote()
    {
        return $this->belongsTo(CommissionVote::class, 'vote_id');
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }
}
