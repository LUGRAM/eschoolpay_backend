<?php

namespace App\Http\Controllers\Api;

use App\Models\Eleve;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\EleveResource;

class EleveController extends Controller
{
    public function index()
    {
        return EleveResource::collection(
            Eleve::with('parentModel')
                ->orderBy('nom')
                ->get()
        );
    }

    public function show($id)
    {
        return new EleveResource(
            Eleve::with('parentModel')
                ->findOrFail($id)
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|string|max:50|unique:eleves',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'sexe' => 'required|in:M,F',
            'parent_model_id' => 'required|exists:parent_models,id',
        ]);

        $eleve = Eleve::create($request->all());

        return new EleveResource(
            $eleve->load('parentModel')
        );
    }

    public function update(Request $request, $id)
    {
        $eleve = Eleve::findOrFail($id);

        $request->validate([
            'matricule' => 'sometimes|string|max:50|unique:eleves,matricule,' . $eleve->id,
            'nom' => 'sometimes|string|max:100',
            'prenom' => 'sometimes|string|max:100',
            'date_naissance' => 'sometimes|date',
            'sexe' => 'sometimes|in:M,F',
            'parent_model_id' => 'sometimes|exists:parent_models,id',
        ]);

        $eleve->update($request->all());

        return new EleveResource(
            $eleve->load('parentModel')
        );
    }

    public function destroy($id)
    {
        Eleve::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Élève supprimé avec succès'
        ]);
    }
}
