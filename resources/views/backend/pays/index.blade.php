@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Pays</h1>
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
                    <a href="{{ route('admin.pays.create') }}" class="btn btn-primary">Nouveau pays</a>
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Code ISO</th>
                                <th>Nom de la devise</th>
                                <th>Symbole Devise</th>
                                <th>Code Devise</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nom</th>
                                <th>Code ISO</th>
                                <th>Nom de la devise</th>
                                <th>Symbole Devise</th>
                                <th>Code Devise</th>
                                <th>Actions</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach ($pays as $pay)
                                <tr>
                                    <td>{{ $pay->name }}</td>
                                    <td>{{ $pay->iso_code }}</td>
                                    <td>{{ $pay->nom_devise }}</td>
                                    <td>{{ $pay->symbole_devise }}</td>
                                    <td>{{ $pay->code_devise }}</td>
                                    <td>
                                        <a href="{{ route('admin.pays.edit', $pay) }}"
                                            class="btn btn-sm btn-warning">Modifier</a> |
                                        <form action="{{ route('admin.pays.destroy', $pay) }}" method="POST"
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
                    {{-- {{ $countries->links() }} --}}
                </div>
            </div>
        </div>
    </div>
@endsection
