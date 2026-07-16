@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Membres</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50"></i> Générer le rapport</a>
        </div>
    </div>
    <!-- Content Row -->
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <a href="{{ route('admin.equipes.create') }}" class="btn btn-primary">Nouveau membre</a>
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Nom</th>
                                <th>Titre</th>
                                <th>LinkedIn</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Photo</th>
                                <th>Nom</th>
                                <th>Titre</th>
                                <th>LinkedIn</th>
                                <th>Actions</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach ($equipes as $equipe)
                                <tr>
                                    <td>
                                        @if ($equipe->photo)
                                            <img src="{{ asset('storage/' . $equipe->photo) }}" width="60"
                                                class="rounded-circle">
                                        @endif
                                    </td>
                                    <td>{{ $equipe->name }}</td>
                                    <td>{{ $equipe->title }}</td>
                                    <td>
                                        @if ($equipe->linkedin)
                                            <a href="{{ $equipe->linkedin }}" target="_blank">Profil</a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($equipe->twitter)
                                            <a href="{{ $equipe->twitter }}" target="_blank">Profil</a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($equipe->facebook)
                                            <a href="{{ $equipe->facebook }}" target="_blank">Profil</a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($equipe->instagram)
                                            <a href="{{ $equipe->instagram }}" target="_blank">Profil</a>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.equipes.edit', $equipe) }}"
                                            class="btn btn-sm btn-warning">Modifier</a> |
                                        <form action="{{ route('admin.equipes.destroy', $equipe) }}" method="POST"
                                            style="display:inline;" class="inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Supprimer ?')">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
