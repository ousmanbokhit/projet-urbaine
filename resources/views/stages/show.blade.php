@extends('layouts.app')
@section('title','Stage — '.$stage->theme)
@section('page-title','Détail du stage')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stages.index') }}">Stages</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($stage->theme, 40) }}</li>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="fw-bold">{{ $stage->theme }}</h5>
                    <span class="badge badge-{{ $stage->statut }} fs-6">{{ str_replace('_',' ',$stage->statut) }}</span>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted small">Stagiaire</div>
                        <a href="{{ route('stagiaires.show', $stage->stagiaire) }}"
                            class="fw-semibold text-decoration-none">
                            {{ $stage->stagiaire->nom_complet ?? '—' }}
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Encadrant</div>
                        <div class="fw-semibold">{{ $stage->encadrant->nom_complet ?? '—' }}</div>
                        <div class="text-muted" style="font-size:.8rem;">{{ $stage->encadrant->poste ?? '' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Département</div>
                        <div>{{ $stage->departement->nom ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Type</div>
                        <span class="badge bg-secondary">{{ $stage->type_stage }}</span>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted small">Date début</div>
                        <div>{{ $stage->date_debut?->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted small">Date fin</div>
                        <div>{{ $stage->date_fin?->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted small">Durée</div>
                        <div class="fw-semibold">{{ $stage->duree_jours }} jours</div>
                    </div>
                    @if($stage->note_finale)
                    <div class="col-sm-4">
                        <div class="text-muted small">Note finale</div>
                        <div class="fw-bold text-success fs-5">{{ $stage->note_finale }}/20</div>
                    </div>
                    @endif
                    @if($stage->appreciation)
                    <div class="col-12">
                        <div class="text-muted small">Appréciation</div>
                        <div>{{ $stage->appreciation }}</div>
                    </div>
                    @endif
                </div>
                <div class="d-flex gap-3 mt-3">
                    <div>
                        <i class="bi {{ $stage->convention_signee ? 'bi-check-circle-fill text-success' : 'bi-x-circle text-muted' }} me-1"></i>
                        Convention signée
                    </div>
                    <div>
                        <i class="bi {{ $stage->rapport_remis ? 'bi-check-circle-fill text-success' : 'bi-x-circle text-muted' }} me-1"></i>
                        Rapport remis
                    </div>
                </div>
            </div>
            @if(in_array(auth()->user()->role,['admin','gestionnaire']))
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('stages.edit', $stage) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
            </div>
            @endif
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-paperclip text-success me-2"></i>Documents
            </div>
            <div class="card-body">
                @if(in_array(auth()->user()->role,['admin','gestionnaire']))
                <form method="POST" action="{{ route('documents.store', $stage) }}"
                    enctype="multipart/form-data" class="row g-2 mb-3">
                    @csrf
                    <div class="col-md-4">
                        <select name="type_document" class="form-select form-select-sm">
                            @foreach(['Convention','Attestation','Rapport','Lettre_accueil','Autre'] as $t)
                                <option value="{{ $t }}">{{ str_replace('_',' ',$t) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="file" name="fichier" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-success btn-sm">
                            <i class="bi bi-upload me-1"></i>Uploader
                        </button>
                    </div>
                </form>
                @endif

                @forelse($stage->documents as $doc)
                <div class="d-flex align-items-center justify-content-between p-2 border rounded mb-2">
                    <div>
                        <i class="bi bi-file-earmark text-success me-2"></i>
                        {{ $doc->nom_fichier }}
                        <span class="badge bg-secondary ms-1">{{ str_replace('_',' ',$doc->type_document) }}</span>
                        <div class="text-muted" style="font-size:.75rem;">{{ $doc->date_upload?->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-download"></i>
                        </a>
                        @if(in_array(auth()->user()->role,['admin','gestionnaire']))
                        <form method="POST" action="{{ route('documents.destroy', $doc) }}"
                            onsubmit="return confirm('Supprimer ce document ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-2 mb-0">Aucun document joint.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Informations stagiaire</div>
            <div class="card-body" style="font-size:.875rem;">
                @php $s = $stage->stagiaire; @endphp
                <div class="text-center mb-3">
                    @if($s && $s->photo)
                        <img src="{{ asset('storage/'.$s->photo) }}" class="rounded-circle"
                            width="60" height="60" style="object-fit:cover;">
                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center
                            text-white fw-bold mx-auto"
                            style="width:60px;height:60px;background:#006633;">
                            {{ $s ? strtoupper(substr($s->prenom,0,1).substr($s->nom,0,1)) : '?' }}
                        </div>
                    @endif
                    <div class="fw-bold mt-2">{{ $s->nom_complet ?? '—' }}</div>
                    <div class="text-muted">{{ $s->specialite ?? '' }}</div>
                </div>
                @if($s)
                <div class="mb-1"><i class="bi bi-mortarboard text-success me-2"></i>{{ $s->niveau_etude }}</div>
                <div class="mb-1"><i class="bi bi-building text-success me-2"></i>{{ $s->etablissement }}</div>
                <div class="mb-1"><i class="bi bi-telephone text-success me-2"></i>{{ $s->telephone ?? '—' }}</div>
                <div><i class="bi bi-envelope text-success me-2"></i>{{ $s->email ?? '—' }}</div>
                <a href="{{ route('stagiaires.show', $s) }}" class="btn btn-outline-success btn-sm w-100 mt-3">
                    Voir la fiche complète
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection