<?php

namespace App\Http\Controllers\Api;

use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AnneeScolaireController extends Controller
{
    public function index()
    {
        return response()->json(
            AnneeScolaire::orderByDesc('date_debut')->get()
        );
    }

    public function actives()
    {
        return response()->json(
            AnneeScolaire::where('active', true)->get()
        );
    }

    public function show($id)
    {
        $annee = AnneeScolaire::findOrFail($id);
        return response()->json($annee);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'libelle' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'active' => 'boolean',
        ]);

        $annee = AnneeScolaire::create($data);

        return response()->json($annee, 201);
    }

    public function update(Request $request, $id)
    {
        $annee = AnneeScolaire::findOrFail($id);

        $data = $request->validate([
            'libelle' => 'sometimes|string|max:255',
            'date_debut' => 'sometimes|date',
            'date_fin' => 'sometimes|date|after:date_debut',
            'active' => 'sometimes|boolean',
        ]);

        $annee->update($data);

        return response()->json($annee);
    }

    public function destroy($id)
    {
        $annee = AnneeScolaire::findOrFail($id);
        $annee->delete();

        return response()->json([
            'message' => 'Année scolaire supprimée'
        ]);
    }
}
