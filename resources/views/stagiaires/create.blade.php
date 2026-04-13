@extends('layouts.app')
@section('title', 'Nouveau stagiaire')
@section('page-title', 'Nouveau stagiaire')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stagiaires.index') }}">Stagiaires</a></li>
    <li class="breadcrumb-item active">Nouveau</li>
@endsection

@section('content')
<div class="card shadow-sm" style="max-width:800px;">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-person-plus-fill text-success me-2"></i>Ajouter un stagiaire
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('stagiaires.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                        value="{{ old('nom') }}" placeholder="Nom de famille">
                    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                        value="{{ old('prenom') }}" placeholder="Prénom">
                    @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">CIN <span class="text-danger">*</span></label>
                    <input type="text" name="cin" class="form-control @error('cin') is-invalid @enderror"
                        value="{{ old('cin') }}" placeholder="ex: BJ123456">
                    @error('cin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Date de naissance <span class="text-danger">*</span></label>
                    <input type="date" name="date_naissance"
                        class="form-control @error('date_naissance') is-invalid @enderror"
                        value="{{ old('date_naissance') }}">
                    @error('date_naissance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Téléphone</label>
                    <input type="text" name="telephone" class="form-control"
                        value="{{ old('telephone') }}" placeholder="06XXXXXXXX">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" placeholder="email@exemple.com">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Niveau d'étude <span class="text-danger">*</span></label>
                    <select name="niveau_etude" class="form-select @error('niveau_etude') is-invalid @enderror">
                        <option value="">Sélectionner...</option>
                        @foreach(['Bac','Licence','Master','Ingénieur','Doctorat','Technicien'] as $n)
                            <option value="{{ $n }}" {{ old('niveau_etude') == $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                    @error('niveau_etude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Établissement <span class="text-danger">*</span></label>
                    <input type="text" name="etablissement"
                        class="form-control @error('etablissement') is-invalid @enderror"
                        value="{{ old('etablissement') }}" placeholder="Nom de l'établissement">
                    @error('etablissement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Spécialité <span class="text-danger">*</span></label>
                    <input type="text" name="specialite"
                        class="form-control @error('specialite') is-invalid @enderror"
                        value="{{ old('specialite') }}" placeholder="Filière / Spécialité">
                    @error('specialite')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Adresse</label>
                    <textarea name="adresse" class="form-control" rows="2">{{ old('adresse') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Photo</label>
                    <input type="file" name="photo"
                        class="form-control @error('photo') is-invalid @enderror"
                        accept="image/jpeg,image/png">
                    <div class="form-text">JPG/PNG, max 2 Mo</div>
                    @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i>Enregistrer
                </button>
                <a href="{{ route('stagiaires.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection