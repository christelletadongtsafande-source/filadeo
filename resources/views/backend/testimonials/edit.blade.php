@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Témoignages</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Générer le rapport
            </a>
        </div>
    </div>
    <!-- Content Row -->
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h2>Modifier un témoignage</h2>
                <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="author_name" class="form-label">Nom</label>
                        <input type="text" name="author_name" id="author_name"
                            value="{{ old('author_name', $testimonial->author_name) }}"
                            class="form-control @error('author_name') is-invalid @enderror">
                        @error('author_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="author_title" class="form-label">Titre/Fonction</label>
                        <input type="text" name="author_title" id="author_title"
                            value="{{ old('author_title', $testimonial->author_title) }}"
                            class="form-control @error('author_title') is-invalid @enderror">
                        @error('author_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- value="{{ old('content', $testimonial->content) }}" --}}
                    <div class="mb-3">
                        <label for="content" class="form-label">Témoignage</label>
                        <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" required>{{ $testimonial->content }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#content')).catch(e => console.error(e));
    </script>
@endsection
