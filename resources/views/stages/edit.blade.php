@extends('layouts.app')
@section('title','Modifier le stage')
@section('page-title','Modifier le stage')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stages.index') }}">Stages</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="card shadow-sm" style="max-width:800px;">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-pencil-square text-warning me-2"></i>Modifier le stage
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('stages.update', $stage) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stagiaire</label>
                    <select name="stagiaire_id" class="form-select">
                        @foreach($stagiaires as $s)
                            <option value="{{ $s->id }}" {{ $stage->stagiaire_id==$s->id?'selected':'' }}>
                                {{ $s->nom_complet }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Département</label>
                    <select name="departement_id" class="form-select">
                        @foreach($departements as $d)
                            <option value="{{ $d->id }}" {{ $stage->departement_id==$d->id?'selected':'' }}>
                                {{ $d->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Encadrant</label>
                    <select name="encadrant_id" class="form-select">
                        @foreach($encadrants as $e)
                            <option value="{{ $e->id }}" {{ $stage->encadrant_id==$e->id?'selected':'' }}>
                                {{ $e->nom_complet }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Type de stage</label>
                    <select name="type_stage" class="form-select">
                        @foreach(['PFE','PFA','Observation','Immersion','Autre'] as $t)
                            <option value="{{ $t }}" {{ $stage->type_stage==$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Thème</label>
                    <input type="text" name="theme" class="form-control" value="{{ old('theme', $stage->theme) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Date de début</label>
                    <input type="date" name="date_debut" class="form-control"
                        value="{{ old('date_debut', $stage->date_debut?->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Date de fin</label>
                    <input type="date" name="date_fin" class="form-control"
                        value="{{ old('date_fin', $stage->date_fin?->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Statut</label>
                    <select name="statut" class="form-select">
                        @foreach(['En_attente','En_cours','Terminé','Annulé'] as $s)
                            <option value="{{ $s }}" {{ $stage->statut==$s?'selected':'' }}>
                                {{ str_replace('_',' ',$s) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="convention_signee"
                            value="1" {{ $stage->convention_signee?'checked':'' }}>
                        <label class="form-check-label">Convention signée</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="rapport_remis"
                            value="1" {{ $stage->rapport_remis?'checked':'' }}>
                        <label class="form-check-label">Rapport remis</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Note finale (/20)</label>
                    <input type="number" name="note_finale" class="form-control"
                        step="0.01" min="0" max="20" value="{{ old('note_finale', $stage->note_finale) }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Appréciation</label>
                    <textarea name="appreciation" class="form-control" rows="2">{{ old('appreciation', $stage->appreciation) }}</textarea>
                </div>
            </div>
            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-circle me-1"></i>Enregistrer
                </button>
                <a href="{{ route('stages.show', $stage) }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection