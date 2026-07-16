<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'objectif',
        'services_inclus',
        'cible',
        'published',
        'id_pole',
        'views'
    ];

    public function pole()
    {
        return $this->belongsTo(Pole::class, 'id_pole');
    }

    // Relation entre Offre et Tarification (une offre peut avoir plusieurs tarifications)
    public function tarifications()
    {
        return $this->hasMany(Tarification::class, 'id_offre');
    }

    // Relation entre Offre et Pays via Tarification
    public function pays()
    {
        return $this->belongsToMany(Pays::class, 'tarifications', 'id_offre', 'id_pays');
    }
}
