<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;


class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'phone' => [
                'required',
                'string',
                'min:9',
                'max:12',
                Rule::unique('users', 'phone'),
            ],
       ]);
        
       $generatedPassword = Str::random(8);

        $user = User::create([
            'name'     => 'Parent #' . Str::upper(Str::random(length: 7)),
            'phone'    => $request->phone,
            //'email'    => $request->email,
            'password' => Hash::make($generatedPassword),
        ]);

        $user->assignRole('parent_role');
        $user->parentProfile()->create([]);
        
        $token = $user->createToken('eschoolpay')->accessToken;

        return response()->json([
            'user'  => new UserResource($user),
            'token' => $token,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone'    => 'required|string',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (! $user) {
            return response()->json([
                'message' => 'Utilisateur introuvable'
            ], 404);
        }

        $token = $user->createToken('eschoolpay')->accessToken;

        return response()->json([
            'user'  => new UserResource($user),
            'token' => $token,
        ]);
    }

    public function me(Request $request)
    {
        return new UserResource($request->user());
    }


    public function logout(Request $request): JsonResponse
    {
        /** @var \Laravel\Passport\Token $token */
        $token = $request->user()->token();

        if ($token) {
            $token->revoke();
        }

        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }
}