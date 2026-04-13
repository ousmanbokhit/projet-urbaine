@extends('layouts.app')
@section('title', 'Stagiaires')
@section('page-title', 'Stagiaires')
@section('breadcrumb')
    <li class="breadcrumb-item active">Stagiaires</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h5 class="mb-0 fw-bold">Liste des stagiaires</h5>
    @if(in_array(auth()->user()->role, ['admin','gestionnaire']))
    <a href="{{ route('stagiaires.create') }}" class="btn btn-success">
        <i class="bi bi-person-plus-fill me-1"></i> Nouveau stagiaire
    </a>
    @endif
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="recherche" class="form-control form-control-sm"
                    placeholder="Rechercher par nom, CIN, spécialité..."
                    value="{{ request('recherche') }}">
            </div>
            <div class="col-md-3">
                <select name="niveau_etude" class="form-select form-select-sm">
                    <option value="">Tous les niveaux</option>
                    @foreach(['Bac','Licence','Master','Ingénieur','Doctorat','Technicien'] as $n)
                        <option value="{{ $n }}" {{ request('niveau_etude') == $n ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-success"><i class="bi bi-search me-1"></i>Filtrer</button>
                <a href="{{ route('stagiaires.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Réinitialiser</a>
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
                        <th>Photo</th>
                        <th>Nom complet</th>
                        <th>CIN</th>
                        <th>Spécialité</th>
                        <th>Établissement</th>
                        <th>Niveau</th>
                        <th>Stages</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stagiaires as $s)
                    <tr>
                        <td>
                            @if($s->photo)
                                <img src="{{ asset('storage/' . $s->photo) }}" class="rounded-circle"
                                    width="36" height="36" style="object-fit:cover;">
                            @else
                                <div class="rounded-circle d-flex align-items-center justify-content-center
                                    text-white fw-bold"
                                    style="width:36px;height:36px;background:#006633;font-size:.75rem;">
                                    {{ strtoupper(substr($s->prenom,0,1) . substr($s->nom,0,1)) }}
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $s->nom_complet }}</td>
                        <td><code>{{ $s->cin }}</code></td>
                        <td>{{ $s->specialite }}</td>
                        <td>{{ $s->etablissement }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $s->niveau_etude }}</span></td>
                        <td><span class="badge bg-success">{{ $s->stages_count }}</span></td>
                        <td>
                            <a href="{{ route('stagiaires.show', $s) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(in_array(auth()->user()->role, ['admin','gestionnaire']))
                            <a href="{{ route('stagiaires.edit', $s) }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger"
                                onclick="confirmerSuppression('{{ route('stagiaires.destroy', $s) }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="bi bi-people fs-3 d-block mb-2"></i>Aucun stagiaire trouvé.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($stagiaires->hasPages())
    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $stagiaires->total() }} stagiaire(s)</small>
        {{ $stagiaires->links() }}
    </div>
    @endif
</div>

<form id="formSuppression" method="POST" style="display:none">
    @csrf @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
function confirmerSuppression(url) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce stagiaire ?')) {
        const f = document.getElementById('formSuppression');
        f.action = url; f.style.display = 'block'; f.submit();
    }
}
</script>
@endpush