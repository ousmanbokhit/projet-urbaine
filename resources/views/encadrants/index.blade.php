@extends('layouts.app')
@section('title','Encadrants')
@section('page-title','Encadrants')
@section('breadcrumb')
    <li class="breadcrumb-item active">Encadrants</li>
@endsection

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5 class="fw-bold mb-0">Encadrants</h5>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('encadrants.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-person-plus me-1"></i>Nouveau
    </a>
    @endif
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Encadrant</th>
                        <th>Poste</th>
                        <th>Département</th>
                        <th>Email</th>
                        <th>Stages</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($encadrants as $enc)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center
                                    text-white fw-bold"
                                    style="width:34px;height:34px;background:#006633;font-size:.75rem;flex-shrink:0;">
                                    {{ strtoupper(substr($enc->prenom,0,1).substr($enc->nom,0,1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $enc->nom_complet }}</div>
                                    <div class="text-muted" style="font-size:.75rem;">{{ $enc->telephone ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $enc->poste }}</td>
                        <td>{{ Str::limit($enc->departement->nom ?? '—', 30) }}</td>
                        <td>
                            <a href="mailto:{{ $enc->email }}" class="text-decoration-none">{{ $enc->email }}</a>
                        </td>
                        <td><span class="badge bg-success">{{ $enc->stages_count }}</span></td>
                        <td>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('encadrants.edit', $enc) }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('encadrants.destroy', $enc) }}"
                                style="display:inline" onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">Aucun encadrant.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection