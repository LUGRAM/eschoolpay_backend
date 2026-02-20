<?php

namespace App\Http\Controllers\Api;

use App\Models\ParentProfile;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ParentProfileResource;

class ParentProfileController extends Controller
{
    public function show(Request $request)
    {
        $profile = $request->user()
            ->parentProfile()
            ->with('eleves')
            ->first();

        return new ParentProfileResource($profile);
    }

    public function update(Request $request)
    {
        $profile = $request->user()->parentProfile;

        $request->validate([
            'adresse' => 'nullable|string',
            'profession' => 'nullable|string',
        ]);

        $profile->update($request->only('adresse', 'profession'));

        return new ParentProfileResource($profile);
    }
}