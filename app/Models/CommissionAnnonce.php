<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionAnnonce extends Model
{
    protected $fillable = [
        'commission_id', 'titre', 'contenu', 'type',
        'inscription_ouverte', 'max_inscrits', 'date_limite', 'created_by',
    ];

    protected $casts = [
        'date_limite'         => 'date',
        'inscription_ouverte' => 'boolean',
    ];

    public function commission()
    {
        return $this->belongsTo(Commission::class);
    }

    public function auteur()
    {
        return $this->belongsTo(Adherent::class, 'created_by');
    }
}
