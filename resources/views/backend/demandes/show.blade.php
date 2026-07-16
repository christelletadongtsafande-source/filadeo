@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Demande</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50"></i> Générer le rapport</a>
        </div>
    </div>
    <!-- Content Row -->
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <h1>Détail de la demande #{{ $demande->id }}</h1>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th></th>
                            </tr>
                        </tfoot>
                        <tbody>
                            {{-- Nom --}}
                            <tr>
                                <td><strong>Nom :</strong></td>
                                <td>{{ $demande->nom }}</td>
                            </tr>
                            {{-- Email --}}
                            <tr>
                                <td><strong>Email :</strong></td>
                                <td>{{ $demande->email }}</td>
                            </tr>
                            {{-- Téléphone --}}
                            <tr>
                                <td><strong>Téléphone :</strong></td>
                                <td>{{ $demande->phone }}</td>
                            </tr>
                            {{-- Offre  --}}
                            <tr>
                                <td><strong>Offre :</strong></td>
                                <td>{{ $demande->offre->name }}</td>
                            </tr>
                            {{-- Tarification  --}}
                            <tr>
                                <td><strong>Tarification :</strong></td>
                                <td>{{ $demande->tarification->libelle }}</td>
                            </tr>
                            {{-- Message  --}}
                            <tr>
                                <td><strong>Message :</strong></td>
                                <td>{{!! $demande->message !!}}</td>
                            </tr>
                        </tbody>
                    </table>

                </div>
                {{-- Réponse --}}
                {{-- <hr>
                <h3>Répondre</h3>
                <form action="{{ route('admin.demandes.repondre', $demande->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" class="form-control" rows="5">{{ old('message') }}</textarea>

                        @error('message')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-success mt-2">Envoyer la réponse</button>
                </form> --}}
            </div>
        </div>
    </div>
@endsection

{{-- Message de succès --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Message d'erreur --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Ajouter CKEditor depuis CDN --}}
{{-- <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#message'))
        .catch(error => {
            console.error(error);
        });
</script> --}}
