<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'eleve' => [
                'id' => $this->eleve?->id,
                'nom' => $this->eleve?->nom,
                'prenom' => $this->eleve?->prenom,
            ],

            'classe' => [
                'id' => $this->classe?->id,
                'nom' => $this->classe?->nom,
            ],

            'anneeScolaire' => [
                'id' => $this->anneeScolaire?->id,
                'libelle' => $this->anneeScolaire?->libelle,
            ],

            'dateInscription' => $this->date_inscription?->format('Y-m-d'),
            'fraisInscription' => $this->frais_inscription,
        ];
    }
}
