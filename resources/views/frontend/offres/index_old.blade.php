@extends('layouts.layout')
@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Offre</h1>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="current">Offres</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Nos offres</h2>
        <p>Nous avons des offres pour les particuliers comme pour les entreprises dans divers domaines</p>
    </div><!-- End Section Title -->
    <div class="container-fluid">
        <div class="row">
            {{-- Manu gauche : Sections --}}
            <div class="col-md-3">
                <h5 class="mb-3">Toutes les offres</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="{{ route('offres.index') }}"
                            class="text-decoration-none {{ request('section') ? '' : 'fw-bold text-primary' }}">
                            Toutes les offres
                        </a>
                    </li>
                    @foreach ($sections as $section)
                        <li class="mb-2">
                            <a href="{{ route('offres.index', ['section' => $section->id]) }}"
                                class="text-decoration-none {{ request('section') == $section->id ? 'fw-bold text-primary' : '' }}">
                                {{ $section->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <!-- Liste des Offres -->
            <div class="col-md-9">
                <h4 class="mb-4">Toutes les offres</h4>
                <div class="row">
                    @forelse ($offres as offre)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="bi bi-person-badge fs-3 me-2 text-primary"></i>
                                        <h6 class="card-title mb-0">{{ $offre->name }}</h6>
                                    </div>
                                    {{-- Revenir en arrière si erreur dans l'affichage --}}
                                    <div class="card-text text-muted mb-3">
                                        {!! \App\Helpers\HtmlHelper::limitHtml($offre->objectif, 120) !!}
                                    </div>
                                    <a href="{{ route('offres.show', $offre->slug) }}"
                                        class="d-block mb-2 text-decoration-none">
                                        Afficher les détails
                                    </a>
                                    <a href="{{ route('demandes.create', ['offre' => $offre->id]) }}"
                                        class="btn btn-primary">
                                        Faire une demande
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info">
                                Aucune offre disponible pour le moment.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
            {{-- <div class="row gy-4">
            {{ $service->links() }}
        </div> --}}
        </div>
    @endsection
