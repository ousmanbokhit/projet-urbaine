@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#e6f2eb;
                    display:flex;align-items:center;justify-content:center;font-size:1.4rem;">
                    <i class="bi bi-people-fill" style="color:#006633;"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Total Stagiaires</div>
                    <div class="fw-bold fs-4">{{ $totalStagiaires }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#dbeafe;
                    display:flex;align-items:center;justify-content:center;font-size:1.4rem;">
                    <i class="bi bi-journal-check" style="color:#1d4ed8;"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Stages en cours</div>
                    <div class="fw-bold fs-4">{{ $stagesEnCours }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#fef9c3;
                    display:flex;align-items:center;justify-content:center;font-size:1.4rem;">
                    <i class="bi bi-calendar-check" style="color:#ca8a04;"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Terminés ce mois</div>
                    <div class="fw-bold fs-4">{{ $stagesTerminesMois }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#fce7f3;
                    display:flex;align-items:center;justify-content:center;font-size:1.4rem;">
                    <i class="bi bi-archive" style="color:#9d174d;"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Total Stages</div>
                    <div class="fw-bold fs-4">{{ $totalStages }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-graph-up-arrow text-success me-2"></i>Évolution des stages ({{ date('Y') }})
            </div>
            <div class="card-body">
                <canvas id="chartMensuel" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-pie-chart-fill text-success me-2"></i>Par type de stage
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="chartTypes" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <span class="fw-semibold"><i class="bi bi-clock-history text-success me-2"></i>Derniers stages ajoutés</span>
        <a href="{{ route('stages.index') }}" class="btn btn-sm btn-outline-success">Voir tout</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Stagiaire</th>
                        <th>Thème</th>
                        <th>Département</th>
                        <th>Période</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($derniersStages as $stage)
                    <tr>
                        <td>
                            <a href="{{ route('stagiaires.show', $stage->stagiaire) }}" class="text-decoration-none fw-semibold">
                                {{ $stage->stagiaire->nom_complet ?? '—' }}
                            </a>
                        </td>
                        <td class="text-truncate" style="max-width:220px;">{{ $stage->theme }}</td>
                        <td>{{ $stage->departement->nom ?? '—' }}</td>
                        <td style="font-size:.8rem;">
                            {{ $stage->date_debut?->format('d/m/Y') }} → {{ $stage->date_fin?->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $stage->statut }}">{{ str_replace('_', ' ', $stage->statut) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Aucun stage enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartMensuel'), {
    type: 'line',
    data: {
        labels: {!! json_encode($moisLabels) !!},
        datasets: [{
            label: 'Stages',
            data: {!! json_encode($moisData) !!},
            borderColor: '#006633',
            backgroundColor: 'rgba(0,102,51,.08)',
            fill: true, tension: .4,
            pointBackgroundColor: '#006633',
        }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

const parType = {!! json_encode($parType) !!};
new Chart(document.getElementById('chartTypes'), {
    type: 'doughnut',
    data: {
        labels: Object.keys(parType),
        datasets: [{ data: Object.values(parType),
            backgroundColor: ['#006633','#1d4ed8','#ca8a04','#9d174d','#6b7280'] }]
    },
    options: { plugins: { legend: { position: 'bottom' } }, cutout: '60%' }
});
</script>
@endpush