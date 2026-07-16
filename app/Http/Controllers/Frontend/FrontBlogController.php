<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Comment;
use Illuminate\Http\Request;

class FrontBlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::all();  // Récupère toutes les categories
        $posts = Post::all();  // Récupère toutes les articles
        $tags = Tag::all();  // Récupère tous les tags
        $comments = Comment::all();  // Récupère tous les commentaires
        // Récupère les offres en fonction des filtres si présents
        $posts = Post::query();
        
        // Appliquer le filtre par pays via la relation Tarification
        
        // Vérifie si aucun résultat n'a été trouvé
        $noResults = $posts->isEmpty(); // True si aucune offre n'est trouvée

        return view('frontend.blogs.blog', compact('posts', 'categories', 'tags', 'comments', 'noResults'));
    }

    public function show($slug)
    {
        // Récupérer le blog par le slug
        $post = Post::where('slug', $slug)->firstOrFail();

        // Récupérer les articles similaires (par exemple, ceux de la même catégorie ou tag)
        $relatedPosts = Post::where('id', '!=', $post->id)->latest()->take(3)->get();

        // Retourner la vue avec les données
        return view('frontend.blogs.blog-details', compact('post', 'relatedPosts'));
    }
}
