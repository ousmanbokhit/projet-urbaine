<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function store(Request $request, Stage $stage)
    {
        $request->validate([
            'fichier'       => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'type_document' => 'required|in:Convention,Attestation,Rapport,Lettre_accueil,Autre',
        ]);

        $file   = $request->file('fichier');
        $chemin = $file->store("documents/{$stage->id}", 'public');

        Document::create([
            'stage_id'      => $stage->id,
            'type_document' => $request->type_document,
            'nom_fichier'   => $file->getClientOriginalName(),
            'chemin'        => $chemin,
            'date_upload'   => now(),
        ]);

        return back()->with('success', 'Document uploadé avec succès.');
    }

    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->chemin);
        $document->delete();
        return back()->with('success', 'Document supprimé.');
    }

    public function download(Document $document)
    {
        if (!Storage::disk('public')->exists($document->chemin)) {
            abort(404, 'Fichier introuvable.');
        }
        return Storage::disk('public')->download($document->chemin, $document->nom_fichier);
    }
}