<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipe extends Model
{
    protected $fillable = [
        'name',
        'title',
        'linkedin',
        'photo',
        'bio',
        'twitter',
        'facebook',
        'instagram'
    ];
}
