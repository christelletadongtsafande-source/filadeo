<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sections = Section::latest()->paginate(10);
        return view('backend.sections.index', compact('sections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.sections.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:sections,name',
            'description' => 'nullable|string',
        ]);

        // Générer automatiquement le slug
        $validated['slug'] = Str::slug($request->name);
        Section::create($validated);
        return redirect()->route('admin.sections.index')->with('success', 'Section créée avec succès.');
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
    public function edit(Section $section)
    {
        return view('backend.sections.edit', compact('section'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:sections,name,' . $section->id,
            'description' => 'nullable|string',
        ]);

        // Regénérer le slug si le nom change
        $validated['slug'] = Str::slug($request->name);

        $section->update($validated);

        return redirect()->route('admin.sections.index')->with('success', 'Section mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Section $section)
    {
        $section->delete();

        return redirect()->route('admin.sections.index')->with('success', 'Section supprimée avec succès.');
    }
}
