@component('mail::message')
    <h2>Nouvelle demande reçue</h2>
    <p><strong>Offre :</strong> {{ $demande->offre->name }}</p>
    <p><strong>Pays :</strong> {{ $demande->tarification->pays->name }}</p>
    <p><strong>Tarif :</strong> {{ $demande->tarification->libelle }} - {{ $demande->tarification->montant }}
        {{ $demande->tarification->pays->symbole_devise ?? '' }}</p>

    <p><strong>Nom :</strong> {{ $demande->name }}</p>
    <p><strong>Email :</strong> {{ $demande->email }}</p>
    <p><strong>Téléphone :</strong> {{ $demande->phone }}</p>

    <p><strong>Message :</strong> {{ $demande->message }}</p>

    @component('mail::button', ['url' => route('admin.demandes.show', $demande->id)])
        Voir la demande
    @endcomponent
    <hr>
    <p>📌 Merci de traiter cette demande depuis votre espace administrateur.</p>
    {{ config('app.name') }}
@endcomponent


{{-- <x-mail::message>
# Introduction

The body of your message.

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message> --}}
