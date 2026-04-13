<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RapportController extends Controller
{
    public function index(Request $request)
    {
        $annee       = $request->get('annee', now()->year);
        $departement = $request->get('departement_id');

        $query = Stage::whereYear('date_debut', $annee);
        if ($departement) { $query->where('departement_id', $departement); }

        $totalStages    = $query->count();
        $dureeMoyenne   = round($query->avg('duree_jours') ?? 0);
        $tauxConvention = $totalStages > 0 ? round($query->where('convention_signee', true)->count() / $totalStages * 100) : 0;
        $tauxRapport    = $totalStages > 0 ? round($query->where('rapport_remis', true)->count() / $totalStages * 100) : 0;

        $departements = Departement::all();

        return view('rapports.index', compact(
            'totalStages', 'dureeMoyenne', 'tauxConvention', 'tauxRapport',
            'departements', 'annee'
        ));
    }

    public function statistiquesJson(Request $request)
    {
        $annee       = $request->get('annee', now()->year);
        $departement = $request->get('departement_id');

        $parDept = Stage::select('departements.nom', DB::raw('count(*) as total'))
            ->join('departements', 'stages.departement_id', '=', 'departements.id')
            ->whereYear('stages.date_debut', $annee)
            ->when($departement, fn($q) => $q->where('stages.departement_id', $departement))
            ->groupBy('departements.nom')
            ->pluck('total', 'nom');

        $parMois = Stage::select(DB::raw('MONTH(date_debut) as mois'), DB::raw('count(*) as total'))
            ->whereYear('date_debut', $annee)
            ->when($departement, fn($q) => $q->where('departement_id', $departement))
            ->groupBy('mois')
            ->orderBy('mois')
            ->pluck('total', 'mois');

        $moisData = [];
        for ($i = 1; $i <= 12; $i++) {
            $moisData[] = $parMois->get($i) ?? 0;
        }

        return response()->json([
            'parDepartement' => [
                'labels' => $parDept->keys(),
                'data'   => $parDept->values(),
            ],
            'parMois' => [
                'data' => $moisData,
            ],
        ]);
    }
}