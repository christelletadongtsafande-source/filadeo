<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Tarification;
use App\Models\Offre;
use App\Models\Pays;
use Illuminate\Http\Request;

class TarificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tarifs = Tarification::with(['offre', 'pays'])->paginate(10);
        return view('backend.tarifications.index', compact('tarifs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $offres = Offre::all();
        $pays = Pays::all();
        return view('backend.tarifications.create', compact('offres', 'pays'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|unique:tarifications',
            'type' => 'required|in:PARTICULIER,ENTREPRISE',
            'id_offre' => 'required|exists:offres,id',
            'id_pays' => 'required|exists:pays,id',
        ]);

        Tarification::create([
            'sequence' => $request->sequence,
            'libelle' => $request->libelle,
            'montant' => $request->montant,
            'type' => $request->type,
            'id_offre' => $request->id_offre,
            'id_pays' => $request->id_pays,
        ]);
        return redirect()->route('admin.tarifications.index')->with('success', 'Tarification ajoutée avec succès.');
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
    public function edit(Tarification $tarification)
    {
        $offres = Offre::all();
        $pays = Pays::all();
        return view('backend.tarifications.edit', compact('tarification', 'offres', 'pays'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tarification $tarification)
    {
        $validated = $request->validate([
            'libelle' => 'required|unique:tarifications,libelle,' . $tarification->id,
            'sequence' => 'required|integer',
            'montant' => 'required',
            'type' => 'required|in:PARTICULIER,ENTREPRISE',
            'id_offre' => 'required|exists:offres,id',
            'id_pays' => 'required|exists:pays,id',
        ]);

        $tarification->update($validated);

        return redirect()->route('admin.tarifications.index')->with('success', 'Tarification mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarification $tarification)
    {
        $tarification->delete();
        return redirect()->route('admin.tarifications.index')->with('success', 'Tarification supprimée avec succès.');
    }
}
