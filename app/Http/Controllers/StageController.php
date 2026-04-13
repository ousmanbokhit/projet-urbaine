<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Stagiaire;
use App\Models\Departement;
use App\Models\Encadrant;
use App\Http\Requests\StageRequest;
use App\Notifications\StageTermineNotification;
use Illuminate\Http\Request;

class StageController extends Controller
{
    public function index(Request $request)
    {
        $query = Stage::with(['stagiaire', 'departement', 'encadrant']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('departement_id')) {
            $query->where('departement_id', $request->departement_id);
        }
        if ($request->filled('type_stage')) {
            $query->where('type_stage', $request->type_stage);
        }
        if ($request->filled('date_debut')) {
            $query->where('date_debut', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->where('date_fin', '<=', $request->date_fin);
        }
        if ($request->filled('recherche')) {
            $query->whereHas('stagiaire', function ($q) use ($request) {
                $q->where('nom', 'like', '%' . $request->recherche . '%')
                  ->orWhere('prenom', 'like', '%' . $request->recherche . '%');
            });
        }

        $stages       = $query->latest()->paginate(15)->withQueryString();
        $departements = Departement::all();

        return view('stages.index', compact('stages', 'departements'));
    }

    public function create()
    {
        $stagiaires   = Stagiaire::orderBy('nom')->get();
        $departements = Departement::all();
        $encadrants   = Encadrant::with('departement')->get();
        return view('stages.create', compact('stagiaires', 'departements', 'encadrants'));
    }

    public function store(StageRequest $request)
    {
        Stage::create($request->validated());
        return redirect()->route('stages.index')
            ->with('success', 'Stage créé avec succès.');
    }

    public function show(Stage $stage)
    {
        $stage->load(['stagiaire', 'departement', 'encadrant', 'documents']);
        return view('stages.show', compact('stage'));
    }

    public function edit(Stage $stage)
    {
        $stagiaires   = Stagiaire::orderBy('nom')->get();
        $departements = Departement::all();
        $encadrants   = Encadrant::with('departement')->get();
        return view('stages.edit', compact('stage', 'stagiaires', 'departements', 'encadrants'));
    }

    public function update(StageRequest $request, Stage $stage)
    {
        $ancienStatut = $stage->statut;
        $stage->update($request->validated());

        if ($ancienStatut !== 'Terminé' && $stage->statut === 'Terminé') {
            $admins = \App\Models\User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new StageTermineNotification($stage));
            }
        }

        return redirect()->route('stages.show', $stage)
            ->with('success', 'Stage modifié avec succès.');
    }

    public function destroy(Stage $stage)
    {
        $stage->delete();
        return redirect()->route('stages.index')
            ->with('success', 'Stage supprimé avec succès.');
    }

    public function changerStatut(Request $request, Stage $stage)
    {
        $request->validate([
            'statut' => 'required|in:En_attente,En_cours,Terminé,Annulé',
        ]);

        $ancienStatut = $stage->statut;
        $stage->update(['statut' => $request->statut]);

        if ($ancienStatut !== 'Terminé' && $request->statut === 'Terminé') {
            $admins = \App\Models\User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new StageTermineNotification($stage));
            }
        }

        return response()->json(['success' => true, 'statut' => $stage->statut]);
    }

    public function exporterListe(Request $request)
    {
        $query = Stage::with(['stagiaire', 'departement', 'encadrant']);

        if ($request->filled('statut'))         { $query->where('statut', $request->statut); }
        if ($request->filled('departement_id')) { $query->where('departement_id', $request->departement_id); }
        if ($request->filled('type_stage'))     { $query->where('type_stage', $request->type_stage); }

        $stages   = $query->get();
        $filename = 'stages_' . now()->format('Ymd_His') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($stages) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, ['ID','Stagiaire','Thème','Département','Encadrant',
                            'Début','Fin','Durée (j)','Type','Statut',
                            'Convention','Rapport','Note'], ';');
            foreach ($stages as $s) {
                fputcsv($file, [
                    $s->id,
                    $s->stagiaire->nom_complet ?? '',
                    $s->theme,
                    $s->departement->nom ?? '',
                    $s->encadrant->nom_complet ?? '',
                    $s->date_debut?->format('d/m/Y'),
                    $s->date_fin?->format('d/m/Y'),
                    $s->duree_jours,
                    $s->type_stage,
                    $s->statut,
                    $s->convention_signee ? 'Oui' : 'Non',
                    $s->rapport_remis     ? 'Oui' : 'Non',
                    $s->note_finale ?? '',
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}