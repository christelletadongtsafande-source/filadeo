@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Tarification</h1>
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
                <h2>Modifier une tarification</h2>
                <form action="{{ route('admin.tarifications.update', $tarification->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    {{-- Séquence --}}
                    <div class="mb-3">
                        <label for="sequence" class="form-label">Séquence</label>
                        <input type="number" name="sequence" id="sequence"
                            value="{{ old('sequence', $tarification->sequence) }}"
                            class="form-control @error('sequence') is-invalid @enderror" required>
                        @error('sequence')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Offre --}}
                    <div class="mb-3">
                        <label for="id_offre" class="form-label">Offre</label>
                        <select name="id_offre" id="id_offre" value="{{ old('id_offre', $tarification->id_offre) }}"
                            class="form-control @error('id_offre') is-invalid @enderror" required>
                            <option value="">Sélectionner une offre</option>
                            @foreach ($offres as $offre)
                                <option value="{{ $offre->id }}"
                                    {{ old('id_offre', $tarification->id_offre ?? '') == $offre->id ? 'selected' : '' }}>
                                    {{ $offre->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_offre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Pays --}}
                    <div class="mb-3">
                        <label for="id_pays" class="form-label">Pays</label>
                        <select name="id_pays" id="id_pays" value="{{ old('id_pays', $tarification->id_pays) }}"
                            class="form-control @error('id_pays') is-invalid @enderror" required>
                            <option value="">Sélectionner un pays</option>
                            @foreach ($pays as $country)
                                <option value="{{ $country->id }}"
                                    {{ old('id_pays', $tarification->id_pays ?? '') == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_pays')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Type --}}
                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select name="type" id="type" value="{{ old('type', $tarification->type) }}"
                            class="form-control @error('type') is-invalid @enderror" required>
                            <option value="PARTICULIER">Particulier</option>
                            <option value="ENTREPRISE">Entreprise</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Libellé --}}
                    <div class="mb-3">
                        <label for="libelle" class="form-label">Libellé</label>
                        <textarea name="libelle" id="libelle" value="{{ old('libelle', $tarification->libelle) }}"
                            class="form-control @error('libelle') is-invalid @enderror">{{ old('libelle', $tarification->libelle ?? '') }}</textarea>
                        @error('libelle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Montant --}}
                    <div class="mb-3">
                        <label for="montant" class="form-label">Montant</label>
                        <textarea name="montant" id="montant" value="{{ old('montant', $tarification->montant) }}"
                            class="form-control @error('montant') is-invalid @enderror">{{ old('montant', $tarification->montant ?? '') }}</textarea>
                        @error('montant')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        <a href="{{ route('admin.tarifications.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#libelle')).catch(e => console.error(e));
        ClassicEditor.create(document.querySelector('#montant')).catch(e => console.error(e));
    </script>
@endsection
