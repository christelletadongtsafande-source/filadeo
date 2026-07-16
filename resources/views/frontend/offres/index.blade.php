@extends('layouts.frontend')

@section('content')
@php
    function offreIcon($name) {
        $name = strtolower($name);

        if (str_contains($name, 'juridique') || str_contains($name, 'rgpd')) return 'bi-shield-check';
        if (str_contains($name, 'site') || str_contains($name, 'web')) return 'bi-laptop';
        if (str_contains($name, 'mobile') || str_contains($name, 'application')) return 'bi-phone';
        if (str_contains($name, 'design') || str_contains($name, 'ui')) return 'bi-palette';
        if (str_contains($name, 'photo')) return 'bi-camera';
        if (str_contains($name, 'formation') || str_contains($name, 'académique')) return 'bi-mortarboard';
        if (str_contains($name, 'financement') || str_contains($name, 'business')) return 'bi-graph-up-arrow';

        return 'bi-briefcase';
    }
@endphp

<section class="section" style="padding-top:160px; background:#FAFAFA;">
    <div class="container">

        <div class="section-title">
            <span class="offer-badge">Catalogue Filadeo</span>
            <h2>Nos offres</h2>
            <p>
                Découvrez nos accompagnements juridiques, digitaux, stratégiques et professionnels.
                Premier échange gratuit et devis personnalisé.
            </p>
        </div>

        <form method="GET" action="{{ route('offres.index') }}" class="card p-4 mb-5">
            <div class="row g-3 align-items-end">

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Recherche</label>
                    <input type="text" name="search" class="form-control"
                        placeholder="Nom de l'offre..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Pays</label>
                    <select name="pays" class="form-control">
                        <option value="">Tous les pays</option>
                        @foreach ($pays as $pay)
                            <option value="{{ $pay->id }}" {{ request('pays') == $pay->id ? 'selected' : '' }}>
                                {{ $pay->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Section</label>
                    <select name="section" class="form-control">
                        <option value="">Toutes les sections</option>
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" {{ request('section') == $section->id ? 'selected' : '' }}>
                                {{ $section->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Pôle</label>
                    <select name="pole" class="form-control">
                        <option value="">Tous les pôles</option>
                        @foreach ($poles as $pole)
                            <option value="{{ $pole->id }}" {{ request('pole') == $pole->id ? 'selected' : '' }}>
                                {{ $pole->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        Filtrer les offres
                    </button>

                    <a href="{{ route('offres.index') }}" class="btn btn-outline-primary">
                        Réinitialiser
                    </a>
                </div>

            </div>
        </form>

        @if ($noResults)
            <div class="alert alert-warning">
                Aucun résultat trouvé pour ces critères.
            </div>
        @else
            <div class="row gy-4">
                @foreach ($offres as $offre)
                    @php
                        $tarifMin = null;

                        if ($offre->tarifications->count()) {
                            $tarifMin = $offre->tarifications
                                ->filter(fn($tarif) => (float) strip_tags($tarif->montant) > 0)
                                ->sortBy(fn($tarif) => (float) strip_tags($tarif->montant))
                                ->first();
                        }
                    @endphp

                    <div class="col-lg-4 col-md-6">
                        <div class="offer-card d-flex flex-column">

                            <div class="icon-box">
                                <i class="bi {{ offreIcon($offre->name) }}"></i>
                            </div>

                            <span class="offer-badge">
                                {{ $offre->pole->name ?? 'Pôle non précisé' }}
                            </span>

                            <h4 class="mb-3">
                                {{ $offre->name }}
                            </h4>

                            <p class="text-muted">
                                {{ Str::limit(strip_tags($offre->objectif), 135) }}
                            </p>

                            <div class="mt-auto">
                                @if($tarifMin)
                                    <p class="price-text mb-1">
                                        À partir de {{ strip_tags($tarifMin->montant) }} {{ $tarifMin->pays->symbole_devise }}
                                    </p>
                                @else
                                    <p class="price-text mb-1">
                                        Sur devis
                                    </p>
                                @endif

                                <p class="small text-muted mb-3">
                                    Premier échange gratuit
                                </p>

                                <a href="{{ route('offres.show', $offre->slug) }}" class="btn btn-primary w-100 mb-2">
                                    Découvrir
                                </a>

                                <a href="{{ route('demandes.create', $offre->id) }}" class="btn btn-outline-primary w-100">
                                    Demander un devis
                                </a>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>
@endsection