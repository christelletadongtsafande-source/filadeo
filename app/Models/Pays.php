<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pays extends Model
{
    protected $fillable = [
        'name', 
        'iso_code',
        'nom_devise',
        'symbole_devise',
        'code_devise'
    ];

    // Relation entre Pays et Tarification (un pays peut être associé à plusieurs tarifications)
    public function tarifications()
    {
        return $this->hasMany(Tarification::class, 'id_pays');
    }

    // Relation entre Pays et Offres via Tarification
    public function offres()
    {
        return $this->belongsToMany(Offre::class, 'tarifications', 'id_pays', 'id_offre');
    }
}
