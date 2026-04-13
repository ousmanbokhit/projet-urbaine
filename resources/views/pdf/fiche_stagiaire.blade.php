<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#333; margin:0; padding:20px; }
        .header { border-bottom:3px solid #006633; padding-bottom:12px; margin-bottom:20px; display:table; width:100%; }
        .header-left { display:table-cell; vertical-align:middle; }
        .header-right { display:table-cell; text-align:right; vertical-align:middle; }
        h1 { color:#006633; font-size:18px; margin:0 0 4px; }
        h2 { color:#006633; font-size:13px; margin:16px 0 8px; border-left:4px solid #006633; padding-left:8px; }
        table { width:100%; border-collapse:collapse; margin-bottom:12px; }
        th { background:#006633; color:#fff; padding:6px 8px; text-align:left; font-size:10px; }
        td { padding:5px 8px; border-bottom:1px solid #eee; }
        tr:nth-child(even) td { background:#f9f9f9; }
        .badge { display:inline-block; padding:2px 8px; border-radius:4px; font-size:9px; font-weight:bold; }
        .badge-success { background:#d1fae5; color:#065f46; }
        .badge-primary { background:#dbeafe; color:#1e40af; }
        .badge-secondary { background:#f3f4f6; color:#374151; }
        .badge-danger  { background:#fee2e2; color:#991b1b; }
        .footer { margin-top:30px; border-top:1px solid #ddd; padding-top:10px;
            font-size:9px; color:#888; text-align:center; }
        .info-grid { display:table; width:100%; }
        .info-col { display:table-cell; width:50%; vertical-align:top; padding-right:10px; }
        .info-row { margin-bottom:6px; }
        .info-label { color:#666; font-size:9px; text-transform:uppercase; }
        .info-value { font-weight:bold; }
    </style>
</head>
<body>
<div class="header">
    <div class="header-left">
        <h1>🏛️ Agence Urbaine d'Oujda</h1>
        <div style="color:#555;">Direction des Ressources Humaines</div>
    </div>
    <div class="header-right">
        <div style="font-size:16px;font-weight:bold;color:#006633;">FICHE STAGIAIRE</div>
        <div style="color:#888;">Généré le {{ now()->format('d/m/Y à H:i') }}</div>
    </div>
</div>

<h2>Informations personnelles</h2>
<div class="info-grid">
    <div class="info-col">
        <div class="info-row">
            <div class="info-label">Nom complet</div>
            <div class="info-value">{{ $stagiaire->nom_complet }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">CIN</div>
            <div class="info-value">{{ $stagiaire->cin }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Date de naissance</div>
            <div class="info-value">{{ $stagiaire->date_naissance?->format('d/m/Y') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Téléphone</div>
            <div class="info-value">{{ $stagiaire->telephone ?? '—' }}</div>
        </div>
    </div>
    <div class="info-col">
        <div class="info-row">
            <div class="info-label">Email</div>
            <div class="info-value">{{ $stagiaire->email ?? '—' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Niveau d'étude</div>
            <div class="info-value">{{ $stagiaire->niveau_etude }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Établissement</div>
            <div class="info-value">{{ $stagiaire->etablissement }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Spécialité</div>
            <div class="info-value">{{ $stagiaire->specialite }}</div>
        </div>
    </div>
</div>

<h2>Historique des stages ({{ $stagiaire->stages->count() }})</h2>
@if($stagiaire->stages->count() > 0)
<table>
    <thead>
        <tr>
            <th>Thème</th>
            <th>Département</th>
            <th>Type</th>
            <th>Période</th>
            <th>Durée</th>
            <th>Statut</th>
            <th>Note</th>
        </tr>
    </thead>
    <tbody>
        @foreach($stagiaire->stages as $stage)
        <tr>
            <td>{{ $stage->theme }}</td>
            <td>{{ $stage->departement->nom ?? '—' }}</td>
            <td>{{ $stage->type_stage }}</td>
            <td>{{ $stage->date_debut?->format('d/m/Y') }} → {{ $stage->date_fin?->format('d/m/Y') }}</td>
            <td>{{ $stage->duree_jours }}j</td>
            <td>
                @php
                    $badgeClass = match($stage->statut) {
                        'En_cours' => 'primary', 'Terminé' => 'success',
                        'Annulé' => 'danger', default => 'secondary'
                    };
                @endphp
                <span class="badge badge-{{ $badgeClass }}">{{ str_replace('_',' ',$stage->statut) }}</span>
            </td>
            <td>{{ $stage->note_finale ? $stage->note_finale.'/20' : '—' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>Aucun stage enregistré.</p>
@endif

<div class="footer">
    Agence Urbaine d'Oujda — Document généré automatiquement — Confidentiel
</div>
</body>
</html>