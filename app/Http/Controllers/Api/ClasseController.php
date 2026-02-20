<?php

namespace App\Http\Controllers\Api;

use App\Models\Classe;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ClasseResource;

class ClasseController extends Controller
{
    public function index()
    {
        return ClasseResource::collection(
            Classe::with(['niveau', 'ecole'])
                ->orderBy('nom')
                ->get()
        );
    }

    public function show($id)
    {
        return new ClasseResource(
            Classe::with(['niveau', 'ecole'])
                ->findOrFail($id)
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau_id' => 'required|exists:niveaux,id',
            'ecole_id' => 'required|exists:ecoles,id',
        ]);

        $classe = Classe::create($request->all());

        return new ClasseResource(
            $classe->load(['niveau', 'ecole'])
        );
    }

    public function update(Request $request, $id)
    {
        $classe = Classe::findOrFail($id);

        $request->validate([
            'nom' => 'sometimes|string|max:255',
            'niveau_id' => 'sometimes|exists:niveaux,id',
            'ecole_id' => 'sometimes|exists:ecoles,id',
        ]);

        $classe->update($request->all());

        return new ClasseResource(
            $classe->load(['niveau', 'ecole'])
        );
    }

    public function destroy($id)
    {
        Classe::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Classe supprimée avec succès'
        ]);
    }
    
    public function byEcole($ecoleId)
    {
        return ClasseResource::collection(
            Classe::with(['niveau', 'ecole'])
                ->where('ecole_id', $ecoleId)
                ->get()
        );
    }

}
