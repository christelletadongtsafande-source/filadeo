<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarification extends Model
{
    protected $fillable = [
        'libelle',
        'sequence',
        'montant',
        'type', 
        'id_offre', 
        'id_pays'
    ];

    // Relation entre Tarification et Offre
    public function offre()
    {
        return $this->belongsTo(Offre::class, 'id_offre');
    }

    // Relation entre Tarification et Pays
    public function pays()
    {
        return $this->belongsTo(Pays::class, 'id_pays');
    }
}
