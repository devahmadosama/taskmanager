<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{


    public function register(UserRegisterRequest $request)
    {
        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     'email' => 'required|string|email|max:255|unique:users,email',
        //     'password' => 'required|string|min:8|confirmed',
        // ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'User registered successfully', 'user' => $user], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid login details'], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'User Login successfully',
            'user' => $user,
            'access_token' => $token,
        ], 201);
    }

    public function logout(Request $request)
    {
        // $request->user()->currentAccessToken()->delete();
        // $request->user()->tokens()->delete(); //remove all tokens
        $request->user()->currentAccessToken()->delete(); //remove current token
        return response()->json(['message' => 'User logged out successfully'], 200);
    }


    //

    public function getProfile(int $id)
    {
        $profile = User::findOrFail($id)->profile;
        return response()->json($profile);
    }

    public function getTasks(int $id)
    {
        $tasks = User::findOrFail($id)->tasks;
        return response()->json($tasks);
    }
}
