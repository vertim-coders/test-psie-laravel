<?php

namespace App\Http\Controllers;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    
public function register(Request $request)
{
    try {
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'sometimes|in:admin,candidate', 
        ]);

       
        $role = $validated['role'] ?? 'candidate';

        
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Inscription réussie !',
        ], 201);

    } catch (ValidationException $e) {
       
        return response()->json([
            'success' => false,
            'errors' => $e->errors(),
        ], 422);
    }
}

    // Login
  public function login(Request $request)
{
    try {
     
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        
        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiants invalides'
            ], 401);
        }

        
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie !',
            'token' => $token,
        
        ], 200);

    } catch (ValidationException $e) {
        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ], 422);
    }
}



    // Logout
    public function logout(Request $request)
    {
    
        $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie !'
        ]);
    }

}



