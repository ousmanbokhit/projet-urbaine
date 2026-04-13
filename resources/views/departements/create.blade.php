@extends('layouts.app')
@section('title','Nouveau département')
@section('page-title','Nouveau département')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('departements.index') }}">Départements</a></li>
    <li class="breadcrumb-item active">Nouveau</li>
@endsection

@section('content')
<div class="card shadow-sm" style="max-width:600px;">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-building text-success me-2"></i>Ajouter un département
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('departements.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Chef de département</label>
                <input type="text" name="chef_departement" class="form-control"
                    value="{{ old('chef_departement') }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i>Enregistrer
                </button>
                <a href="{{ route('departements.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection