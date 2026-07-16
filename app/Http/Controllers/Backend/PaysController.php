<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Pays;
use Illuminate\Http\Request;

class PaysController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pays = Pays::orderBy('name')->paginate(10);
        return view('backend.pays.index', compact('pays'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pays.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255|unique:pays,name',
            'iso_code'       => 'required|string|max:10|unique:pays,iso_code',
            'nom_devise'     => 'required|string|max:100',
            'symbole_devise' => 'required|string|max:5',
            'code_devise'    => 'required|string|max:10',
        ]);

        Pays::create($validated);

        return redirect()->route('admin.pays.index')->with('success', 'Pays ajoutée avec succès.');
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
    public function edit(Pays $country)
    {
        return view('backend.pays.edit', compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pays $country)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255|unique:pays,name,' . $country->id,
            'iso_code'       => 'required|string|max:10|unique:pays,iso_code,' . $country->id,
            'nom_devise'     => 'required|string|max:100',
            'symbole_devise' => 'required|string|max:5',
            'code_devise'    => 'required|string|max:10',
        ]);

        $country->update($validated);
        return redirect()->route('admin.pays.index')->with('success', 'Pays mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pays $country)
    {
        $country->delete();
        return redirect()->route('admin.pays.index')->with('success', 'Pays supprimé avec succès.');
    }
}
