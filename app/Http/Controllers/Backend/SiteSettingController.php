<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = SiteSetting::first(); // On suppose qu'il y a qu'une seule ligne
        return view('backend.site-settings.index', compact('setting'));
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
        $validated = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'slogan' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone1' => 'nullable|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|url',
            'youtube' => 'nullable|url',
            'heureOuverture' => 'nullable|string|max:255',
        ]);

        $setting = SiteSetting::first();

        // Gérer le logo (upload)
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
            $validated['logo'] = $logoPath;
        }

        if ($setting) {
            $setting->update($validated);
        } else {
            SiteSetting::create($validated);
        }

        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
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
    public function edit()
    {
        $setting = SiteSetting::first(); // Une seule ligne
        return view('backend.site-settings.edit', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        // ✅ Étape 1 : Validation des champs
        $validated = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone1' => 'nullable|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'heureOuverture' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,bmp|max:2048',
        ]);

        //Récupérer le premier enregistrement Setting
        $setting = SiteSetting::firstOrFail();

        // Gestion du logo (upload) => Si une image a été envoyée
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            // Sauvegarde dans /public/uploads/settings/
            $file->move(public_path('uploads/settings'), $filename);
            // Enregistre le chemin dans la BDD
            $validated['logo'] = 'uploads/settings/' . $filename;
        }
        //Mise à jour en base
        $setting->update($validated);
        //Retour avec message de succès
        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
