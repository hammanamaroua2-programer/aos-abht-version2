<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'nom',
        'type',
        'autre_type',
        'description',
        'president_id',
        'statut',
        'image',
    ];

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function president()
    {
        return $this->belongsTo(Adherent::class, 'president_id');
    }

    public function membres()
    {
        return $this->hasMany(CommissionMembre::class);
    }

    public function membresAcceptes()
    {
        return $this->hasMany(CommissionMembre::class)->where('statut', 'accepte');
    }

    public function adherents()
    {
        return $this->belongsToMany(Adherent::class, 'commission_membres')
            ->withPivot('role', 'statut')
            ->withTimestamps();
    }

    public function annonces()
    {
        return $this->hasMany(CommissionAnnonce::class);
    }

    public function reunions()
    {
        return $this->hasMany(CommissionReunion::class);
    }

    public function votes()
    {
        return $this->hasMany(CommissionVote::class);
    }

    /**
     * Accessors
     * // Libellés et indicateurs visuels de la commission
     */
    public function getTypeLabelAttribute()
    {
        return match ($this->type) {
            'sociale'     => '🤝 Sociale',
            'culturelle'  => '🎭 Culturelle',
            'financiere'  => '💰 Financière',
            'sportive'    => '⚽ Sportive',
            'autre'       => '📋 ' . ($this->autre_type ?? 'Autre'),
            default       => $this->type,
        };
    }

    public function getStatutBadgeAttribute()
    {
        return $this->statut === 'active' ? 'success' : 'danger';
    }

    /**
     * Helper Methods
     * // Vérifications des droits d'accès à la commission
     */
    public function isPresident($adherentId)
    {
        return $this->president_id === $adherentId;
    }

    public function isMembre($adherentId)
    {
        return $this->membres()
            ->where('adherent_id', $adherentId)
            ->where('statut', 'accepte')
            ->exists();
    }
}
