<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaiementResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => (string) $this->id,
            'eleveId' => $this->eleve_id,
            'montant' => $this->montant,
            'datePaiement' => $this->date_paiement?->format('Y-m-d'),
            'modePaiement' => $this->mode_paiement,
            'reference' => $this->reference,
        ];
    }
}

