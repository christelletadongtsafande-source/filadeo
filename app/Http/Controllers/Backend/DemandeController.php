<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use App\Models\DemandeResponse;
use App\Mail\ReponseDemandeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DemandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $demandes = Demande::with('offre', 'tarification')->latest()->paginate(10);
        return view('backend.demandes.index', compact('demandes'));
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
    public function show(Demande $demande)
    {
        $demande->load('offre','tarification.pays','responses.admin');
        return view('backend.demandes.show', compact('demande'));
    }

    // reply : sauvegarde + envoi mail au demandeur
    public function reply(Request $request, Demande $demande){
        $request->validate(['message'=>'required|string']);
        $response = DemandeResponse::create([
            'id_demande' => $demande->id,
            'message' => $request->message,
            'id_admin' => auth()->id(),
        ]);

        Mail::to($demande->email)->send(new ReponseDemandeMail($demande, $request->reponse));

        // optionnel : marque comme traitée
        $demande->update(['status'=>'TRAITEE']);

        return back()->with('success','Réponse envoyée et enregistrée.');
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
    public function update(Request $request, Demande $demande)
    {
        $request->validate(['status'=>'required|in:EN_ATTENTE,TRAITEE,REJETEE']);
        $demande->update(['status'=>$request->status]);
        return back()->with('success','Statut mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Demande $demande)
    {
        $demande->delete();
        return redirect()->route('admin.demandes.index')->with('success', 'Demande supprimée avec succès.');
    }

    /**
     * Response to the email.
     */
    public function repondre(Request $request, Demande $demande)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        try {
            // Envoi de la réponse par mail
            Mail::to($demande->email)->send(new ReponseDemandeMail($demande, $request->message));
            return redirect()->route('admin.demandes.show', $demande->id)->with('success', 'Réponse envoyée avec succès.');
            
         } catch (\Exception $e) {
            return redirect()->route('admin.demandes.show', $demande->id)->with('error', 'Une erreur est survenue lors de l\'envoi du mail : ' . $e->getMessage());
        }   
    }
}