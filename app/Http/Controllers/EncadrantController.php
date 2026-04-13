<?php

namespace App\Http\Controllers;

use App\Models\Encadrant;
use App\Models\Departement;
use Illuminate\Http\Request;

class EncadrantController extends Controller
{
    public function index()
    {
        $encadrants = Encadrant::with('departement')->withCount('stages')->get();
        return view('encadrants.index', compact('encadrants'));
    }

    public function create()
    {
        $departements = Departement::all();
        return view('encadrants.create', compact('departements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'            => 'required|string|max:100',
            'prenom'         => 'required|string|max:100',
            'poste'          => 'required|string|max:150',
            'email'          => 'required|email|unique:encadrants,email',
            'telephone'      => 'nullable|string|max:20',
            'departement_id' => 'required|exists:departements,id',
        ]);
        Encadrant::create($request->all());
        return redirect()->route('encadrants.index')
            ->with('success', 'Encadrant ajouté.');
    }

    public function edit(Encadrant $encadrant)
    {
        $departements = Departement::all();
        return view('encadrants.edit', compact('encadrant', 'departements'));
    }

    public function update(Request $request, Encadrant $encadrant)
    {
        $request->validate([
            'nom'            => 'required|string|max:100',
            'prenom'         => 'required|string|max:100',
            'poste'          => 'required|string|max:150',
            'email'          => 'required|email|unique:encadrants,email,' . $encadrant->id,
            'telephone'      => 'nullable|string|max:20',
            'departement_id' => 'required|exists:departements,id',
        ]);
        $encadrant->update($request->all());
        return redirect()->route('encadrants.index')
            ->with('success', 'Encadrant modifié.');
    }

    public function destroy(Encadrant $encadrant)
    {
        $encadrant->delete();
        return redirect()->route('encadrants.index')
            ->with('success', 'Encadrant supprimé.');
    }
}