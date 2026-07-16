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
                <form action="{{ route('admin.equipes.store') }}" method="POST" class="space-y-4">
                    @csrf
                    {{-- Nom --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom</label>
                        <input type="text" name="name" placeholder="Nom"
                            class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Titre/fonction --}}
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre / Fonction</label>
                        <input type="text" name="title" id="title" placeholder="Titre / Fonction"
                            class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- LinkedIn --}}
                    <div class="mb-3">
                        <label for="linkedin" class="form-label">LinkedIn</label>
                        <input type="url" name="linkedin" placeholder="url"
                            class="form-control @error('linkedin') is-invalid @enderror" required>
                        @error('linkedin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Photo --}}
                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror">
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Bio --}}
                    <div class="mb-3">
                        {{-- value="{{ old('bio', $team->bio) }}" --}}
                        <label for="bio" class="form-label">Bio / Description</label>
                        <textarea name="bio" id="bio" class="form-control @error('bio') is-invalid @enderror"></textarea>
                        @error('bio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Twitter --}}
                    <div class="mb-3">
                        <label for="twitter" class="form-label">Twitter</label>
                        <input type="url" name="twitter" placeholder="url"
                            class="form-control @error('twitter') is-invalid @enderror" required>
                        @error('twitter')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- facebook --}}
                    <div class="mb-3">
                        <label for="facebook" class="form-label">Facebook</label>
                        <input type="url" name="facebook" placeholder="url compte facebook personnel"
                            class="form-control @error('facebook') is-invalid @enderror" required>
                        @error('facebook')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Instagram --}}
                    <div class="mb-3">
                        <label for="instagram" class="form-label">Instagram</label>
                        <input type="url" name="instagram" placeholder="url compte instagram personnel"
                            class="form-control @error('instagram') is-invalid @enderror" required>
                        @error('instagram')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                        <a href="{{ route('admin.equipes.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#title')).catch(e => console.error(e));
        ClassicEditor.create(document.querySelector('#bio')).catch(e => console.error(e));
    </script>
@endsection
