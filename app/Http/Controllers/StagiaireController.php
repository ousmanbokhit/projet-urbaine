<?php

namespace App\Http\Controllers;

use App\Models\Stagiaire;
use App\Http\Requests\StagiaireRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StagiaireController extends Controller
{
    public function index(Request $request)
    {
        $query = Stagiaire::withCount('stages');

        if ($request->filled('recherche')) {
            $query->recherche($request->recherche);
        }
        if ($request->filled('niveau_etude')) {
            $query->where('niveau_etude', $request->niveau_etude);
        }

        $stagiaires = $query->latest()->paginate(15)->withQueryString();

        return view('stagiaires.index', compact('stagiaires'));
    }

    public function create()
    {
        return view('stagiaires.create');
    }

    public function store(StagiaireRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        Stagiaire::create($data);

        return redirect()->route('stagiaires.index')
            ->with('success', 'Stagiaire ajouté avec succès.');
    }

    public function show(Stagiaire $stagiaire)
    {
        $stagiaire->load(['stages.departement', 'stages.encadrant', 'stages.documents']);
        return view('stagiaires.show', compact('stagiaire'));
    }

    public function edit(Stagiaire $stagiaire)
    {
        return view('stagiaires.edit', compact('stagiaire'));
    }

    public function update(StagiaireRequest $request, Stagiaire $stagiaire)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($stagiaire->photo) {
                Storage::disk('public')->delete($stagiaire->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $stagiaire->update($data);

        return redirect()->route('stagiaires.show', $stagiaire)
            ->with('success', 'Stagiaire modifié avec succès.');
    }

    public function destroy(Stagiaire $stagiaire)
    {
        $stagiaire->delete();
        return redirect()->route('stagiaires.index')
            ->with('success', 'Stagiaire supprimé avec succès.');
    }

    public function exportPdf(Stagiaire $stagiaire)
    {
        $stagiaire->load(['stages.departement', 'stages.encadrant']);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.fiche_stagiaire', compact('stagiaire'));
        return $pdf->download('fiche_' . $stagiaire->cin . '.pdf');
    }
}