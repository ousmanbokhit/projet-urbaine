@extends('layouts.app')
@section('title','Rapports & Statistiques')
@section('page-title','Rapports & Statistiques')
@section('breadcrumb')
    <li class="breadcrumb-item active">Rapports</li>
@endsection

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Année</label>
                <select name="annee" class="form-select form-select-sm">
                    @for($y = date('Y'); $y >= date('Y')-4; $y--)
                        <option value="{{ $y }}" {{ $annee==$y?'selected':'' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small mb-1">Département</label>
                <select name="departement_id" class="form-select form-select-sm">
                    <option value="">Tous les départements</option>
                    @foreach($departements as $d)
                        <option value="{{ $d->id }}" {{ request('departement_id')==$d->id?'selected':'' }}>
                            {{ Str::limit($d->nom,40) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-success btn-sm">
                    <i class="bi bi-funnel me-1"></i>Filtrer
                </button>
                <a href="{{ route('rapports.index') }}" class="btn btn-outline-secondary btn-sm ms-1">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm text-center p-3">
            <div style="font-size:2.2rem;font-weight:700;color:#006633;">{{ $totalStages }}</div>
            <div class="text-muted small">Total stages</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm text-center p-3">
            <div style="font-size:2.2rem;font-weight:700;color:#1d4ed8;">{{ $dureeMoyenne }}</div>
            <div class="text-muted small">Durée moyenne (jours)</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm text-center p-3">
            <div style="font-size:2.2rem;font-weight:700;color:#ca8a04;">{{ $tauxConvention }}%</div>
            <div class="text-muted small">Taux convention signée</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm text-center p-3">
            <div style="font-size:2.2rem;font-weight:700;color:#9d174d;">{{ $tauxRapport }}%</div>
            <div class="text-muted small">Taux rapport remis</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-bar-chart-fill text-success me-2"></i>Stages par département
            </div>
            <div class="card-body">
                <canvas id="chartDept" height="160"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-graph-up text-success me-2"></i>Évolution mensuelle {{ $annee }}
            </div>
            <div class="card-body">
                <canvas id="chartMois" height="160"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const url = "{{ route('rapports.stats', request()->query()) }}";
fetch(url).then(r => r.json()).then(data => {
    new Chart(document.getElementById('chartDept'), {
        type: 'bar',
        data: {
            labels: data.parDepartement.labels,
            datasets: [{
                label: 'Stages',
                data: data.parDepartement.data,
                backgroundColor: '#006633',
                borderRadius: 6,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { x: { ticks: { font: { size: 10 }, maxRotation: 30 } }, y: { beginAtZero: true } }
        }
    });

    const moisLabels = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
    new Chart(document.getElementById('chartMois'), {
        type: 'line',
        data: {
            labels: moisLabels,
            datasets: [{
                label: 'Stages',
                data: data.parMois.data,
                borderColor: '#006633',
                backgroundColor: 'rgba(0,102,51,.08)',
                fill: true, tension: .4,
                pointBackgroundColor: '#006633',
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>
@endpush