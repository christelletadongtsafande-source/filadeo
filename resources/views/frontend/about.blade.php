@extends('layouts.frontend')
@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>A propos</h1>
                        <p class="mb-0"></p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="current">A propos</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->
    <!-- About Section -->
    <section id="about" class="about section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>A propos de nous<br></h2>
            <p>« Une entreprise ne grandit pas en cherchant des clients pour ses produits, mais en créant des produits pour
                ses clients. » - Seth Godin</p>
        </div><!-- End Section Title -->

        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <h3>Vision</h3>
                    {{-- <img src="{{ asset('assets/img/about.jpg') }}" class="img-fluid rounded-4 mb-4" alt=""> --}}
                    <p>
                        Être un catalyseur de transformation professionnelle, juridique et d’affaires, en mobilisant les
                        talents uniques de chacun de nos partenaires, afin de servir avec intégrité, espérance et justice
                        les besoins des parties prenantes qui nous font confiance.
                    </p>
                    <p>
                        Filadeo Corporate repose sur une vision où chaque individu est porteur de talents et de dons qu'il
                        peut mettre au service de la société. Nous valorisons l'humain avant tout et adoptons un modèle de
                        management collaboratif basé sur la coopération et la solidarité. Notre ambition est de créer une
                        entreprise où chaque expertise et talent est reconnu et mis en action pour répondre aux besoins du
                        monde, avec une approche centrée sur l'équité, la justice sociale et la mixité
                    </p>
                    {{-- <p>
                        Nous proposons également un service de rédaction législative destiné aux organisations
                        internationales et aux gouvernements, avec une expertise particulière en droit de
                        l'alimentation. Ce service vise à accompagner les institutions dans la conception et la mise en
                        œuvre de cadres juridiques adaptés aux enjeux contemporains.
                    </p> --}}
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
                    <div class="content ps-0 ps-lg-5">
                        <h3>Valeurs</h3>
                        {{-- <p class="fst-italic">
                            Une entreprise ne grandit pas en cherchant des clients pour ses produits, mais en créant des
                            produits pour ses clients
                        </p> --}}
                        <ul>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span><strong>Humanité et Solidarité</strong> : L'humain est au cœur de nos actions</span>
                            </li>
                            <li><i class="bi bi-check-circle-fill"></i> <span><strong>Équité et Justice
                                        sociale</strong> : Nous veillons à offrir un accès équitable aux opportunités</span>
                            </li>
                            <li><i class="bi bi-check-circle-fill"></i> <span><strong>Management collaboratif et
                                        coopération</strong> : Nous croyons en la force du collectif et de l'intelligence
                                    partagée</span></li>
                            <li><i class="bi bi-check-circle-fill"></i> <span><strong>Innovation et
                                        Excellence</strong> : Nous encourageons la créativité et la recherche de solutions
                                    optimales</span></li>
                            <li><i class="bi bi-check-circle-fill"></i> <span><strong>Engagement et
                                        Responsabilité</strong> : Nos actions sont guidées par des principes </span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row gy-4">
                <h3>
                    <center>Mission</center>
                </h3>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <p>
                        Filadeo Corporate se positionne comme un acteur en conseil en gestion et en stratégie, tout en
                        intégrant une forte dimension humaine et éthique. Nos services s'adressent aux consommateurs,
                        étudiants, entrepreneurs et PME, afin de les accompagner dans leur développement et leur
                        réussite.
                    </p>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
                    <p>
                        Nous proposons également un service de rédaction législative destiné aux organisations
                        internationales et aux gouvernements, avec une expertise particulière en droit de
                        l'alimentation. Ce service vise à accompagner les institutions dans la conception et la mise en
                        œuvre de cadres juridiques adaptés aux enjeux contemporains.
                    </p>
                </div>

            </div>
        </div>
    </section><!-- /About Section -->
@endsection
