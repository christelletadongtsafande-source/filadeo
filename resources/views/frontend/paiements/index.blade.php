@extends('layouts.frontend')

@section('title', __('messages.payment'))

@section('content')

<section class="section payment-page">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="payment-card">

                    <div class="payment-icon">
                        <i class="bi bi-paypal"></i>
                    </div>

                    <span class="offer-badge">
                        {{ __('messages.secure_payment') }}
                    </span>

                    <h1>{{ __('messages.payment_title') }}</h1>

                    <p class="payment-intro">
                        {{ __('messages.payment_intro') }}
                    </p>

                    <div class="payment-information">

                        <div class="payment-information-item">
                            <i class="bi bi-shield-check"></i>

                            <div>
                                <h5>{{ __('messages.secure_transaction') }}</h5>
                                <p>{{ __('messages.secure_transaction_text') }}</p>
                            </div>
                        </div>

                        <div class="payment-information-item">
                            <i class="bi bi-receipt"></i>

                            <div>
                                <h5>{{ __('messages.quote_required') }}</h5>
                                <p>{{ __('messages.quote_required_text') }}</p>
                            </div>
                        </div>

                        <div class="payment-information-item">
                            <i class="bi bi-headset"></i>

                            <div>
                                <h5>{{ __('messages.payment_help') }}</h5>
                                <p>{{ __('messages.payment_help_text') }}</p>
                            </div>
                        </div>

                    </div>

                    <div class="payment-warning">
                        <i class="bi bi-info-circle-fill"></i>

                        <span>
                            {{ __('messages.payment_warning') }}
                        </span>
                    </div>

                    <a href="https://www.paypal.com/paypalme/filadeocorporate"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn paypal-button">

                        <i class="bi bi-paypal"></i>

                        {{ __('messages.pay_with_paypal') }}
                    </a>

                    <div class="payment-actions">

                        <a href="{{ route('offres.index') }}"
                           class="btn btn-outline-primary">
                            {{ __('messages.view_offers') }}
                        </a>

                        <a href="{{ route('contact') }}"
                           class="btn btn-outline-primary">
                            {{ __('messages.contact_advisor') }}
                        </a>

                    </div>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection