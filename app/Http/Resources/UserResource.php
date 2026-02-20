<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'prenom' => $this->prenom,
            'phone' => $this->phone,
            'email' => $this->email,
            'adresse' => $this->adresse,
            'photoUrl' => $this->photo_url,
            'roles' => $this->getRoleNames(),
        ];
    }
}