<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Adherent extends Authenticatable
{
    use HasApiTokens, Notifiable;

    /**
     * @var array
     */
    protected $fillable = [
        'nom',
        'prenom',
        'cin',
        'email',
        'password',
        'telephone',
        'date_naissance',
        'adresse',
        'matricule',
        'grade',
        'echelle',
        'type',
        'role',
        'statut',
        'paiement_confirme',
        'date_adhesion',
        'date_renouvellement',
        'date_derniere_aide',
        'photo',
        'email_personnelle',
    ];

    /**
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'password'            => 'hashed',
        'paiement_confirme'   => 'boolean',
        'date_adhesion'       => 'date',
        'date_renouvellement' => 'date',
        'date_derniere_aide'  => 'date',
    ];

    /**
     * Accessors
     * // Calcul automatique du montant de la cotisation
     */
    public function getMontantCotisationAttribute()
    {
        return $this->echelle <= 10 ? 50 : 100;
    }

    /**
     * Helper Methods
     * // Vérifications des rôles de l'adhérent
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isComptable()
    {
        return $this->role === 'comptable';
    }

    public function isMembre()
    {
        return $this->role === 'membre';
    }

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function aides()
    {
        return $this->belongsToMany(Aide::class, 'aide_beneficiaires')
            ->withPivot('montant_accorde', 'nb_cheques', 'statut', 'note')
            ->withTimestamps();
    }

    public function aideBeneficiaires()
    {
        return $this->hasMany(AideBeneficiaire::class);
    }

    public function evenements()
    {
        return $this->belongsToMany(Evenement::class, 'evenement_inscriptions')
            ->withPivot('statut')
            ->withTimestamps();
    }

    public function commissions()
    {
        return $this->belongsToMany(Commission::class, 'commission_membres')
            ->withPivot('role', 'statut')
            ->withTimestamps();
    }

    public function commissionsPresidente()
    {
        return $this->hasMany(Commission::class, 'president_id');
    }

    public function voteReponses()
    {
        return $this->hasMany(VoteReponse::class);
    }
}
