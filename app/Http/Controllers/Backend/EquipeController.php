<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Equipe;
use Illuminate\Http\Request;

class EquipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipes = Equipe::latest()->paginate(10);
        return view('backend.equipes.index', compact('equipes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.equipes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'linkedin' => 'nullable|url',
            'photo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'bio' => 'nullable|string',
            'twitter' => 'nullable|url',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url'
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('equipes', 'public');
        }

        Equipe::create([
            'name' => $request->name,
            'title' => $request->title,
            'linkedin' => $request->linkedin,
            'photo' => $photoPath,
            'bio' => $request->bio,
            'twitter' => $request->twitter,
            'facebook' => $request->facebook,
            'instagram' => $request->instagram
        ]);
        return redirect()->route('admin.equipes.index')->with('success', 'Membre ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipe $equipe)
    {
        return view('backend.equipes.edit', compact('equipe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipe $equipe)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'linkedin' => 'nullable|url',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'bio' => 'nullable|string',
            'twitter' => 'nullable|url',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url'
        ]);

        $photoPath = $equipe->photo;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('equipe', 'public');
        }

        $equipe->update([
            'name' => $request->name,
            'title' => $request->title,
            'linkedin' => $request->linkedin,
            'photo' => $photoPath,
            'bio' => $request->bio,
            'twitter' => $request->twitter,
            'facebook' => $request->facebook,
            'instagram' => $request->instagram
        ]);

        return redirect()->route('admin.equipes.index')->with('success', 'Membre mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipe $equipe)
    {
        $equipe->delete();
        return redirect()->route('admin.equipes.index')->with('success', 'Membre supprimé.');
    }
}
