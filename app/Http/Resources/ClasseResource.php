<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClasseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,

            'niveau' => [
                'id' => $this->niveau?->id,
                'nom' => $this->niveau?->nom,
            ],

            'ecole' => [
                'id' => $this->ecole?->id,
                'nom' => $this->ecole?->nom,
            ],

            'createdAt' => $this->created_at?->toDateTimeString(),
        ];
    }
}
