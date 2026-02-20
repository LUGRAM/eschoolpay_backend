<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EleveResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'matricule' => $this->matricule,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'dateNaissance' => $this->date_naissance?->format('Y-m-d'),
            'sexe' => $this->sexe,
            'photo' => $this->photo,

            'parentModel' => $this->parentModel ? [
                'id' => $this->parentModel->id,
                'nom' => $this->parentModel->nom,
            ] : null,
        ];
    }
}
