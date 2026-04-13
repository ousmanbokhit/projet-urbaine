@extends('layouts.app')
@section('title','Stages')
@section('page-title','Stages')
@section('breadcrumb')
    <li class="breadcrumb-item active">Stages</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h5 class="mb-0 fw-bold">Liste des stages</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('stages.exporter', request()->query()) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
        </a>
        @if(in_array(auth()->user()->role,['admin','gestionnaire']))
        <a href="{{ route('stages.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Nouveau stage
        </a>
        @endif
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="recherche" class="form-control form-control-sm"
                    placeholder="Nom du stagiaire..." value="{{ request('recherche') }}">
            </div>
            <div class="col-md-2">
                <select name="statut" class="form-select form-select-sm">
                    <option value="">Tous statuts</option>
                    @foreach(['En_attente','En_cours','Terminé','Annulé'] as $s)
                        <option value="{{ $s }}" {{ request('statut')==$s?'selected':'' }}>{{ str_replace('_',' ',$s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="departement_id" class="form-select form-select-sm">
                    <option value="">Tous départements</option>
                    @foreach($departements as $d)
                        <option value="{{ $d->id }}" {{ request('departement_id')==$d->id?'selected':'' }}>
                            {{ Str::limit($d->nom,30) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="type_stage" class="form-select form-select-sm">
                    <option value="">Tous types</option>
                    @foreach(['PFE','PFA','Observation','Immersion','Autre'] as $t)
                        <option value="{{ $t }}" {{ request('type_stage')==$t?'selected':'' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-success"><i class="bi bi-search me-1"></i>Filtrer</button>
                <a href="{{ route('stages.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Stagiaire</th>
                        <th>Thème</th>
                        <th>Département</th>
                        <th>Encadrant</th>
                        <th>Période</th>
                        <th>Durée</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stages as $stage)
                    <tr>
                        <td>
                            <a href="{{ route('stagiaires.show', $stage->stagiaire) }}"
                                class="text-decoration-none fw-semibold">
                                {{ $stage->stagiaire->nom_complet ?? '—' }}
                            </a>
                        </td>
                        <td class="text-truncate" style="max-width:180px;">{{ $stage->theme }}</td>
                        <td style="font-size:.8rem;">{{ Str::limit($stage->departement->nom ?? '—', 25) }}</td>
                        <td style="font-size:.8rem;">{{ $stage->encadrant->nom_complet ?? '—' }}</td>
                        <td style="font-size:.78rem;">
                            {{ $stage->date_debut?->format('d/m/Y') }}<br>
                            {{ $stage->date_fin?->format('d/m/Y') }}
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $stage->duree_jours }}j</span></td>
                        <td><span class="badge bg-secondary">{{ $stage->type_stage }}</span></td>
                        <td>
                            @if(in_array(auth()->user()->role,['admin','gestionnaire']))
                            <div class="dropdown">
                                <button class="badge badge-{{ $stage->statut }} border-0 dropdown-toggle"
                                    style="cursor:pointer;" data-bs-toggle="dropdown">
                                    {{ str_replace('_',' ',$stage->statut) }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    @foreach(['En_attente','En_cours','Terminé','Annulé'] as $s)
                                    <li>
                                        <button class="dropdown-item"
                                            onclick="changerStatut({{ $stage->id }},'{{ $s }}')">
                                            {{ str_replace('_',' ',$s) }}
                                        </button>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @else
                                <span class="badge badge-{{ $stage->statut }}">{{ str_replace('_',' ',$stage->statut) }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('stages.show', $stage) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(in_array(auth()->user()->role,['admin','gestionnaire']))
                            <a href="{{ route('stages.edit', $stage) }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger"
                                onclick="confirmerSuppression('{{ route('stages.destroy',$stage) }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-4 text-muted">Aucun stage trouvé.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($stages->hasPages())
    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $stages->total() }} stage(s)</small>
        {{ $stages->links() }}
    </div>
    @endif
</div>

<form id="formSuppression" method="POST" style="display:none">@csrf @method('DELETE')</form>
@endsection

@push('scripts')
<script>
function confirmerSuppression(url) {
    if (confirm('Supprimer ce stage ?')) {
        const f = document.getElementById('formSuppression');
        f.action = url; f.style.display='block'; f.submit();
    }
}
function changerStatut(id, statut) {
    fetch(`/stages/${id}/statut`, {
        method: 'PATCH',
        headers: {
            'Content-Type':'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
        },
        body: JSON.stringify({ statut })
    }).then(() => location.reload());
}
</script>
@endpush