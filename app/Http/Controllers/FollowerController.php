<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowerController extends Controller
{
    public function followUnfollow(User $user)
    {
        $currentUser = Auth::user();

        if (!$currentUser instanceof User) {
            return response()->json(['error' => 'Not logged in'], 401);
        }

        if ($currentUser->id === $user->id) {
            return response()->json(['error' => 'You cannot follow yourself'], 422);
        }

        // Toggle follow/unfollow
        $result = $currentUser->following()->toggle($user->id);
        $status = count($result['attached']) > 0 ? 'followed' : 'unfollowed';

        return response()->json([
            'success' => true,
            'status' => $status,
            'followers_count' => $user->followers()->count(),
            'is_following' => $user->isFollowedBy($currentUser),
            'follower_name' => $currentUser->name,
            'following_name' => $user->name,
        ]);
    }
}
