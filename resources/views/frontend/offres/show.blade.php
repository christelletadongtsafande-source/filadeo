@extends('layouts.frontend')

@section('content')

@php
    $tarifMin = null;

    if ($offre->tarifications->count()) {
        $tarifMin = $offre->tarifications
            ->filter(fn($tarif) => (float) strip_tags($tarif->montant) > 0)
            ->sortBy(fn($tarif) => (float) strip_tags($tarif->montant))
            ->first();
    }
@endphp

<section class="section" style="padding-top:160px;background:#FAFAFA;">

<div class="container">

<div class="mb-4">
    <a href="{{ route('offres.index') }}"
       class="text-decoration-none"
       style="color:#76A336;">

        ← Retour aux offres

    </a>
</div>

<div class="row gy-4 align-items-start">

<div class="col-lg-8">

<div class="card p-4">

<span class="offer-badge">

{{ $offre->pole->name ?? 'Pôle non précisé' }}

</span>

<h1 class="mb-3">

{{ $offre->name }}

</h1>

<div class="mb-4">

<h5>Objectif</h5>

<div>

{!! $offre->objectif !!}

</div>

</div>

<div class="card p-4 mt-4" style="background:#EEF6E5;border:none;">

<h4 class="mb-3">

Tarification & accompagnement

</h4>

@if($tarifMin)

<h2 style="color:#76A336;">

À partir de

{{ strip_tags($tarifMin->montant) }}

{{ $tarifMin->pays->symbole_devise }}

</h2>

@else

<h2 style="color:#76A336;">

Sur devis personnalisé

</h2>

@endif

<p class="mt-3">

Chaque projet étant unique, nous adaptons notre accompagnement
à votre situation afin de vous proposer la solution la plus adaptée.

</p>

<ul class="mb-4">

<li>✔ Premier échange gratuit</li>

<li>✔ Devis personnalisé gratuit</li>

<li>✔ Accompagnement sur mesure</li>

<li>✔ Conseils personnalisés</li>

</ul>

<a href="{{ route('demandes.create',$offre->id) }}"
class="btn btn-primary">

Demander un devis

</a>

</div>

<p class="mt-4 text-muted">

Consultations :

{{ $offre->views }}

</p>

</div>

</div>

<div class="col-lg-4">

<div class="service-box">

<h4>

<i class="bi bi-check-circle-fill"></i>

Services inclus

</h4>

<div class="scroll-content">

{!! $offre->services_inclus !!}

</div>

</div>

<div class="service-box mt-4">

<h4>

<i class="bi bi-people-fill"></i>

Public concerné

</h4>

<div class="scroll-content">

{!! $offre->cible !!}

</div>

</div>

<div class="contact-card mt-4">

<div class="contact-avatar">

<i class="bi bi-headset"></i>

</div>

<h4>

Un conseiller à votre écoute

</h4>

<p>

Notre équipe répond à toutes vos questions et vous accompagne
dans le choix de la solution la plus adaptée.

</p>

<div class="contact-info">

<div>

<i class="bi bi-check-circle-fill"></i>

Premier échange gratuit

</div>

<div>

<i class="bi bi-clock-fill"></i>

Réponse rapide

</div>

<div>

<i class="bi bi-shield-lock-fill"></i>

Échanges confidentiels

</div>

</div>

<a href="tel:+33777915962"
class="btn btn-primary w-100 mt-4">

<i class="bi bi-telephone-fill"></i>

Appeler un conseiller

</a>

<a href="https://wa.me/33777915962"
target="_blank"
rel="noopener noreferrer"
class="btn btn-success w-100 mt-3">

<i class="bi bi-whatsapp"></i>

WhatsApp

</a>

</div>

</div>

</div>

</div>

</section>

@endsection