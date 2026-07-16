@extends('layouts.backend')

@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Articles</h1>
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
                <form action="{{ route('admin.posts.store') }}" method="POST" class="space-y-4"
                    enctype="multipart/form-data">
                    @csrf
                    {{-- Titre --}}
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre</label>
                        <textarea name="title" id="title" required class="form-control @error('title') is-invalid @enderror"></textarea>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Content --}}
                    <div class="mb-3">
                        <label for="content" class="form-label">Contenu</label>
                        <textarea name="content" id="content" required class="form-control @error('content') is-invalid @enderror"></textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Image --}}
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" name="image" id="image" required
                            class="form-control @error('image') is-invalid @enderror">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Catégorie --}}
                    <div class="mb-3">
                        <label for="id_category" class="form-label">Catégorie</label>
                        <select name="id_category" required class="form-control @error('id_category') is-invalid @enderror">
                            <option value="">Sélectionner une catégorie</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('id_category', $post->id_category ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Sauvegarder comme brouillon</button>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Annuler</a>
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
        ClassicEditor.create(document.querySelector('#content')).catch(e => console.error(e));
    </script>
@endsection
