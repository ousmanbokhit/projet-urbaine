@extends('layouts.app')
@section('title', $stagiaire->nom_complet)
@section('page-title', 'Fiche stagiaire')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stagiaires.index') }}">Stagiaires</a></li>
    <li class="breadcrumb-item active">{{ $stagiaire->nom_complet }}</li>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card shadow-sm text-center p-4">
            @if($stagiaire->photo)
                <img src="{{ asset('storage/' . $stagiaire->photo) }}" class="rounded-circle mx-auto mb-3"
                    width="100" height="100" style="object-fit:cover;">
            @else
                <div class="rounded-circle d-flex align-items-center justify-content-center
                    text-white fw-bold mx-auto mb-3"
                    style="width:100px;height:100px;background:#006633;font-size:2rem;">
                    {{ strtoupper(substr($stagiaire->prenom,0,1) . substr($stagiaire->nom,0,1)) }}
                </div>
            @endif
            <h5 class="fw-bold mb-1">{{ $stagiaire->nom_complet }}</h5>
            <p class="text-muted mb-2">{{ $stagiaire->specialite }}</p>
            <span class="badge" style="background:#006633;">{{ $stagiaire->niveau_etude }}</span>
            <hr>
            <div class="text-start" style="font-size:.875rem;">
                <div class="mb-2"><i class="bi bi-person-vcard text-success me-2"></i><strong>CIN :</strong> {{ $stagiaire->cin }}</div>
                <div class="mb-2"><i class="bi bi-telephone text-success me-2"></i>{{ $stagiaire->telephone ?? '—' }}</div>
                <div class="mb-2"><i class="bi bi-envelope text-success me-2"></i>{{ $stagiaire->email ?? '—' }}</div>
                <div class="mb-2"><i class="bi bi-geo-alt text-success me-2"></i>{{ $stagiaire->adresse ?? '—' }}</div>
                <div class="mb-2"><i class="bi bi-calendar3 text-success me-2"></i>{{ $stagiaire->date_naissance?->format('d/m/Y') }}</div>
                <div><i class="bi bi-building text-success me-2"></i>{{ $stagiaire->etablissement }}</div>
            </div>
            <div class="d-grid gap-2 mt-3">
                @if(in_array(auth()->user()->role, ['admin','gestionnaire']))
                <a href="{{ route('stagiaires.edit', $stagiaire) }}" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                @endif
                <a href="{{ route('stagiaires.pdf', $stagiaire) }}" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Télécharger fiche PDF
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-stages">
                    <i class="bi bi-journal-text me-1"></i>Stages ({{ $stagiaire->stages->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-documents">
                    <i class="bi bi-paperclip me-1"></i>Documents
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="tab-stages">
                @forelse($stagiaire->stages as $stage)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $stage->theme }}</h6>
                                <div class="text-muted" style="font-size:.8rem;">
                                    <i class="bi bi-building me-1"></i>{{ $stage->departement->nom ?? '—' }}
                                    &nbsp;|&nbsp;
                                    <i class="bi bi-person-badge me-1"></i>{{ $stage->encadrant->nom_complet ?? '—' }}
                                </div>
                            </div>
                            <span class="badge badge-{{ $stage->statut }}">{{ str_replace('_',' ',$stage->statut) }}</span>
                        </div>
                        <div class="mt-2 d-flex flex-wrap gap-3" style="font-size:.8rem;">
                            <span><i class="bi bi-calendar-range text-success me-1"></i>
                                {{ $stage->date_debut?->format('d/m/Y') }} → {{ $stage->date_fin?->format('d/m/Y') }}
                            </span>
                            <span><i class="bi bi-clock text-success me-1"></i>{{ $stage->duree_jours }} jours</span>
                            <span><i class="bi bi-tag text-success me-1"></i>{{ $stage->type_stage }}</span>
                            @if($stage->note_finale)
                            <span><i class="bi bi-star-fill text-warning me-1"></i>{{ $stage->note_finale }}/20</span>
                            @endif
                        </div>
                        <a href="{{ route('stages.show', $stage) }}" class="btn btn-outline-primary btn-sm mt-2">
                            Voir le stage <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-journal-x fs-3 d-block mb-2"></i>Aucun stage enregistré.
                </div>
                @endforelse
            </div>

            <div class="tab-pane fade" id="tab-documents">
                @php $docs = $stagiaire->stages->flatMap->documents; @endphp
                @forelse($docs as $doc)
                <div class="d-flex align-items-center justify-content-between p-3 border rounded mb-2">
                    <div>
                        <i class="bi bi-file-earmark-text text-success me-2"></i>
                        <strong>{{ $doc->nom_fichier }}</strong>
                        <span class="badge bg-secondary ms-2">{{ $doc->type_document }}</span>
                        <div class="text-muted" style="font-size:.75rem;">{{ $doc->date_upload?->format('d/m/Y H:i') }}</div>
                    </div>
                    <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-download"></i>
                    </a>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-folder2-open fs-3 d-block mb-2"></i>Aucun document disponible.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection