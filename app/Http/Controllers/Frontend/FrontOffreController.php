<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Offre;
use App\Models\Pole;
use App\Models\Section;
use App\Models\Pays;
use Illuminate\Http\Request;

class FrontOffreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $pays = Pays::all();  // Récupère tous les pays
        $sections = Section::all();  // Récupère toutes les sections
        $poles = Pole::all();  // Récupère tous les pôles
        // Récupère les offres en fonction des filtres si présents
        $offres = Offre::query();

        // Recherche par nom d'offre
        if ($request->filled('search')) {
            $offres->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Appliquer le filtre par pays via la relation Tarification
        if ($request->has('pays') && $request->input('pays') != '') {
            $offres->whereHas('tarifications', function ($query) use ($request) {
                $query->where('id_pays', $request->input('pays'));
            });
        }

        // Appliquer le filtre par section, si présent
        if ($request->has('section') && $request->input('section') != '') {
            $offres->whereHas('tarifications', function ($query) use ($request) {
                $query->whereHas('offre.pole', function ($query) use ($request) {
                    $query->where('id_section', $request->input('section'));
                });
            });
        }

        // Appliquer le filtre par pôle, si présent
        if ($request->has('pole') && $request->input('pole') != '') {
            $offres->whereHas('tarifications', function ($query) use ($request) {
                $query->where('id_pole', $request->input('pole'));
            });
        }

        $offres = $offres->get();  // Applique les filtres et récupère les résultats
        // Vérifie si aucun résultat n'a été trouvé
        $noResults = $offres->isEmpty(); // True si aucune offre n'est trouvée

        return view('frontend.offres.index', compact('offres', 'pays', 'sections', 'poles', 'noResults'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $offre = Offre::where('slug', $slug)
            ->with(['tarifications.pays', 'pole'])
            ->firstOrFail();

        // Incrémenter le compteur de vues
        $offre->increment('views');

        return view('frontend.offres.show', compact('offre'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
