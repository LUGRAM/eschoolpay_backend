<?php

namespace App\Http\Controllers\Api;

use App\Models\Ecole;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\EcoleResource;

class EcoleController extends Controller
{
    public function index()
    {
        return EcoleResource::collection(
            Ecole::orderBy('nom')->get()
        );
    }

    public function show($id)
    {
        return new EcoleResource(
            Ecole::with('classes')->findOrFail($id)
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string|max:100',
        ]);

        $ecole = Ecole::create($request->all());

        return new EcoleResource($ecole);
    }

    public function update(Request $request, $id)
    {
        $ecole = Ecole::findOrFail($id);

        $request->validate([
            'nom' => 'sometimes|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string|max:100',
        ]);

        $ecole->update($request->all());

        return new EcoleResource($ecole);
    }

    public function destroy($id)
    {
        Ecole::findOrFail($id)->delete();

        return response()->json([
            'message' => 'École supprimée avec succès'
        ]);
    }
}
