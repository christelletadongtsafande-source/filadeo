<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name', 
        'logo', 
        'slogan', 
        'email', 
        'phone1',
        'phone2',
        'address', 
        'facebook', 
        'twitter',
        'linkedin',
        'instagram',
        'youtube', 
        'heureOuverture'
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (self::count() > 0) {
                throw new \Exception('Il ne peut y avoir qu\'une seule ligne de paramètres du site.');
            }
        });
    }
}
