<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

@php
    $settings = \App\Models\SiteSetting::first();
@endphp

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>@yield('title', $settings->site_name ?? 'Filadeo Corporate')</title>

    <meta name="description" content="Filadeo Corporate accompagne les entrepreneurs, entreprises et institutions en France et en Côte d’Ivoire.">
    <meta name="keywords" content="Filadeo, conseil, juridique, digital, entrepreneuriat, France, Côte d'Ivoire">

    <link href="/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/vendor/aos/aos.css" rel="stylesheet">
    <link href="/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <link href="/css/main.css" rel="stylesheet">
    <link href="/css/filadeo.css" rel="stylesheet">
    <style>
        .filadeo-cta-bar {
            background: #0B6B63;
            color: white;
            padding: 35px 0;
        }

        .filadeo-cta-bar .btn {
            border-radius: 30px;
            padding: 10px 25px;
        }

        .footer {
            background: #0B6B63;
            color: #fff;
        }

        .footer a {
            color: #fff;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .footer .social-links a {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 50%;
            margin-right: 8px;
        }

        .topbar a,
        .topbar span {
            font-size: 14px;
        }

        .btn-whatsapp {
            background: #25D366;
            color: white;
            border: none;
        }

        .btn-whatsapp:hover {
            background: #1ebe5d;
            color: white;
        }
    </style>
</head>

<body class="index-page">

<header id="header" class="header fixed-top">

    <div class="topbar d-flex align-items-center">
        <div class="container d-flex justify-content-center justify-content-md-between">

            <div class="contact-info d-flex align-items-center">
                @if($settings && $settings->email)
                    <i class="bi bi-envelope d-flex align-items-center">
                        <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
                    </i>
                @endif

                @if($settings && $settings->phone1)
                    <i class="bi bi-phone d-flex align-items-center ms-4">
                        <a href="tel:{{ $settings->phone1 }}">{{ $settings->phone1 }}</a>
                    </i>
                @endif
            </div>

            <div class="social-links d-none d-md-flex align-items-center">
                <a href="{{ route('offres.index') }}" class="btn btn-sm btn-light me-2">
                    Demander un devis
                </a>

                <a href="https://wa.me/33777915962" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-whatsapp">
                    WhatsApp
                </a>
            </div>

        </div>
    </div>

    <div class="branding d-flex align-items-center">
        <div class="container position-relative d-flex align-items-center justify-content-between">

            <a href="{{ route('home') }}" class="logo">

                <img src="{{ asset('img/filadeo_default.png') }}"
                    alt="Filadeo Corporate"
                    class="filadeo-logo">

            </a>

            @include('layouts.frontnav')

        </div>
    </div>

</header>

<main class="main">
    @if(session('success'))
        <div class="container" style="margin-top: 130px;">
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container" style="margin-top: 130px;">
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        </div>
    @endif

    @yield('content')
</main>



<footer id="footer" class="footer">
    <div class="container footer-top">
        <div class="row gy-4">

            <div class="col-lg-5 col-md-12 footer-about">
                <a href="{{ route('home') }}" class="logo d-flex align-items-center">
                    <span class="sitename">
                        {{ $settings->site_name ?? 'Filadeo Corporate' }}
                    </span>
                </a>

                <p>
                    Filadeo Corporate accompagne les entrepreneurs, entreprises,
                    institutions et particuliers dans leurs projets juridiques,
                    digitaux, stratégiques et professionnels en France et en Côte d’Ivoire.
                </p>

                <div class="social-links d-flex mt-4">
                    @if($settings && $settings->twitter)
                        <a href="{{ $settings->twitter }}"><i class="bi bi-twitter-x"></i></a>
                    @endif

                    @if($settings && $settings->facebook)
                        <a href="{{ $settings->facebook }}"><i class="bi bi-facebook"></i></a>
                    @endif

                    @if($settings && $settings->instagram)
                        <a href="{{ $settings->instagram }}"><i class="bi bi-instagram"></i></a>
                    @endif

                    @if($settings && $settings->linkedin)
                        <a href="{{ $settings->linkedin }}"><i class="bi bi-linkedin"></i></a>
                    @endif
                </div>
            </div>

            <div class="col-lg-3 col-6 footer-links">
                <h4>Liens utiles</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li><a href="{{ route('about') }}">À propos</a></li>
                    <li><a href="{{ route('offres.index') }}">Offres</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('cgv') }}">CGV</a></li>
                    <li><a href="{{ route('politique-confidentialite') }}">Politique de confidentialité</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12 footer-contact text-center text-md-start">
                <h4>Contact</h4>

                @if($settings && $settings->address)
                    <p>{{ $settings->address }}</p>
                @endif

                @if($settings && $settings->phone1)
                    <p class="mt-3">
                        <strong>Téléphone :</strong>
                        <a href="tel:{{ $settings->phone1 }}">{{ $settings->phone1 }}</a>
                    </p>
                @endif

                @if($settings && $settings->phone2)
                    <p>
                        <strong>Téléphone 2 :</strong>
                        <a href="tel:{{ $settings->phone2 }}">{{ $settings->phone2 }}</a>
                    </p>
                @endif

                @if($settings && $settings->email)
                    <p>
                        <strong>Email :</strong>
                        <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
                    </p>
                @endif

                <p>
                    <strong>Pays :</strong> France & Côte d’Ivoire
                </p>
            </div>

        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>
            &copy; {{ date('Y') }}
            <strong class="px-1 sitename">
                {{ $settings->site_name ?? 'Filadeo Corporate' }}
            </strong>
            — Tous droits réservés.
        </p>
    </div>
</footer>

<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
</a>

<div id="preloader"></div>

<script src="/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/vendor/php-email-form/validate.js"></script>
<script src="/vendor/aos/aos.js"></script>
<script src="/vendor/glightbox/js/glightbox.min.js"></script>
<script src="/vendor/swiper/swiper-bundle.min.js"></script>
<script src="/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="/js/main.js"></script>

</body>
</html>