@extends('layouts.frontend')

@section('title', __('messages.offers_title'))

@section('content')

@php
    $offreIcon = function ($name) {
        $name = strtolower($name);

        if (str_contains($name, 'juridique') || str_contains($name, 'rgpd')) {
            return 'bi-shield-check';
        }

        if (str_contains($name, 'site') || str_contains($name, 'web')) {
            return 'bi-laptop';
        }

        if (str_contains($name, 'mobile') || str_contains($name, 'application')) {
            return 'bi-phone';
        }

        if (str_contains($name, 'design') || str_contains($name, 'ui')) {
            return 'bi-palette';
        }

        if (str_contains($name, 'photo')) {
            return 'bi-camera';
        }

        if (str_contains($name, 'formation') || str_contains($name, 'académique')) {
            return 'bi-mortarboard';
        }

        if (str_contains($name, 'financement') || str_contains($name, 'business')) {
            return 'bi-graph-up-arrow';
        }

        return 'bi-briefcase';
    };
@endphp

<section class="section" style="padding-top:160px; background:#FAFAFA;">
    <div class="container">

        <div class="section-title">
            <span class="offer-badge">
                {{ __('messages.catalogue') }}
            </span>

            <h2>
                {{ __('messages.offers_title') }}
            </h2>

            <p>
                {{ __('messages.offers_intro') }}
            </p>
        </div>

        <form
            method="GET"
            action="{{ route('offres.index') }}"
            class="card p-4 mb-5"
        >
            <div class="row g-3 align-items-end">

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">
                        {{ __('messages.search') }}
                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="{{ __('messages.search_placeholder') }}"
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">
                        {{ __('messages.country') }}
                    </label>

                    <select name="pays" class="form-select">
                        <option value="">
                            {{ __('messages.all_countries') }}
                        </option>

                        @foreach ($pays as $pay)
                            <option
                                value="{{ $pay->id }}"
                                {{ request('pays') == $pay->id ? 'selected' : '' }}
                            >
                                {{ $pay->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">
                        {{ __('messages.section') }}
                    </label>

                    <select name="section" class="form-select">
                        <option value="">
                            {{ __('messages.all_sections') }}
                        </option>

                        @foreach ($sections as $section)
                            <option
                                value="{{ $section->id }}"
                                {{ request('section') == $section->id ? 'selected' : '' }}
                            >
                                {{ $section->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">
                        {{ __('messages.pole') }}
                    </label>

                    <select name="pole" class="form-select">
                        <option value="">
                            {{ __('messages.all_poles') }}
                        </option>

                        @foreach ($poles as $pole)
                            <option
                                value="{{ $pole->id }}"
                                {{ request('pole') == $pole->id ? 'selected' : '' }}
                            >
                                {{ $pole->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2 mt-3">

                    <button type="submit" class="btn btn-primary">
                        {{ __('messages.filter_offers') }}
                    </button>

                    <a
                        href="{{ route('offres.index') }}"
                        class="btn btn-outline-primary"
                    >
                        {{ __('messages.reset') }}
                    </a>

                </div>
            </div>
        </form>

        @if ($noResults)

            <div class="alert alert-warning">
                {{ __('messages.no_result') }}
            </div>

        @else

            <div class="row gy-4">

                @foreach ($offres as $offre)

                    @php
                        $tarifMin = null;

                        if ($offre->tarifications->count()) {
                            $tarifMin = $offre->tarifications
                                ->filter(function ($tarif) {
                                    return (float) strip_tags($tarif->montant) > 0;
                                })
                                ->sortBy(function ($tarif) {
                                    return (float) strip_tags($tarif->montant);
                                })
                                ->first();
                        }
                    @endphp

                    <div class="col-lg-4 col-md-6">

                        <div class="offer-card d-flex flex-column">

                            <div class="icon-box">
                                <i class="bi {{ $offreIcon($offre->name) }}"></i>
                            </div>

                            <span class="offer-badge">
                                {{ $offre->pole->name ?? __('messages.pole_not_specified') }}
                            </span>

                            <h4 class="mb-3">
                                {{ $offre->name }}
                            </h4>

                            <p class="text-muted">
                                {{ \Illuminate\Support\Str::limit(
                                    strip_tags($offre->objectif),
                                    135
                                ) }}
                            </p>

                            <div class="mt-auto">

                                @if ($tarifMin)

                                    <p class="price-text mb-1">
                                        {{ __('messages.starting_from') }}

                                        {{ strip_tags($tarifMin->montant) }}

                                        {{ $tarifMin->pays->symbole_devise ?? '' }}
                                    </p>

                                @else

                                    <p class="price-text mb-1">
                                        {{ __('messages.on_quote') }}
                                    </p>

                                @endif

                                <p class="small text-muted mb-3">
                                    {{ __('messages.first_exchange_free') }}
                                </p>

                                <a
                                    href="{{ route('offres.show', $offre->slug) }}"
                                    class="btn btn-primary w-100 mb-2"
                                >
                                    {{ __('messages.view_details') }}
                                </a>

                                <a
                                    href="{{ route('demandes.create', $offre->id) }}"
                                    class="btn btn-outline-primary w-100"
                                >
                                    {{ __('messages.request_quote') }}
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