@extends('layouts.app')
@section('title', 'Modifier — '.$stagiaire->nom_complet)
@section('page-title', 'Modifier le stagiaire')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stagiaires.index') }}">Stagiaires</a></li>
    <li class="breadcrumb-item"><a href="{{ route('stagiaires.show', $stagiaire) }}">{{ $stagiaire->nom_complet }}</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="card shadow-sm" style="max-width:800px;">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-pencil-square text-warning me-2"></i>Modifier le stagiaire
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('stagiaires.update', $stagiaire) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                        value="{{ old('nom', $stagiaire->nom) }}">
                    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                        value="{{ old('prenom', $stagiaire->prenom) }}">
                    @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">CIN <span class="text-danger">*</span></label>
                    <input type="text" name="cin" class="form-control @error('cin') is-invalid @enderror"
                        value="{{ old('cin', $stagiaire->cin) }}">
                    @error('cin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control"
                        value="{{ old('date_naissance', $stagiaire->date_naissance?->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Téléphone</label>
                    <input type="text" name="telephone" class="form-control"
                        value="{{ old('telephone', $stagiaire->telephone) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $stagiaire->email) }}">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Niveau d'étude</label>
                    <select name="niveau_etude" class="form-select">
                        @foreach(['Bac','Licence','Master','Ingénieur','Doctorat','Technicien'] as $n)
                            <option value="{{ $n }}" {{ old('niveau_etude', $stagiaire->niveau_etude) == $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Établissement</label>
                    <input type="text" name="etablissement" class="form-control"
                        value="{{ old('etablissement', $stagiaire->etablissement) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Spécialité</label>
                    <input type="text" name="specialite" class="form-control"
                        value="{{ old('specialite', $stagiaire->specialite) }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Adresse</label>
                    <textarea name="adresse" class="form-control" rows="2">{{ old('adresse', $stagiaire->adresse) }}</textarea>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Photo</label>
                    @if($stagiaire->photo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$stagiaire->photo) }}" class="rounded" height="60"
                                style="object-fit:cover;">
                            <small class="text-muted ms-2">Photo actuelle</small>
                        </div>
                    @endif
                    <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png">
                    <div class="form-text">Laisser vide pour conserver la photo actuelle.</div>
                </div>
            </div>
            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-circle me-1"></i>Enregistrer les modifications
                </button>
                <a href="{{ route('stagiaires.show', $stagiaire) }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection