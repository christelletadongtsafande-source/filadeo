<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    protected $fillable = [
        'id_offre', 
        'id_tarification', 
        'name', 
        'email', 
        'phone', 
        'message', 
        'last_reminder_at',
        'status'
    ];

    public function offre() { return $this->belongsTo(Offre::class); }
    public function tarification() { return $this->belongsTo(Tarification::class); }
    public function responses() { return $this->hasMany(DemandeResponse::class); }
}
