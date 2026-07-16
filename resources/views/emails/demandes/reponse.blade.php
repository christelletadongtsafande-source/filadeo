<h2>Bonjour {{ $demande->name }},</h2>

<p>Merci pour votre demande concernant l'offre <strong>{{ $demande->offre->name }}</strong>.</p>

<p>Voici la réponse de notre équipe :</p>
<blockquote>
    {{ $messageAdmin }}
</blockquote>

<p>📌 Si vous avez d'autres questions, n'hésitez pas à nous recontacter.</p>

<hr>
<p>Cordialement,<br>L'équipe Support</p>

{{-- <x-mail::message>
# Introduction

The body of your message.

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message> --}}
