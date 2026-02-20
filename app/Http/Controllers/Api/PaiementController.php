<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Filament\Resources\PaiementResource;
use App\Models\Paiement;
use App\Models\ParentModel;

class PaiementController extends Controller
{
    public function index(Request $request)
    {
        $query = Paiement::query()->with('eleve');

        if (!$request->user()->is_admin) {
            $ParentModel = ParentModel::where('user_id', $request->user()->id)->firstOrFail();
            $query->whereHas('eleve', fn($q) => $q->where('ParentModel_id', $ParentModel->id));
        }

        return PaiementResource::collection($query->paginate(20));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->is_admin, 403);

        $data = $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|string',
        ]);

        return new PaiementResource(Paiement::create($data));
    }
}

