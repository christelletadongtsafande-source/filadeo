<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeResponse extends Model
{
    protected $fillable = ['id_demande',
                            'reponse',
                            'id_admin'
                        ];

    public function demande() { return $this->belongsTo(Demande::class); }
    public function admin() { return $this->belongsTo(User::class, 'id_admin'); }
}
