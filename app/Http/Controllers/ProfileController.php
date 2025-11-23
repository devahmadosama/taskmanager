<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{

    public function show($id)
    {
        $user_id = Auth::user()->id;
        if ($user_id !== (int)$id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the profile
        $profile = Profile::where('user_id', $id)->firstOrFail();
        return response()->json($profile, 200);
    }



    public function store(StoreProfileRequest $request)
    {
        $user_id = Auth::user()->id;
        $validatedData = $request->validated();
        $validatedData['user_id'] = $user_id;

        if (Profile::where('user_id', $user_id)->exists()) {
            return response()->json(['message' => 'Profile already exists for this user'], 409);
        }

        $profile = Profile::create($validatedData);

        return response()->json($profile, 201);
    }



    public function update(UpdateProfileRequest $request, $id)
    {
        $user_id = Auth::user()->id;
        $profile = Profile::findOrFail($id);
        $profile_user_id = $profile->user_id;
        if ($user_id !== $profile_user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the profile

        $validatedData = $request->validated();
        $validatedData['user_id'] = $user_id;

        $profile->update($validatedData);
        return response()->json($profile, 200);
    }

    public function destroy($id)
    {
        $user_id = Auth::user()->id;
        $profile = Profile::findOrFail($id);
        $profile_user_id = $profile->user_id;
        if ($user_id !== $profile_user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        } // Check if the authenticated user is the owner of the profile
        $profile->delete();
        return response()->json('null', 204);
    }
}
