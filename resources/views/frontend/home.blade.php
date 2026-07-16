@extends('layouts.frontend')

@section('title', __('messages.home'))

@section('content')

<section class="filadeo-hero">
    <div class="container position-relative">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-8">

                <div class="filadeo-flags">
                    <img src="{{ asset('img/drapau_france.png') }}" alt="France">
                    <img src="{{ asset('img/drapeau_ivoir.webp') }}" alt="Côte d'Ivoire">
                </div>

                <h1>{{ __('messages.hero_title') }}</h1>

                <p>{{ __('messages.hero_text') }}</p>

                <div class="filadeo-hero-tags">
                    <span>{{ __('messages.free_exchange') }}</span>
                    <span>{{ __('messages.custom_quote') }}</span>
                    <span>{{ __('messages.custom_support') }}</span>
                </div>

                <a href="{{ route('offres.index') }}" class="btn btn-primary">
                    {{ __('messages.discover_services') }}
                </a>

                <a href="{{ route('contact') }}" class="btn btn-outline-light">
                    {{ __('messages.appointment') }}
                </a>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="section about-filadeo">
    <div class="container">
        <div class="row align-items-center gy-5">

            <div class="col-lg-6">
                <span class="offer-badge">{{ __('messages.who_title') }}</span>

                <h2>{{ __('messages.who_subtitle') }}</h2>

                <p>{{ __('messages.who_text_1') }}</p>

                <p>{{ __('messages.who_text_2') }}</p>

                <a href="{{ route('about') }}" class="btn btn-primary">
                    {{ __('messages.discover_filadeo') }}
                </a>
            </div>

            <div class="col-lg-6">
                <div class="about-card">
                    <div class="about-item">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <h5>{{ __('messages.legal_expertise') }}</h5>
                            <p>{{ __('messages.legal_expertise_text') }}</p>
                        </div>
                    </div>

                    <div class="about-item">
                        <i class="bi bi-laptop"></i>
                        <div>
                            <h5>{{ __('messages.digital_solutions') }}</h5>
                            <p>{{ __('messages.digital_solutions_text') }}</p>
                        </div>
                    </div>

                    <div class="about-item">
                        <i class="bi bi-graph-up-arrow"></i>
                        <div>
                            <h5>{{ __('messages.strategic_development') }}</h5>
                            <p>{{ __('messages.strategic_development_text') }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="section why-filadeo">
    <div class="container">
        <div class="section-title">
            <h2>{{ __('messages.why_title') }}</h2>
            <p>{{ __('messages.why_text') }}</p>
        </div>

        <div class="row g-4">
            @foreach([
                ['icon' => 'bi-shield-check', 'title' => __('messages.expertise'), 'text' => __('messages.expertise_text')],
                ['icon' => 'bi-lightbulb', 'title' => __('messages.innovation'), 'text' => __('messages.innovation_text')],
                ['icon' => 'bi-people', 'title' => __('messages.support'), 'text' => __('messages.support_text')],
                ['icon' => 'bi-globe2', 'title' => __('messages.france_ivory'), 'text' => __('messages.france_ivory_text')],
            ] as $item)
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon"><i class="bi {{ $item['icon'] }}"></i></div>
                        <h4>{{ $item['title'] }}</h4>
                        <p>{{ $item['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-title">
            <h2>{{ __('messages.expertise_title') }}</h2>
            <p>{{ __('messages.expertise_intro') }}</p>
        </div>

        <div class="row gy-4">
            @foreach([
                ['icon' => 'bi-shield-check', 'title' => __('messages.domain_legal')],
                ['icon' => 'bi-mortarboard', 'title' => __('messages.domain_training')],
                ['icon' => 'bi-megaphone', 'title' => __('messages.domain_communication')],
                ['icon' => 'bi-rocket-takeoff', 'title' => __('messages.domain_entrepreneurship')],
                ['icon' => 'bi-graph-up-arrow', 'title' => __('messages.domain_finance')],
                ['icon' => 'bi-laptop', 'title' => __('messages.domain_it')],
            ] as $item)
                <div class="col-lg-4 col-md-6">
                    <div class="expertise-card">
                        <div class="expertise-icon">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </div>

                        <h3>{{ $item['title'] }}</h3>

                        <p>{{ __('messages.domain_text') }}</p>

                        <a href="{{ route('offres.index') }}">
                            {{ __('messages.discover') }} <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>{{ __('messages.popular_offers') }}</h2>
            <p>{{ __('messages.popular_offers_text') }}</p>
        </div>

        <div class="row g-4">
            @forelse($topOffres as $offre)
                <div class="col-lg-4 col-md-6">
                    <div class="expertise-card">
                        <div class="expertise-icon">
                            <i class="bi bi-briefcase"></i>
                        </div>

                        <h3>{{ $offre->name }}</h3>

                        <p>{{ Str::limit(strip_tags($offre->objectif), 120) }}</p>

                        <a href="{{ route('offres.show', $offre->slug) }}">
                            {{ __('messages.discover') }} <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        {{ __('messages.no_offer') }}
                    </div>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('offres.index') }}" class="btn btn-outline-filadeo btn-rounded">
                {{ __('messages.all_offers') }}
            </a>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-title">
            <h2>{{ __('messages.method_title') }}</h2>
            <p>{{ __('messages.method_text') }}</p>
        </div>

        <div class="row gy-4 text-center">
            @foreach([
                __('messages.method_1'),
                __('messages.method_2'),
                __('messages.method_3'),
                __('messages.method_4')
            ] as $index => $step)
                <div class="col-lg-3 col-md-6">
                    <div class="home-card card p-4">
                        <div class="step-number">{{ $index + 1 }}</div>
                        <h5>{{ $step }}</h5>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section testimonials-filadeo">
    <div class="container">

        <div class="section-title">
            <span class="offer-badge">{{ __('messages.testimonials_badge') }}</span>
            <h2>{{ __('messages.testimonials_title') }}</h2>
            <p>{{ __('messages.testimonials_text') }}</p>
        </div>

        @php
            $fakeTestimonials = [
                [
                    'name' => 'Aïcha Koné',
                    'role' => 'Fondatrice - AK Consulting',
                    'message' => __('messages.testimonial_1')
                ],
                [
                    'name' => 'Marc Dupont',
                    'role' => 'Entrepreneur',
                    'message' => __('messages.testimonial_2')
                ],
                [
                    'name' => 'Nadège Kouassi',
                    'role' => 'Responsable Communication',
                    'message' => __('messages.testimonial_3')
                ],
                [
                    'name' => 'Julien Morel',
                    'role' => 'Porteur de projet',
                    'message' => __('messages.testimonial_4')
                ],
            ];
        @endphp

        <div class="row gy-4">
            @foreach($fakeTestimonials as $testimonial)
                <div class="col-lg-3 col-md-6">
                    <div class="testimonial-card">
                        <div class="quote-icon">
                            <i class="bi bi-quote"></i>
                        </div>

                        <div class="testimonial-avatar">
                            {{ mb_substr($testimonial['name'], 0, 1) }}
                        </div>

                        <h4>{{ $testimonial['name'] }}</h4>

                        <p class="testimonial-role">{{ $testimonial['role'] }}</p>

                        <div class="stars">★★★★★</div>

                        <p class="testimonial-message">
                            “{{ $testimonial['message'] }}”
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

<section class="section">
    <div class="container">
        <div class="home-cta">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8">
                    <h3>{{ __('messages.cta_title') }}</h3>
                    <p class="mb-0">{{ __('messages.cta_text') }}</p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('offres.index') }}" class="btn btn-light btn-rounded">
                        {{ __('messages.custom_quote') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection