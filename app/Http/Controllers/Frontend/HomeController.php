<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Equipe;
use App\Models\Offre;
use App\Models\Pays;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // On récupère la première ligne de la table (car c'est une configuration unique)
        $siteSetting = SiteSetting::first();
        $testimonials = Testimonial::all();
        $equipes = Equipe::all();

        $paysId = session('pays_id');
        // Les 8 plus consultés
        $topOffres = Offre::with('pole.section')
            ->where('published', true)
            ->orderByDesc('views') // ou 'demandes'
            ->take(4)
            ->get();
        //dd($siteSetting, $testimonials, $countryId, $services);
        return view('frontend.home', compact(
            'topOffres', 
            'testimonials',
            'equipes'
        ));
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
    public function show(string $id)
    {
        //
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
