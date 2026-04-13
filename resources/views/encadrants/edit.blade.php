@extends('layouts.app')
@section('title','Modifier encadrant')
@section('page-title','Modifier encadrant')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('encadrants.index') }}">Encadrants</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="card shadow-sm" style="max-width:600px;">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-pencil-square text-warning me-2"></i>Modifier l'encadrant
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('encadrants.update', $encadrant) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control"
                        value="{{ old('nom', $encadrant->nom) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" class="form-control"
                        value="{{ old('prenom', $encadrant->prenom) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Poste <span class="text-danger">*</span></label>
                    <input type="text" name="poste" class="form-control"
                        value="{{ old('poste', $encadrant->poste) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Département <span class="text-danger">*</span></label>
                    <select name="departement_id" class="form-select" required>
                        @foreach($departements as $d)
                            <option value="{{ $d->id }}"
                                {{ $encadrant->departement_id==$d->id?'selected':'' }}>
                                {{ $d->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $encadrant->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Téléphone</label>
                    <input type="text" name="telephone" class="form-control"
                        value="{{ old('telephone', $encadrant->telephone) }}">
                </div>
            </div>
            <hr class="my-3">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-circle me-1"></i>Enregistrer
                </button>
                <a href="{{ route('encadrants.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection