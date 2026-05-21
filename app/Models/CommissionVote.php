<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionVote extends Model
{
    protected $fillable = [
        'commission_id', 'question', 'options',
        'date_fin', 'statut', 'created_by',
    ];

    protected $casts = [
        'options'  => 'array',
        'date_fin' => 'date',
    ];

    public function commission()
    {
        return $this->belongsTo(Commission::class);
    }

    public function reponses()
    {
        return $this->hasMany(CommissionVoteReponse::class, 'vote_id');
    }

    public function auteur()
    {
        return $this->belongsTo(Adherent::class, 'created_by');
    }

    // Résultats du vote
    public function getResultatsAttribute()
    {
        $reponses = $this->reponses;
        $resultats = [];
        foreach($this->options as $option) {
            $resultats[$option] = $reponses->where('choix', $option)->count();
        }
        return $resultats;
    }

    // A déjà voté?
    public function aVote($adherentId)
    {
        return $this->reponses()->where('adherent_id', $adherentId)->exists();
    }
}
