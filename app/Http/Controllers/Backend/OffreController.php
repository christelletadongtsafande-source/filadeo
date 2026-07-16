<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Offre;
use App\Models\Pole;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OffreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $offres = Offre::with('pole')->paginate(10);
        return view('backend.offres.index', compact('offres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $poles = Pole::all();
        return view('backend.offres.create', compact('poles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:offres',
            'id_pole' => 'required|exists:poles,id',
        ]);

        Offre::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'objectif' => $request->objectif,
            'services_inclus' => $request->services_inclus,
            'cible' => $request->cible,
            'published' => $request->has('published'),
            'id_pole' => $request->id_pole,
        ]);

        return redirect()->route('admin.offres.index')->with('success', 'Offre ajoutée avec succès.');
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
    public function edit(Offre $offre)
    {
        $poles = Pole::all();
        return view('backend.offres.edit', compact('offre', 'poles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Offre $offre)
    {
        $request->validate([
            'name' => 'required|unique:offres,name,' . $offre->id,
            'id_pole' => 'required|exists:poles,id',
        ]);

        $offre->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'objectif' => $request->objectif,
            'services_inclus' => $request->services_inclus,
            'cible' => $request->cible,
            'published' => $request->has('published'),
            'id_pole' => $request->id_pole,
        ]);

        return redirect()->route('admin.offres.index')->with('success', 'Offre mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Offre $offre)
    {
        $offre->delete();
        return redirect()->route('admin.offres.index')->with('success', 'Offre supprimée avec succès.');
    }
}
