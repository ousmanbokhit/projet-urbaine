<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use Illuminate\Http\Request;

class DepartementController extends Controller
{
    public function index()
    {
        $departements = Departement::withCount(['stages', 'encadrants'])->get();
        return view('departements.index', compact('departements'));
    }

    public function create()
    {
        return view('departements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'             => 'required|string|max:255',
            'description'     => 'nullable|string',
            'chef_departement'=> 'nullable|string|max:255',
        ]);
        Departement::create($request->all());
        return redirect()->route('departements.index')
            ->with('success', 'Département ajouté.');
    }

    public function edit(Departement $departement)
    {
        return view('departements.edit', compact('departement'));
    }

    public function update(Request $request, Departement $departement)
    {
        $request->validate([
            'nom'             => 'required|string|max:255',
            'description'     => 'nullable|string',
            'chef_departement'=> 'nullable|string|max:255',
        ]);
        $departement->update($request->all());
        return redirect()->route('departements.index')
            ->with('success', 'Département modifié.');
    }

    public function destroy(Departement $departement)
    {
        $departement->delete();
        return redirect()->route('departements.index')
            ->with('success', 'Département supprimé.');
    }
}