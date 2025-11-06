<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterRequest $r)
    {
        // Validate the incoming request data
            $data = $r->validated();
        // Create a new user
            $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        // Generate an API token for the user
            $token = $user->createToken('api-token')->plainTextToken;
        // Return the user and token in the response
            return response()->json([
            'message' => 'Compte créé avec succès.',
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $r)
    {
        // Validate the incoming request data
            $credentials = $r->validated();
        // Attempt to find the user by email
            $user = User::where('email', $credentials['email'])->first();
        // Verify the provided password
            if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Email ou mot de passe incorrect.'], 401);
        }
        //optional: Revoke existing tokens
            $user->tokens()->delete();
        // Generate an API token for the user
            $token = $user->createToken('api-token')->plainTextToken;
        // Return the user and token in the response
            return response()->json([
            'message' => 'Connexion réussie.',
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $r)
    {
        // Revoke the user's current API token
            $r->user()->currentAccessToken()->delete();
        // Return a success response
            return response()->json(['message' => 'Déconnexion effectuée.']);
    }
}
