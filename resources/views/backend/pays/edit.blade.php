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
                <h2>Modifier un pays</h2>
                <form action="{{ route('admin.pays.update', $country->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    {{-- Nom pays --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $pay->name) }}"
                            class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- iso_code --}}
                    <div class="mb-3">
                        <label for="iso_code" class="form-label">Code iso</label>
                        <input type="text" name="iso_code" id="iso_code" value="{{ old('iso_code', $pay->iso_code) }}"
                            class="form-control @error('iso_code') is-invalid @enderror">
                        @error('iso_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Nom de la devise --}}
                    <div class="mb-3">
                        <label for="nom_devise" class="form-label">Nom de la devise</label>
                        <input type="text" name="nom_devise" id="nom_devise"
                            value="{{ old('nom_devise', $pay->nom_devise) }}"
                            class="form-control @error('nom_devise') is-invalid @enderror">
                        @error('nom_devise')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Symbole --}}
                    <div class="mb-3">
                        <label for="symbole_devise" class="form-label">Symbole</label>
                        <input type="text" name="symbole_devise" id="symbole_devise"
                            value="{{ old('symbole_devise', $pay->symbole_devise) }}"
                            class="form-control @error('symbole_devise') is-invalid @enderror">
                        @error('symbole_devise')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Code devise --}}
                    <div class="mb-3">
                        <label for="code_devise" class="form-label">Code de la devise</label>
                        <input type="text" name="code_devise" id="code_devise"
                            value="{{ old('code_devise', $pay->code_devise) }}"
                            class="form-control @error('code_devise') is-invalid @enderror">
                        @error('code_devise')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        <a href="{{ route('admin.pays.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
