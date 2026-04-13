@extends('layouts.app')
@section('title','Nouveau stage')
@section('page-title','Nouveau stage')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stages.index') }}">Stages</a></li>
    <li class="breadcrumb-item active">Nouveau</li>
@endsection

@section('content')
<div class="card shadow-sm" style="max-width:800px;">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-plus-circle-fill text-success me-2"></i>Créer un stage
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('stages.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stagiaire <span class="text-danger">*</span></label>
                    <select name="stagiaire_id" class="form-select @error('stagiaire_id') is-invalid @enderror">
                        <option value="">Sélectionner un stagiaire...</option>
                        @foreach($stagiaires as $s)
                            <option value="{{ $s->id }}" {{ old('stagiaire_id')==$s->id?'selected':'' }}>
                                {{ $s->nom_complet }} — {{ $s->cin }}
                            </option>
                        @endforeach
                    </select>
                    @error('stagiaire_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Département <span class="text-danger">*</span></label>
                    <select name="departement_id" class="form-select @error('departement_id') is-invalid @enderror">
                        <option value="">Sélectionner un département...</option>
                        @foreach($departements as $d)
                            <option value="{{ $d->id }}" {{ old('departement_id')==$d->id?'selected':'' }}>{{ $d->nom }}</option>
                        @endforeach
                    </select>
                    @error('departement_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Encadrant <span class="text-danger">*</span></label>
                    <select name="encadrant_id" class="form-select @error('encadrant_id') is-invalid @enderror">
                        <option value="">Sélectionner un encadrant...</option>
                        @foreach($encadrants as $e)
                            <option value="{{ $e->id }}" {{ old('encadrant_id')==$e->id?'selected':'' }}>
                                {{ $e->nom_complet }} ({{ $e->departement->nom ?? '' }})
                            </option>
                        @endforeach
                    </select>
                    @error('encadrant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Type de stage <span class="text-danger">*</span></label>
                    <select name="type_stage" class="form-select @error('type_stage') is-invalid @enderror">
                        <option value="">Sélectionner...</option>
                        @foreach(['PFE','PFA','Observation','Immersion','Autre'] as $t)
                            <option value="{{ $t }}" {{ old('type_stage')==$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    @error('type_stage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Thème du stage <span class="text-danger">*</span></label>
                    <input type="text" name="theme" class="form-control @error('theme') is-invalid @enderror"
                        value="{{ old('theme') }}" placeholder="Intitulé du sujet de stage">
                    @error('theme')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Date de début <span class="text-danger">*</span></label>
                    <input type="date" name="date_debut"
                        class="form-control @error('date_debut') is-invalid @enderror"
                        value="{{ old('date_debut') }}">
                    @error('date_debut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Date de fin <span class="text-danger">*</span></label>
                    <input type="date" name="date_fin"
                        class="form-control @error('date_fin') is-invalid @enderror"
                        value="{{ old('date_fin') }}">
                    @error('date_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Statut</label>
                    <select name="statut" class="form-select">
                        @foreach(['En_attente','En_cours','Terminé','Annulé'] as $s)
                            <option value="{{ $s }}" {{ old('statut','En_attente')==$s?'selected':'' }}>
                                {{ str_replace('_',' ',$s) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="convention_signee"
                            value="1" {{ old('convention_signee')?'checked':'' }}>
                        <label class="form-check-label">Convention signée</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="rapport_remis"
                            value="1" {{ old('rapport_remis')?'checked':'' }}>
                        <label class="form-check-label">Rapport remis</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Note finale (/20)</label>
                    <input type="number" name="note_finale" class="form-control"
                        step="0.01" min="0" max="20" value="{{ old('note_finale') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Appréciation</label>
                    <textarea name="appreciation" class="form-control" rows="2">{{ old('appreciation') }}</textarea>
                </div>
            </div>
            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i>Enregistrer
                </button>
                <a href="{{ route('stages.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection