<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionMembre extends Model
{
    protected $fillable = [
        'commission_id', 'adherent_id', 'role', 'statut', 'note',
    ];

    public function commission()
    {
        return $this->belongsTo(Commission::class);
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }
}
