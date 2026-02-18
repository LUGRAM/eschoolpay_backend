<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use Illuminate\Http\Request;

class EleveController extends Controller
{
    public function index()
    {
        return Eleve::with('parent')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|unique:eleves',
            'nom' => 'required',
            'prenom' => 'required',
            'date_naissance' => 'required|date',
            'sexe' => 'required',
            'parent_id' => 'required|exists:parents,id',
        ]);

        return Eleve::create($validated);
    }

    public function show(Eleve $eleve)
    {
        return $eleve->load('parent', 'inscriptions');
    }

    public function update(Request $request, Eleve $eleve)
    {
        $eleve->update($request->all());
        return $eleve;
    }

    public function destroy(Eleve $eleve)
    {
        $eleve->delete();
        return response()->noContent();
    }
}

