<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionReunion extends Model
{
    protected $fillable = [
        'commission_id', 'titre', 'date_reunion', 'heure',
        'lieu', 'ordre_du_jour', 'compte_rendu', 'statut', 'created_by',
    ];

    protected $casts = [
        'date_reunion' => 'date',
    ];

    public function commission()
    {
        return $this->belongsTo(Commission::class);
    }

    public function auteur()
    {
        return $this->belongsTo(Adherent::class, 'created_by');
    }

    public function getStatutBadgeAttribute()
    {
        return match($this->statut) {
            'planifiee' => 'warning',
            'terminee'  => 'success',
            'annulee'   => 'danger',
            default     => 'secondary',
        };
    }
}
