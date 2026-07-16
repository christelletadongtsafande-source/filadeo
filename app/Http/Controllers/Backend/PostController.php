<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::whereNotNull('published_at')->latest()->paginate(6);
        return view('backend.post.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('backend.post.create', compact('categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,bmp|max:2048',
            'title' => 'required|string|unique:post',
            'content' => 'required|string',
            'id_category' => 'required|exists:categories,id', // Assure-toi que la catégorie existe
            'tags' => 'array', // ex: ['santé', 'motivation', 'entrepreneuriat']
        ]);

        // Gestion de l'image (upload) => Si une image a été envoyée
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            // Sauvegarde dans /public/uploads/posts/
            $file->move(public_path('uploads/posts'), $filename);
            // Enregistre le chemin dans la BDD
            $validated['image'] = 'uploads/posts/' . $filename;
        }else {
            $file = null;
        }

        // Utilisation de auth()->user() pour récupérer l'utilisateur complet
        $user = Auth::user();
        // Créer un article (brouillon, non publié)
        $post= Post::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image' => $file ? Str::after($file, 'public/') : null, // Image
            'id_category' => $validated['id_category'],
            'id_user' => $user->id, // Utilisateur authentifié
            'slug' => Str::slug($validated['title']),
            'published_at' => null, // Pas encore publié
            // 'image' => $filename ? Str::after($filename, 'public/') : null, // Chemin relatif de l'image
            // 'slug' => Str::slug($request->title),
        ]);

        return redirect()->route('admin.posts.edit', $post->slug)
                     ->with('success', 'Article sauvegardé comme brouillon');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        $categories = Category::all();
        $tags = Tag::all();
        return view('backend.post.edit', compact('post', 'categories', 'tags'));
    }

    // Publier l'article manuellement
    public function publish($slug)
    {
        // Trouver le blog par son slug
        $post = Post::where('slug', $slug)->firstOrFail();

        // Si l'article n'est pas déjà publié, on le publie
        if (is_null($post->published_at)) {
            $post->published_at = now(); // Date actuelle de publication
            $post->save();
        }

        return redirect()->route('admin.posts.show', $post->slug)
                        ->with('success', 'Article publié avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $post = Post::where('slug', $slug)->whereNotNull('published_at')->firstOrFail();
        return view('backend.post.show', compact('post'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|unique:post'. $post->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,bmp|max:2048',
            'content' => 'required|string',
            'id_category' => 'required|exists:categories,id', // Assure-toi que la catégorie existe
            'tags' => 'array', // ex: ['santé', 'motivation', 'entrepreneuriat']
        ]);

        // Gestion de l'image (upload) => Si une image a été envoyée
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            // Sauvegarde dans /public/uploads/posts/
            $file->move(public_path('uploads/posts'), $filename);
            // Enregistre le chemin dans la BDD
            $validated['image'] = 'uploads/posts/' . $filename;
        }else {
            $file = null;
        }

        // Utilisation de auth()->user() pour récupérer l'utilisateur complet
        $user = Auth::user();
        // Créer un article (brouillon, non publié)
        $post= Post::update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image' => $file ? Str::after($file, 'public/') : null, // Image
            'id_category' => $validated['id_category'],
            'id_user' => $user->id, // Utilisateur authentifié
            'slug' => Str::slug($validated['title']),
            'published_at' => null, // Pas encore publié
            // 'image' => $filename ? Str::after($filename, 'public/') : null, // Chemin relatif de l'image
            // 'slug' => Str::slug($request->title),
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Article mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Article supprimée avec succès.');
    }
}
