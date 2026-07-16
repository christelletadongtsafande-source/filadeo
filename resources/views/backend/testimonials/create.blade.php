@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Témoignages</h1>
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
                <form action="{{ route('admin.testimonials.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="mb-3">
                        <label for="author_name" class="form-label">Nom</label>
                        <input type="text" name="author_name" placeholder="Nom de l'auteur"
                            class="form-control @error('author_name') is-invalid @enderror" required>
                        @error('author_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="author_title" class="form-label">Titre/Fonction</label>
                        <input type="text" name="author_title" placeholder="Titre ou fonction de l'auteur"
                            class="form-control @error('author_title') is-invalid @enderror" required>
                        @error('author_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Content --}}
                    <div class="mb-3">
                        {{-- value="{{ old('bio', $team->bio) }}" --}}
                        <label for="content" class="form-label">Témoignage</label>
                        <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror"></textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- <div class="mb-3">
                        <label for="content" class="form-label">Témoignage</label>
                        <textarea name="content" id="content" placeholder="Nom de l'auteur"
                            class="form-control @error('content') is-invalid @enderror" required></textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div> --}}
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
{{-- @section('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#content')).catch(e => console.error(e));
    </script>
@endsection --}}
