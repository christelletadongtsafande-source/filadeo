<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use App\Models\Offre;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    /**
     * Affiche le formulaire de demande
     */
    public function create($offre)
    {
        $offre = Offre::findOrFail($offre);

        return view('frontend.demandes.create', compact('offre'));
    }

    /**
     * Enregistre la demande
     */
   public function store(Request $request)
    {
        $request->validate([
            'id_offre' => 'required|exists:offres,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string',
        ]);

        $offre = Offre::with('tarifications')->findOrFail($request->id_offre);

        $tarification = $offre->tarifications->first();

        if (!$tarification) {
            return back()
                ->withInput()
                ->with('error', 'Cette offre n’a pas encore de tarification. Veuillez contacter l’administrateur.');
        }

        Demande::create([
            'id_offre' => $offre->id,
            'id_tarification' => $tarification->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'status' => 'EN_ATTENTE',
        ]);

        return redirect()
            ->route('offres.show', $offre->slug)
            ->with('success', 'Votre demande a été envoyée avec succès. Nous vous recontacterons très rapidement.');
    }
}