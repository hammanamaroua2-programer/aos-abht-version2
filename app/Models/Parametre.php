<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Exception;

class Parametre extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'cle',
        'valeur',
        'type',
        'groupe',
        'label'
    ];

    /**
     * Static Methods
     * // Récupération et mise à jour des paramètres de configuration
     */

    /**
     * Récupérer une valeur par sa clé
     */
    public static function get($cle, $default = null)
    {
        $param = self::where('cle', $cle)->first();
        return $param ? $param->valeur : $default;
    }

    /**
     * Enregistrer ou mettre à jour un paramètre
     */
    public static function set($cle, $valeur, $type = 'text', $groupe = 'general', $label = null)
    {
        return self::updateOrCreate(
            ['cle' => $cle],
            [
                'valeur' => $valeur,
                'type'   => $type,
                'groupe' => $groupe,
                'label'  => $label
            ]
        );
    }

    /**
     * Récupérer une valeur JSON décodée
     */
    public static function getJson($cle, $default = [])
    {
        $val = self::get($cle);
        if (!$val) return $default;
        try {
            return json_decode($val, true);
        } catch (Exception $e) {
            return $default;
        }
    }
}
