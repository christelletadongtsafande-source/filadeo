@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Tarifications</h1>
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
                    <a href="{{ route('admin.tarifications.create') }}" class="btn btn-primary">Nouvelle tarification</a>
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Sequence</th>
                                <th>Libellé</th>
                                <th>Montant</th>
                                <th>Type</th>
                                <th>Offre</th>
                                <th>Pays</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Sequence</th>
                                <th>Libellé</th>
                                <th>Montant</th>
                                <th>Type</th>
                                <th>Offre</th>
                                <th>Pays</th>
                                <th>Actions</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach ($tarifs as $tarif)
                                <tr>
                                    <td>{{ $tarif->sequence }}</td>
                                    <td>{!! $tarif->libelle !!}</td>
                                    <td>{!! $tarif->montant !!}</td>
                                    <td>{{ $tarif->type }}</td>
                                    <td>{{ $tarif->offre->name }}</td>
                                    <td>{{ $tarif->pays->name }}</td>
                                    <td>
                                        <a href="{{ route('admin.tarifications.edit', $tarif) }}"
                                            class="btn btn-warning btn-sm">Modifier</a>
                                        <form action="{{ route('admin.tarifications.destroy', $tarif) }}" method="POST"
                                            style="display:inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Supprimer cette tarification ?')">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $tarifs->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
