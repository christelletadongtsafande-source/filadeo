@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Paramètres du site</h1>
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
                <h2>Modifier</h2>
                <form action="{{ route('admin.site-settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    {{-- Nom du site --}}
                    <div class="mb-3">
                        <label for="site_name" class="form-label">Nom du site</label>
                        <input type="text" name="site_name" id="site_name"
                            value="{{ old('site_name', $setting->site_name) }}"
                            class="form-control @error('site_name') is-invalid @enderror">
                        @error('site_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Logo --}}
                    <div class="mb-3">
                        <label for="logo" class="form-label">Logo</label>
                        @if ($setting->logo)
                            <img src="{{ asset($setting->logo) }}" alt="Logo du site" width="120">
                            {{-- <img src="{{ asset($setting->logo) }}" alt="logo" width="120" class="mt-2"> --}}
                        @endif
                        <input type="file" name="logo" id="logo" class="form-control"
                            @error('logo') is-invalid @enderror>
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Slogan --}}
                    <div class="mb-3">
                        <label for="slogan" class="form-label">Slogan</label>
                        <input type="text" name="slogan" id="slogan" value="{{ old('slogan', $setting->slogan) }}"
                            class="form-control @error('slogan') is-invalid @enderror">
                        @error('slogan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $setting->email) }}"
                            class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Telephone --}}
                    <div class="mb-3">
                        <label>Téléphone:</label>
                        <input type="text" name="phone1" value="{{ old('phone1', $setting->phone1 ?? '') }}"
                            placeholder="Téléphone 1" class="form-control @error('phone1') is-invalid @enderror">
                        @error('phone1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Téléphone 2 --}}
                    <div class="mb-3">
                        <label>Téléphone 2:</label>
                        <input type="text" name="phone2" value="{{ old('phone2', $setting->phone2 ?? '') }}"
                            placeholder="Téléphone 2" class="form-control @error('phone2') is-invalid @enderror">
                        @error('phone2')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Adresse --}}
                    <div class="mb-3">
                        <label>Adresse:</label>
                        <input type="text" name="address" value="{{ old('address', $setting->address ?? '') }}"
                            placeholder="Adresse de l'entreprise"
                            class="form-control @error('address') is-invalid @enderror">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <h4 class="mt-4">Réseaux sociaux</h4>
                    {{-- Facebook --}}
                    <div class="mb-3">
                        <label for="facebook" class="form-label">Facebook</label>
                        <input type="url" name="facebook" id="facebook"
                            value="{{ old('facebook', $setting->facebook) }}"
                            class="form-control @error('facebook') is-invalid @enderror">
                        @error('facebook')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Twitter (X) --}}
                    <div class="mb-3">
                        <label for="twitter" class="form-label">Twitter (X)</label>
                        <input type="url" name="twitter" id="twitter" value="{{ old('twitter', $setting->twitter) }}"
                            class="form-control @error('twitter') is-invalid @enderror">
                        @error('twitter')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- LinkedIn --}}
                    <div class="mb-3">
                        <label for="linkedin" class="form-label">LinkedIn</label>
                        <input type="url" name="linkedin" id="linkedin"
                            value="{{ old('linkedin', $setting->linkedin) }}"
                            class="form-control @error('linkedin') is-invalid @enderror">
                        @error('linkedin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Instagram --}}
                    <div class="mb-3">
                        <label for="instagram" class="form-label">Instagram</label>
                        <input type="url" name="instagram" id="instagram"
                            value="{{ old('instagram', $setting->instagram) }}"
                            class="form-control @error('instagram') is-invalid @enderror">
                        @error('instagram')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- YouTube --}}
                    <div class="mb-3">
                        <label for="youtube" class="form-label">YouTube</label>
                        <input type="text" name="youtube" id="youtube"
                            value="{{ old('youtube', $setting->name) }}"
                            class="form-control @error('youtube') is-invalid @enderror">
                        @error('youtube')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
