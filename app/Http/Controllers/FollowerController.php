<?php

namespace App\Http\Controllers;

use App\Models\User;

class FollowerController extends Controller
{
    public function toggleFollow(User $user)
    {
        $user->followers()->toggle(auth()->user());

        return response()->json([
            'followerNumber' => $user->followers()->count(),
        ]);
    }
}
