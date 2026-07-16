<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pole extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'id_section'
    ];
    
    public function section()
    {
        return $this->belongsTo(Section::class, 'id_section');
    }

    public function offres()
    {
        return $this->hasMany(Offre::class, 'id_pole');
    }
}
