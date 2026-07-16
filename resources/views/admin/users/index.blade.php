@extends('layouts.admin')

@section('title', 'Utilisateurs')

@section('content')
<h1 class="text-2xl font-bold mb-4">Liste des utilisateurs</h1>

<a href="/admin/users/create" class="bg-blue-600 text-white px-4 py-2 rounded">Ajouter un utilisateur</a>

<table class="w-full mt-6 bg-white shadow rounded">
    <thead>
        <tr class="border-b">
            <th class="p-3 text-left">ID</th>
            <th class="p-3 text-left">Nom</th>
            <th class="p-3 text-left">Email</th>
            <th class="p-3 text-left">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
        <tr class="border-b">
            <td class="p-3">{{ $user->id }}</td>
            <td class="p-3">{{ $user->name }}</td>
            <td class="p-3">{{ $user->email }}</td>
            <td class="p-3 flex gap-2">
                <a href="/admin/users/{{ $user->id }}/edit" class="text-blue-600">Modifier</a>

                <form action="/admin/users/{{ $user->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
