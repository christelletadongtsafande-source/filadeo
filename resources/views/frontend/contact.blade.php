@extends('layouts.frontend')

@section('content')
@php
    $settings = \App\Models\SiteSetting::first();
@endphp

<section class="section" style="padding-top:160px;background:#FAFAFA;">
    <div class="container">

        <div class="section-title">
            <span class="offer-badge">Contact</span>
            <h2>Contactez Filadeo Corporate</h2>
            <p>
                Une question, un projet ou une demande d’accompagnement ?
                Notre équipe vous répond rapidement.
            </p>
        </div>

        <div class="row gy-4">

            <div class="col-lg-4">
                <div class="contact-card">
                    <div class="contact-avatar">
                        <i class="bi bi-headset"></i>
                    </div>

                    <h4>Nos coordonnées</h4>

                    <div class="contact-info">
                        <div>
                            <i class="bi bi-geo-alt-fill"></i>
                            {{ $settings->address ?? 'France & Côte d’Ivoire' }}
                        </div>

                        <div>
                            <i class="bi bi-telephone-fill"></i>
                            {{ $settings->phone1 ?? '+33 7 77 91 59 62' }}
                        </div>

                        <div>
                            <i class="bi bi-envelope-fill"></i>
                            {{ $settings->email ?? 'contact@filadeocorporate.com' }}
                        </div>

                        <div>
                            <i class="bi bi-clock-fill"></i>
                            {{ $settings->heureOuverture ?? 'Lundi - Vendredi' }}
                        </div>
                    </div>

                    <a href="https://wa.me/33777915962"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-success w-100 mt-4">
                        WhatsApp
                    </a>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card p-4">
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf

                        <div class="row gy-4">
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Votre nom" required>
                            </div>

                            <div class="col-md-6">
                                <input type="text" name="firstname" class="form-control" placeholder="Votre prénom">
                            </div>

                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control" placeholder="Votre email" required>
                            </div>

                            <div class="col-md-6">
                                <input type="text" name="phone" class="form-control" placeholder="Téléphone / WhatsApp">
                            </div>

                            <div class="col-md-12">
                                <input type="text" name="subject" class="form-control" placeholder="Sujet" required>
                            </div>

                            <div class="col-md-12">
                                <textarea name="message" rows="7" class="form-control" placeholder="Votre message" required></textarea>
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">
                                    Envoyer le message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>

    </div>
</section>
@endsection