<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'annee',
        'montant_total',
        'montant_restant',
        'montant_depense',
        'alerte_seuil',
        'notes',
    ];

    /**
     * Relationships
     * // Définition des relations Eloquent
     */
    public function depenses()
    {
        return $this->hasMany(Depense::class, 'annee', 'annee');
    }

    /**
     * Accessors
     * // Calculs et indicateurs visuels du budget
     */
    public function getPourcentageRestantAttribute()
    {
        if ($this->montant_total <= 0) return 100;
        return round(($this->montant_restant / $this->montant_total) * 100);
    }

    public function getIsAlerteAttribute()
    {
        return $this->pourcentage_restant <= $this->alerte_seuil;
    }

    public function getCouleurAttribute()
    {
        $pct = $this->pourcentage_restant;
        if ($pct > 50) return '#27ae60';
        if ($pct > 20) return '#f39c12';
        return '#e74c3c';
    }

    /**
     * Actions
     * // Méthodes de mise à jour du budget
     */
    public function ajouterDepense($montant)
    {
        $this->montant_depense += $montant;
        $this->montant_restant -= $montant;
        $this->save();
    }

    /**
     * Static Methods
     * // Récupération du budget de l'année en cours
     */
    public static function anneeEnCours()
    {
        return self::firstOrCreate(
            ['annee' => date('Y')],
            [
                'montant_total'    => 0,
                'montant_restant'  => 0,
                'montant_depense'  => 0,
                'alerte_seuil'     => 20,
            ]
        );
    }
}
