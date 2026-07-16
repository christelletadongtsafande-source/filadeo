<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Pole;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $poles = Pole::with('section')->latest()->paginate(10);
        return view('backend.poles.index', compact('poles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sections = Section::all();
        return view('backend.poles.create', compact('sections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:poles,name',
            'description' => 'nullable|string',
            'id_section'  => 'required|exists:sections,id',
        ]);

        $validated['slug'] = Str::slug($request->name);

        Pole::create($validated);

        return redirect()->route('admin.poles.index')->with('success', 'Pôle créé avec succès.');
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
    public function edit(Pole $pole)
    {
        $sections = Section::all();
        return view('backend.poles.edit', compact('pole', 'sections'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pole $pole)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:poles,name,' . $pole->id,
            'description' => 'nullable|string',
            'id_section'  => 'required|exists:sections,id',
        ]);

        $validated['slug'] = Str::slug($request->name);

        $pole->update($validated);

        return redirect()->route('admin.poles.index')->with('success', 'Pôle mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pole $pole)
    {
        $pole->delete();

        return redirect()->route('admin.poles.index')->with('success', 'Pôle supprimé avec succès.');
    }
}
