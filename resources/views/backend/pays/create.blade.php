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
                <form action="{{ route('admin.pays.store') }}" method="POST" class="space-y-4">
                    @csrf
                    {{-- Nom pays --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom</label>
                        <input type="text" name="name" placeholder="Bénin"
                            class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- iso_code --}}
                    <div class="mb-3">
                        <label for="iso_code" class="form-label">Code iso</label>
                        <input type="text" name="iso_code" placeholder="BJ ou CI ou FR"
                            class="form-control @error('iso_code') is-invalid @enderror">
                        @error('iso_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Nom de la devise --}}
                    <div class="mb-3">
                        <label for="nom_devise" class="form-label">Nom de la devise</label>
                        <input type="text" name="nom_devise" placeholder="Franc CFA BCEAO"
                            class="form-control @error('nom_devise') is-invalid @enderror">
                        @error('nom_devise')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Symbole --}}
                    <div class="mb-3">
                        <label for="symbole_devise" class="form-label">Symbole devise</label>
                        <input type="text" name="symbole_devise" placeholder="Fr ou € ou $ ..."
                            class="form-control @error('symbole_devise') is-invalid @enderror">
                        @error('symbole_devise')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Code devise --}}
                    <div class="mb-3">
                        <label for="code_devise" class="form-label">Code de la devise</label>
                        <input type="text" name="code_devise" placeholder="XOF ou EUR ou USD"
                            class="form-control @error('code_devise') is-invalid @enderror">
                        @error('code_devise')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                        <a href="{{ route('admin.pays.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
