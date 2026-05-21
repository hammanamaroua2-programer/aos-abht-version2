<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = ['nom', 'prenom', 'cin', 'telephone', 'email', 'email_personnelle', 'adresse'];
}
