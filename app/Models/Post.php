<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'image', 'id_category', 'id_user', 'published_at','slug'];

    // Relation avec l'utilisateur (l'auteur)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Relation avec la catégorie
    public function category()
    {
        return $this->belongsTo(Category::class, 'id_category');
    }

    // Créer un slug basé sur le titre avant de sauvegarder l'article
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            $post->slug = Str::slug($post->title);
        });

        static::updating(function ($post) {
            $post->slug = Str::slug($post->title);
        });
    }

    // Relation avec les commentaire
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
