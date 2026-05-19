<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('profile')->get();

        return UserResource::collection($users);
    }

    public function show(int $user_id)
    {
        $user = User::with('profile')->where('id', $user_id)->first();

        if (!$user) {
            return response()->json(['status' => 404, 'message' => 'User Not Found!'], 404);
        }

        return new UserResource($user);
    }

    public function update_role(Request $request, int $user_id)
    {
        $user = User::where('id', $user_id)->first();

        if (!$user) {
            return response()->json(['status' => 404, 'message' => 'User Not Found!'], 404);
        }

        $validate = $request->validate([
            'role' => 'required | int',
        ]);

        $user->update($validate);

        $user_role = $user->role == 0 ? 'User' : 'Admin';

        return response()->json(['status' => 200, 'message' => 'User now is ' . $user_role], 200);
    }

    public function destroy(int $user_id)
    {
        $user = User::with('profile')->where('id', $user_id)->first();

        if (!$user) {
            return response()->json(['status' => 404, 'message' => 'User Not Found!'], 404);
        }

        $user->delete();

        return response()->json(['status' => 201, 'message' => 'User Deleted.'], 200);
    }
}
