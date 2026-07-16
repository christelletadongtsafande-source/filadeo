@extends('layouts.frontend')

@section('title', 'Accueil')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section accent-background">

        <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-5 justify-content-between">
                <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
                    <h4><span>Des talents uniques</span>
                        <span class="accent"></span>
                    </h4>
                    <p></p>
                </div>
            </div>
        </div>
    </section><!-- /Hero Section -->

    <!-- Offre Section -->
    <section id="services" class="services section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Nos Offres les plus populaires</h2>
        </div><!-- End Section Title -->
        <div class="container">
            <div class="row">
                {{-- @forelse ($offres as offre)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-person-badge fs-3 me-2 text-primary"></i>
                                    <h5 class="card-title mb-0">{{ $offre->name }}</h5>
                                    <p class="text-muted">👀 {{ $offre->views }} vues</p>
                                </div>
                                <p><strong>Objectif :</strong> {!! Str::limit($offre->objectif, 80) !!}</p>
                                <a href="{{ route('offres.show', $offre->slug) }}"
                                    class="d-block mb-2 text-decoration-none">
                                    Afficher les détails
                                </a>
                                <a href="#" class="btn btn-outline-warning btn-sm mt-auto w-100">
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
                @endforelse --}}
            </div>
            <div class="text-center">
                <a class="cta-btn" href="{{ route('offres.index') }}">Voir toutes les offres</a>
            </div>
            {{-- <div class="text-center mt-8">
                <a href="{{ route('services.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                    Voir tous les services
                </a>
            </div> --}}
        </div>
    </section><!-- /Services Section -->

    <!-- Témoignnages Section -->
    <section id="testimonials" class="testimonials section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Témoignnages</h2>
        </div><!-- End Section Title -->
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper init-swiper">
                <script type="application/json" class="swiper-config">
                    {
                    "loop": true,
                    "speed": 600,
                    "autoplay": {
                        "delay": 5000
                    },
                    "slidesPerView": "auto",
                    "pagination": {
                        "el": ".swiper-pagination",
                        "type": "bullets",
                        "clickable": true
                    },
                    "breakpoints": {
                        "320": {
                        "slidesPerView": 1,
                        "spaceBetween": 40
                        },
                        "1200": {
                        "slidesPerView": 3,
                        "spaceBetween": 10
                        }
                    }
                    }
                </script>
                <div class="swiper-wrapper">
                    @if ($testimonials)
                        @foreach ($testimonials as $testimonial)
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img"
                                        alt="">
                                    <h3>{{ $testimonial->author_name }}</h3>
                                    <h4>{{ $testimonial->author_title }}</h4>
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        <i class="bi bi-quote quote-icon-left"></i>
                                        <span>
                                            {!! Str::limit($testimonial->content, 150) !!}
                                        </span>
                                        <i class="bi bi-quote quote-icon-right"></i>
                                    </p>
                                </div>
                            </div><!-- End testimonial item -->
                        @endforeach
                    @else
                        <p>Aucun témoignage disponible pour le moment.</p>
                    @endif
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section><!-- /Testimonials Section -->

    <!-- FAQ -->
    <section id="faq" class="faq section">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="content px-xl-5">
                        <h2><span></span><strong>FAQ</strong></h2></br>
                        <h5>Foire aux Questions</h5>
                        <p>
                            Retrouvez ici une liste de questions fréquemment posées par les usagers et nos réponses à ces
                            questions. Nous vous invitons à prendre le temps de bien les lire.
                        </p>
                    </div>
                </div>
                <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
                    <div class="faq-container">
                        <div class="faq-item faq-active">
                            <h3><span class="num">1.</span> <span>Qu'est-ce que Filadeo Corporate?</span>
                            </h3>
                            <div class="faq-content">
                                <p><strong>Filadeo Corporate est une structure spécialisée dans
                                        l'accompagnement juridique, la formation, la communication digitale,
                                        et le soutien aux entrepreneurs et institutions.</strong></br>
                                    Notre objectif est d'apporter des solutions concrètes et personnalisées pour protéger,
                                    développer et valoriser vos projets en France, en Côte d'Ivoire, et à l'international.
                                </p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->
                        {{-- 2 --}}
                        <div class="faq-item">
                            <h3><span class="num">2.</span> <span>À qui s'adresse Filadeo Corporate ?</span></h3>
                            <div class="faq-content">
                                <p><strong>Nos services s'adressent à :</strong></br>
                                    <strong> - </strong> Entrepreneurs et porteurs de projets</br>
                                    <strong> - </strong> PME, associations et startups</br>
                                    <strong> - </strong> Institutions publiques et organisations internationales</br>
                                    <strong> - </strong> Étudiants, chercheurs et universitaires</br>
                                    <strong> - </strong> Nous adaptons nos offres en fonction du profil et des besoins
                                    spécifiques de chaque
                                    client.</br>
                                </p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->
                        {{-- 3 --}}
                        <div class="faq-item">
                            <h3><span class="num">3.</span> <span>Je ne suis pas en France, puis-je profiter des offres
                                    ?</span></h3>
                            <div class="faq-content">
                                <p><strong>Oui ✅ !</strong></br>
                                    <strong>Filadeo Corporate accompagne des clients en France, Côte d'Ivoire et dans
                                        d'autres pays.</strong></br>
                                    Nos services sont disponibles en présentiel ou à distance (visioconférence, outils
                                    collaboratifs, e-mails).
                                </p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->
                        {{-- 4 --}}
                        <div class="faq-item">
                            <h3><span class="num">4.</span> <span>Filadeo Corporate travaille-t-il avec des avocats
                                    ?</span></h3>
                            <div class="faq-content">
                                <p>Nous ne sommes pas un cabinet d'avocats ⚖️.</br>
                                    <strong>Filadeo Corporate est une structure d'accompagnement juridique et
                                        stratégique.</strong></br>
                                    Nous travaillons en collaboration avec des experts et, si nécessaire, orientons nos
                                    clients vers des avocats partenaires pour les procédures nécessitant une représentation
                                    en justice.
                                </p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->
                        {{-- 5 --}}
                        <div class="faq-item">
                            <h3><span class="num">5.</span> <span>Quelles sont les expertises de Filadeo Corporate
                                    ?</span></h3>
                            <div class="faq-content">
                                <p><strong>Nos principaux pôles d'expertise sont :</strong></br>
                                    <strong> - </strong>Droit & Conformité (numérique, consommation, RGPD, audit
                                    juridique)</br>
                                    <strong> - </strong> Formation & Soutien académique</br>
                                    <strong> - </strong> Communication & Marketing digital</br>
                                    <strong> - </strong> Entrepreneuriat & Innovation</br>
                                    <strong> - </strong> Financement & Structuration de projet</br>
                                    <strong> - </strong> Photographie professionnelle</br>
                                    <strong> - </strong> IT & Conception digitale (sites internet, applications, solutions
                                    digitales)</br>
                                </p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->
                        {{-- 6 --}}
                        <div class="faq-item">
                            <h3><span class="num">6.</span> <span>Proposez-vous un accompagnement ponctuel ou à long
                                    terme ?</span></h3>
                            <div class="faq-content">
                                <p><strong>Oui ✅ !</strong></br>
                                    Filadeo Corporate s'adapte à vos besoins :</br>
                                    <strong>Accompagnement ponctuel :</strong> pour une mission ciblée (audit, rédaction,
                                    formation, atelier, etc.)</br>
                                    <strong>Accompagnement à long terme :</strong> pour un suivi global (conformité,
                                    stratégie, développement de projet, communication digitale, etc.)</br>
                                </p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->
                        {{-- 7 --}}
                        <div class="faq-item">
                            <h3><span class="num">7.</span> <span>Quels sont vos tarifs ?</span></h3>
                            <div class="faq-content">
                                <p><strong>Les tarifs sont affichés sur le site selon la nature des services.</strong></br>
                                    Ils varient en fonction :</br>
                                    <strong> - </strong> du taux horaire applicable et</br>
                                    <strong> - </strong> de la durée de l'accompagnement (ponctuel ou récurrent).</br>
                                    <strong>Un devis personnalisé est toujours proposé avant le démarrage d'une
                                        mission.</strong>
                                </p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->
                    </div>
                </div>
            </div>
        </div>
    </section><!-- /Faq Section -->

    <!-- Recent Posts Section -->
    {{-- <section id="recent-posts" class="recent-posts section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Recent Blog Posts</h2>
            <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
        </div><!-- End Section Title -->
        <div class="container">
            <div class="row gy-4">
                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <article>
                        <div class="post-img">
                            <img src="{{ asset('img/blog/blog-1.jpg') }}" alt="" class="img-fluid">
                        </div>
                        <p class="post-category">Politics</p>
                        <h2 class="title">
                            <a href="blog-details.blade.php">Dolorum optio tempore voluptas dignissimos</a>
                        </h2>
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('img/blog/blog-author.jpg') }}" alt=""
                                class="img-fluid post-author-img flex-shrink-0">
                            <div class="post-meta">
                                <p class="post-author">Maria Doe</p>
                                <p class="post-date">
                                    <time datetime="2022-01-01">Jan 1, 2022</time>
                                </p>
                            </div>
                        </div>

                    </article>
                </div><!-- End post list item -->

                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <article>
                        <div class="post-img">
                            <img src="{{ asset('img/blog/blog-2.jpg') }}" alt="" class="img-fluid">
                        </div>
                        <p class="post-category">Sports</p>
                        <h2 class="title">
                            <a href="blog-details.html">Nisi magni odit consequatur autem nulla dolorem</a>
                        </h2>
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('img/blog/blog-author-2.jpg') }}" alt=""
                                class="img-fluid post-author-img flex-shrink-0">
                            <div class="post-meta">
                                <p class="post-author">Allisa Mayer</p>
                                <p class="post-date">
                                    <time datetime="2022-01-01">Jun 5, 2022</time>
                                </p>
                            </div>
                        </div>

                    </article>
                </div><!-- End post list item -->

                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <article>

                        <div class="post-img">
                            <img src="{{ asset('img/blog/blog-3.jpg') }}" alt="" class="img-fluid">
                        </div>

                        <p class="post-category">Entertainment</p>

                        <h2 class="title">
                            <a href="blog-details.html">Possimus soluta ut id suscipit ea ut in quo quia et soluta</a>
                        </h2>

                        <div class="d-flex align-items-center">
                            <img src="{{ asset('img/blog/blog-author-3.jpg') }}" alt=""
                                class="img-fluid post-author-img flex-shrink-0">
                            <div class="post-meta">
                                <p class="post-author">Mark Dower</p>
                                <p class="post-date">
                                    <time datetime="2022-01-01">Jun 22, 2022</time>
                                </p>
                            </div>
                        </div>
                    </article>
                </div><!-- End post list item -->
            </div><!-- End recent posts list -->
        </div>
    </section><!-- /Recent Posts Section --> --}}

    <!-- Contact Section -->
    <section id="contact" class="contact section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Contact</h2>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gx-lg-0 gy-4">
                <div class="col-lg-4">
                    <div class="info-container d-flex flex-column align-items-center justify-content-center">
                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                            <i class="bi bi-geo-alt flex-shrink-0"></i>
                            <div>
                                <h3>Address</h3>
                                <p>France</p>
                            </div>
                        </div><!-- End Info Item -->

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                            <i class="bi bi-telephone flex-shrink-0"></i>
                            <div>
                                <h3>Appel & WhatsApp</h3>
                                <p>+336666666666</p>
                            </div>
                        </div><!-- End Info Item -->

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                            <i class="bi bi-envelope flex-shrink-0"></i>
                            <div>
                                <h3>Email</h3>
                                <p>contact@filadeocorporate.com</p>
                            </div>
                        </div><!-- End Info Item -->

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="500">
                            <i class="bi bi-clock flex-shrink-0"></i>
                            <div>
                                <h3>Heure d'ouverture:</h3>
                                <p>Lundi-Vendredi: 08AM - 5PM</p>
                            </div>
                        </div><!-- End Info Item -->
                    </div>
                </div>

                <div class="col-lg-8">
                    <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade"
                        data-aos-delay="100">
                        <div class="row gy-4">
                            {{-- Nom --}}
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Votre nom"
                                    required="">
                            </div>
                            {{-- Prenom --}}
                            <div class="col-md-6">
                                <input type="text" name="firstname" class="form-control"
                                    placeholder="Votre prénom(s)" required="">
                            </div>
                            {{-- Email --}}
                            <div class="col-md-6 ">
                                <input type="email" class="form-control" name="email" placeholder="Votre Email"
                                    required="">
                            </div>
                            {{-- Numéro de téléphone --}}
                            <div class="col-md-6 ">
                                <input type="phone" class="form-control" name="phone"
                                    placeholder="Numéro ayant WhatsApp" required="">
                            </div>
                            {{-- Pays de résidence --}}
                            <div class="col-md-12">
                                <input type="text" class="form-control" name="pays" placeholder="France"
                                    required="">
                            </div>
                            {{-- Sujet --}}
                            <div class="col-md-12">
                                <input type="text" class="form-control" name="subject" placeholder="Sujet"
                                    required="">
                            </div>
                            {{-- Message --}}
                            <div class="col-md-12">
                                <textarea class="form-control" name="message" rows="8" placeholder="Message" required=""></textarea>
                            </div>
                            <div class="col-md-12 text-center">
                                <div class="loading">Loading</div>
                                <div class="error-message"></div>
                                <div class="sent-message">Votre message a été envoyé. Merci</div>
                                <button type="submit">Envoyer</button>
                            </div>
                        </div>
                    </form>
                </div><!-- End Contact Form -->
            </div>
        </div>
    </section><!-- /Contact Section -->
@endsection

{{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Tableau de textes à afficher
            let texts = [
                "Des talents uniques, une plateforme pour les relever.",
                "Des services rapides et fiables ⚡",
                "Votre satisfaction, notre priorité ❤️",
                "Explorez toutes nos fonctionnalités 🌍"
            ];

            let index = 0;
            let textElement = document.getElementById("dynamic-text");

            setInterval(() => {
                index = (index + 1) % texts.length; // revient à 0 après le dernier
                textElement.textContent = texts[index];
            }, 2000); // 2000ms = 2 secondes
        });
    </script> --}}
