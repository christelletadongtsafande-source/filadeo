@extends('layouts.backend')
@section('content')
    <!-- Haut de page -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Paramètre du site</h1>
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
                <form action="{{ route('admin.site-settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Logo:</label>
                        @if (\App\Models\SiteSetting::first())
                            <img src="{{ asset('storage/' . $setting->logo) }}" width="100">
                        @endif
                        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror">
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Nom du site:</label>
                        <input type="text" name="site_name" value="{{ old('site_name', $setting->site_name ?? '') }}"
                            placeholder="Nom du site" class="form-control @error('site_name') is-invalid @enderror">
                        @error('site_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Slogan:</label>
                        <input type="text" name="slogan" value="{{ old('slogan', $setting->slogan ?? '') }}"
                            placeholder="Slogan" class="form-control @error('description') is-invalid @enderror">
                        @error('slogan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Email:</label>
                        <input type="email" name="email" value="{{ old('email', $setting->email ?? '') }}"
                            placeholder="Courriel" class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Téléphone:</label>
                        <input type="text" name="phone1" value="{{ old('phone1', $setting->phone1 ?? '') }}"
                            placeholder="Téléphone 1" class="form-control @error('phone1') is-invalid @enderror">
                        @error('phone1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Téléphone 2:</label>
                        <input type="text" name="phone2" value="{{ old('phone2', $setting->phone2 ?? '') }}"
                            placeholder="Téléphone 2" class="form-control @error('phone2') is-invalid @enderror">
                        @error('phone2')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Adresse:</label>
                        <input type="text" name="address" value="{{ old('address', $setting->address ?? '') }}"
                            placeholder="Adresse de l'entreprise"
                            class="form-control @error('address') is-invalid @enderror">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>FaceBook:</label>
                        <input type="url" name="facebook" value="{{ old('facebook', $setting->facebook ?? '') }}"
                            placeholder="Compte FaceBook de l'entreprise"
                            class="form-control @error('facebook') is-invalid @enderror">
                        @error('facebook')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Twitter:</label>
                        <input type="url" name="twitter" value="{{ old('twitter', $setting->twitter ?? '') }}"
                            placeholder="Compte Twitter de l'entreprise"
                            class="form-control @error('twitter') is-invalid @enderror">
                        @error('twitter')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Linkedin:</label>
                        <input type="url" name="linkedin" value="{{ old('linkedin', $setting->linkedin ?? '') }}"
                            placeholder="Compte Linkedin de l'entreprise"
                            class="form-control @error('linkedin') is-invalid @enderror">
                        @error('linkedin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Instagram:</label>
                        <input type="url" name="instagram" value="{{ old('instagram', $setting->instagram ?? '') }}"
                            placeholder="Compte instagram de l'entreprise"
                            class="form-control @error('instagram') is-invalid @enderror">
                        @error('instagram')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Youtube:</label>
                        <input type="url" name="youtube" value="{{ old('youtube', $setting->youtube ?? '') }}"
                            placeholder="Compte Youtube de l'entreprise"
                            class="form-control @error('youtube') is-invalid @enderror">
                        @error('youtube')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Heure d'ouverture:</label>
                        <input type="text" name="heureOuverture"
                            value="{{ old('heureOuverture', $setting->heureOuverture ?? '') }}"
                            placeholder="Heure d'ouverture de l'entreprise"
                            class="form-control @error('heureOuverture') is-invalid @enderror">
                        @error('heureOuverture')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
