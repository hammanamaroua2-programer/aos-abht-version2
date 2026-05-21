<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentTracabilite extends Model
{
    protected $fillable = [
        'nom', 'prenom', 'matricule', 'email', 'telephone', 'adresse',
        'montant', 'type_operation', 'note', 'date_operation', 'created_by',
    ];

    protected $casts = [
        'date_operation' => 'date',
        'montant'        => 'decimal:2',
    ];

    public function auteur()
    {
        return $this->belongsTo(Adherent::class, 'created_by');
    }

    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
