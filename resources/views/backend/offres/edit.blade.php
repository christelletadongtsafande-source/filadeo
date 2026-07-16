@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Offres</h1>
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
                <h2>Modifier une offre</h2>
                <form action="{{ route('admin.offres.update', $offre->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    {{-- Nom --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $offre->name) }}"
                            class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Pole --}}
                    <div class="mb-3">
                        <label for="id_pole" class="form-label">Pôle</label>
                        <select name="id_pole" id="id_pole" value="{{ old('id_pole', $offre->id_pole) }}"
                            class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">Sélectionner un pôle</option>
                            @foreach ($poles as $pole)
                                <option value="{{ $pole->id }}"
                                    {{ old('id_pole', $offre->id_pole ?? '') == $pole->id ? 'selected' : '' }}>
                                    {{ $pole->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_pole')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Objectif --}}
                    <div class="mb-3">
                        <label for="objectif" class="form-label">Objectif</label>
                        <textarea name="objectif" id="objectif" value="{{ old('objectif', $offre->objectif) }}"
                            class="form-control @error('objectif') is-invalid @enderror">{{ old('objectif', $offre->objectif ?? '') }}</textarea>
                        @error('objectif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- services_inclus --}}
                    <div class="mb-3">
                        <label for="services_inclus" class="form-label">Services inclus</label>
                        <textarea name="services_inclus" id="services_inclus" value="{{ old('services_inclus', $offre->services_inclus) }}"
                            class="form-control @error('services_inclus') is-invalid @enderror">{{ old('services_inclus', $offre->services_inclus ?? '') }}</textarea>
                        @error('services_inclus')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- cible --}}
                    <div class="mb-3">
                        <label for="cible" class="form-label">Cible</label>
                        <textarea name="cible" id="cible" value="{{ old('cible', $offre->cible) }}"
                            class="form-control @error('cible') is-invalid @enderror">{{ old('cible', $offre->cible ?? '') }}</textarea>
                        @error('cible')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- published --}}
                    <div class="mb-3">
                        <label>
                            <input type="checkbox" name="published" value="1"
                                {{ old('published', $offre->published ?? false) ? 'checked' : '' }}>
                            Publier
                        </label>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        <a href="{{ route('admin.offres.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#objectif')).catch(e => console.error(e));
        ClassicEditor.create(document.querySelector('#services_inclus')).catch(e => console.error(e));
        ClassicEditor.create(document.querySelector('#cible')).catch(e => console.error(e));
    </script>
@endsection
