<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau message de contact</title>
</head>

<body>
    <h2>Vous avez reçu un nouveau message de contact</h2>
    <p><strong>Nom:</strong> {{ $name }} {{ $firstname }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    <p><strong>Numéro WhatsApp:</strong> {{ $phone }}</p>
    <p><strong>Sujet:</strong> {{ $subject }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $message }}</p>
</body>

</html>
