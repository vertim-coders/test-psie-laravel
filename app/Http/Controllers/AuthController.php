<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $r)
    {
        // Validate the incoming request data
        // Create a new user
        // Generate an API token for the user
        // Return the user and token in the response
    }

    public function login(Request $r)
    {
        // Validate the incoming request data
        // Attempt to find the user by email
        // Verify the provided password
        // Generate an API token for the user
        // Return the user and token in the response
    }

    public function logout(Request $r)
    {
        // Revoke the user's current API token
        // Return a success response
    }
}
