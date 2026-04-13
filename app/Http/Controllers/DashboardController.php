<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Stagiaire;
use App\Models\Departement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStagiaires    = Stagiaire::count();
        $stagesEnCours      = Stage::enCours()->count();
        $stagesTerminesMois = Stage::termines()
            ->whereMonth('updated_at', now()->month)
            ->count();
        $totalStages        = Stage::count();

        $derniersStages = Stage::with(['stagiaire', 'departement', 'encadrant'])
            ->latest()
            ->take(5)
            ->get();

        $parType = Stage::select('type_stage', DB::raw('count(*) as total'))
            ->groupBy('type_stage')
            ->pluck('total', 'type_stage');

        $evolutionMensuelle = Stage::select(
            DB::raw('MONTH(date_debut) as mois'),
            DB::raw('YEAR(date_debut) as annee'),
            DB::raw('count(*) as total')
        )
        ->whereYear('date_debut', now()->year)
        ->groupBy('annee', 'mois')
        ->orderBy('mois')
        ->get()
        ->keyBy('mois');

        $moisLabels = [];
        $moisData   = [];
        for ($i = 1; $i <= 12; $i++) {
            $moisLabels[] = \Carbon\Carbon::create()->month($i)->locale('fr')->monthName;
            $moisData[]   = $evolutionMensuelle->get($i)?->total ?? 0;
        }

        return view('dashboard', compact(
            'totalStagiaires', 'stagesEnCours', 'stagesTerminesMois',
            'totalStages', 'derniersStages', 'parType', 'moisLabels', 'moisData'
        ));
    }
}