@extends('layouts.frontend')

@section('content')
<div class="page-title">
    <div class="heading">
        <div class="container">
            <div class="row d-flex justify-content-center text-center">
                <div class="col-lg-8">
                    <h1>Demander des informations</h1>
                </div>
            </div>
        </div>
    </div>

    <nav class="breadcrumbs">
        <div class="container">
            <ol>
                <li><a href="{{ route('home') }}">Accueil</a></li>
                <li><a href="{{ route('offres.show', $offre->slug) }}">Offre</a></li>
                <li class="current">Demande</li>
            </ol>
        </div>
    </nav>
</div>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-8">
                <div class="card shadow-sm border-0 p-4">

                    <h2 class="mb-3">{{ $offre->name }}</h2>

                    <p class="text-muted">
                        Décrivez votre besoin. Notre équipe vous recontactera afin de vous proposer
                        un accompagnement adapté et un devis personnalisé.
                    </p>

                    <div class="alert alert-success">
                        Premier échange gratuit — Devis personnalisé gratuit — Réponse rapide.
                    </div>

                    <form action="{{ route('demandes.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="id_offre" value="{{ $offre->id }}">
                        

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet *</label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ old('name') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse email *</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="text" id="phone" name="phone" class="form-control"
                                value="{{ old('phone') }}">
                        </div>

                        <div class="mb-4">
                            <label for="message" class="form-label">Votre besoin *</label>
                            <textarea id="message" name="message" class="form-control" rows="5"
                                placeholder="Expliquez brièvement votre projet ou votre demande..."
                                required>{{ old('message') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Envoyer ma demande
                            </button>

                            <a href="{{ route('offres.show', $offre->slug) }}" class="btn btn-secondary">
                                Retour à l'offre
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</section>
@endsection