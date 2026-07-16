@extends('layouts.admin')

@section('title', 'Modifier utilisateur')

@section('content')
<h1 class="text-2xl font-bold mb-4">Modifier l’utilisateur</h1>

<form action="/admin/users/{{ $user->id }}" method="POST" class="bg-white p-6 rounded shadow w-1/2">
    @csrf
    @method('PUT')

    <label class="block mb-2">Nom</label>
    <input type="text" name="name" value="{{ $user->name }}" class="w-full border p-2 mb-4">

    <label class="block mb-2">Email</label>
    <input type="email" name="email" value="{{ $user->email }}" class="w-full border p-2 mb-4">

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Mettre à jour</button>
</form>
@endsection
