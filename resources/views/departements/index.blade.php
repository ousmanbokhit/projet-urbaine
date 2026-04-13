@extends('layouts.app')
@section('title','Départements')
@section('page-title','Départements')
@section('breadcrumb')
    <li class="breadcrumb-item active">Départements</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-bold">Départements</h5>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('departements.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Nouveau département
    </a>
    @endif
</div>

<div class="row g-3">
    @forelse($departements as $dept)
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-start gap-3">
                    <div style="width:44px;height:44px;border-radius:10px;background:#e6f2eb;
                        display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">
                        🏢
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">{{ $dept->nom }}</h6>
                        @if($dept->chef_departement)
                        <div class="text-muted small">
                            <i class="bi bi-person me-1"></i>{{ $dept->chef_departement }}
                        </div>
                        @endif
                        @if($dept->description)
                        <div class="text-muted small mt-1">{{ Str::limit($dept->description, 80) }}</div>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-3 mt-3" style="font-size:.8rem;">
                    <span><i class="bi bi-journal-text text-success me-1"></i>{{ $dept->stages_count }} stage(s)</span>
                    <span><i class="bi bi-person-badge text-success me-1"></i>{{ $dept->encadrants_count }} encadrant(s)</span>
                </div>
            </div>
            @if(auth()->user()->isAdmin())
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('departements.edit', $dept) }}" class="btn btn-warning btn-sm flex-fill">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <form method="POST" action="{{ route('departements.destroy', $dept) }}"
                    onsubmit="return confirm('Supprimer ce département ?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                </form>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="col-12"><p class="text-muted text-center">Aucun département.</p></div>
    @endforelse
</div>
@endsection