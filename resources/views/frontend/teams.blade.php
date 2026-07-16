@extends('layouts.frontend')
@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Notre équipe</h1>
                        <p class="mb-0">«Le talent fait gagner des matchs, mais le travail d'équipe et l'intelligence font
                            gagner des championnats.»
                            - Michael Jordan</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="current">Notre équipe</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->
    <!-- Team Section -->
    <section id="team" class="team section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Notre équipe</h2>
            <p>Une équipe de jeune compétent, dynamique, performant et expérimenté</p>
        </div><!-- End Section Title -->

        <div class="container">
            <div class="row gy-4">
                @foreach ($equipes as $equipe)
                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="{{ 100 * $loop->iteration }}">
                        <div class="member">
                            <img src="{{ asset('storage/' . $equipe->photo) }}" class="img-fluid" alt="">
                            <h4>{{ $equipe->name }}</h4>
                            <span>{{ $equipe->title }}</span>
                            <div class="social">
                                @if ($equipe->twitter)
                                    <a href="{{ $equipe->twitter }}"><i class="bi bi-twitter-x"></i></a>
                                @endif
                                @if ($equipe->facebook)
                                    <a href="{{ $equipe->facebook }}"><i class="bi bi-facebook"></i></a>
                                @endif
                                @if ($equipe->instagram)
                                    <a href="{{ $equipe->instagram }}"><i class="bi bi-instagram"></i></a>
                                @endif
                                @if ($equipe->linkedin)
                                    <a href="{{ $equipe->linkedin }}"><i class="bi bi-linkedin"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
