<?php

namespace App\Http\Controllers\Api;

use App\Models\Inscription;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\InscriptionResource;

class InscriptionController extends Controller
{
    public function index()
    {
        return InscriptionResource::collection(
            Inscription::with(['eleve', 'classe', 'anneeScolaire'])
                ->orderByDesc('date_inscription')
                ->get()
        );
    }

    public function show($id)
    {
        return new InscriptionResource(
            Inscription::with(['eleve', 'classe', 'anneeScolaire'])
                ->findOrFail($id)
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'date_inscription' => 'required|date',
            'frais_inscription' => 'required|numeric|min:0',
        ]);

        $inscription = Inscription::create($request->all());

        return new InscriptionResource(
            $inscription->load(['eleve', 'classe', 'anneeScolaire'])
        );
    }

    public function update(Request $request, $id)
    {
        $inscription = Inscription::findOrFail($id);

        $request->validate([
            'eleve_id' => 'sometimes|exists:eleves,id',
            'classe_id' => 'sometimes|exists:classes,id',
            'annee_scolaire_id' => 'sometimes|exists:annee_scolaires,id',
            'date_inscription' => 'sometimes|date',
            'frais_inscription' => 'sometimes|numeric|min:0',
        ]);

        $inscription->update($request->all());

        return new InscriptionResource(
            $inscription->load(['eleve', 'classe', 'anneeScolaire'])
        );
    }

    public function destroy($id)
    {
        Inscription::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Inscription supprimée avec succès'
        ]);
    }

    public function byEleve($eleveId)
    {
        return InscriptionResource::collection(
            Inscription::with(['classe', 'anneeScolaire'])
                ->where('eleve_id', $eleveId)
                ->get()
        );
}

}
