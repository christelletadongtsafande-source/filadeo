@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-3xl font-bold mb-6">Dashboard Administrateur</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold">Utilisateurs</h2>
        <p class="text-gray-600 mt-2">Nombre total : 0</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold">Articles</h2>
        <p class="text-gray-600 mt-2">Nombre total : 0</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold">Paramètres</h2>
        <p class="text-gray-600 mt-2">Configuration générale</p>
    </div>

</div>
@endsection
