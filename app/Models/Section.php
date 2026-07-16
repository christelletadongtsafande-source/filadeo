<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description'
    ];

    public function poles()
    {
        return $this->hasMany(Pole::class, 'id_section');
    }
}
