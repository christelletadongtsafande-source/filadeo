@extends('layouts.admin')

@section('title', 'Créer utilisateur')

@section('content')
<h1 class="text-2xl font-bold mb-4">Créer un utilisateur</h1>

<form action="/admin/users" method="POST" class="bg-white p-6 rounded shadow w-1/2">
    @csrf

    <label class="block mb-2">Nom</label>
    <input type="text" name="name" class="w-full border p-2 mb-4">

    <label class="block mb-2">Email</label>
    <input type="email" name="email" class="w-full border p-2 mb-4">

    <label class="block mb-2">Mot de passe</label>
    <input type="password" name="password" class="w-full border p-2 mb-4">

    <button class="bg-green-600 text-white px-4 py-2 rounded">Créer</button>
</form>
@endsection
