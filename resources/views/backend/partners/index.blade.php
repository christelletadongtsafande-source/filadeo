@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Partenaires</h1>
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
                    <a href="{{ route('admin.partners.create') }}" class="btn btn-primary">Nouveau partenaire</a>
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nom de l'entreprise</th>
                                <th>Logo</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nom de l'entreprise</th>
                                <th>Logo</th>
                                <th>Actions</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach ($partners as $partner)
                                <tr>
                                    <td>{{ $partner->company_name }}</td>
                                    <td>{{ $partner->logo }}</td>
                                    <td>
                                        <a href="{{ route('admin.partners.edit', $partner) }}"
                                            class="btn btn-sm btn-warning">Modifier</a> |
                                        <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST"
                                            style="display:inline;" class="inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">
                                                Supprimer
                                            </button>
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
    <!-- /.container-fluid -->
    {{-- <div class="container mt-4">
        <h1 class="text-2xl mb-4">Liste des catégories</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Nouveau service</a>
        <table class="table">
            <thead>
                <tr>
                    <th class="p-2">Nom</th>
                    <th class="p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $categorie)
                    <tr>
                        <td class="p-2">{{ $categorie->name }}</td>
                        <td class="p-2">
                            <a href="{{ route('admin.categories.edit', $categorie) }}"
                                class="btn btn-sm btn-warning">Modifier</a> |
                            <form action="{{ route('admin.categories.destroy', $categorie) }}" method="POST"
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
        {{ $categories->links() }}
    </div> --}}
@endsection
