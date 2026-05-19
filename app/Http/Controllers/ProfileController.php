<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function user_profile(int $user_id)
    {
        $user = User::where('id', $user_id)->first();

        if (!$user) {
            return response()->json(['status' => 404, 'message' => 'User Not Found!'], 404);
        }

        return new ProfileResource($user->profile);
    }

    public function store(ProfileRequest $request)
    {
        $user_id = Auth::user()->id;

        $validated = $request->validated();

        $validated['user_id'] = $user_id;

        if (Profile::where('user_id', $user_id)->first()) {
            return response()->json(['status' => 200, 'message' => 'this user ' . $user_id . 'Already have Profile'], 200);
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('/images', 'public');
            $validated['avatar'] = $path;
        }

        $profile = Profile::create($validated);

        return new ProfileResource($profile);
    }

    public function update(ProfileRequest $request, int $profile_id)
    {
        $user_id = Auth::user()->id;

        $validated = $request->validated();

        $validated['user_id'] = $user_id;

        $profile = Profile::where('id', $profile_id)->first();

        if (!$profile) {
            return response()->json(['status' => 404, 'message' => 'Profile Not Found'], 404);
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('/images', 'public');
            $validated['avatar'] = $path;
        }

        $profile->update($validated);

        return new ProfileResource($profile);
    }

    public function destroy(int $profile_id)
    {
        $profile = Profile::where('id', $profile_id)->first();

        if (!$profile) {
            return response()->json(['status' => 404, 'message' => 'Profile Not Found'], 404);
        }

        $profile->delete();

        return response()->json(['status' => 200, 'message' => 'Profile Deleted'], 200);
    }
}
