<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\UserMatch;
use Illuminate\Http\Request;
use App\Models\Report;

class BlockController extends Controller
{
    public function unmatch(Request $request, $otherUserId)
    {
        $user = $request->user();

        $deleted = UserMatch::where(function ($q) use ($user, $otherUserId) {
            $q->where('user_a_id', $user->id)->where('user_b_id', $otherUserId);
        })->orWhere(function ($q) use ($user, $otherUserId) {
            $q->where('user_a_id', $otherUserId)->where('user_b_id', $user->id);
        })->delete();

        return response()->json(['unmatched' => (bool) $deleted]);
    }

    public function block(Request $request, $blockedUserId)
    {
        $user = $request->user();

        $block = Block::firstOrCreate([
            'user_id' => $user->id,
            'blocked_user_id' => $blockedUserId,
        ]);

        // Also remove any matches between the two users
        UserMatch::where(function ($q) use ($user, $blockedUserId) {
            $q->where('user_a_id', $user->id)->where('user_b_id', $blockedUserId);
        })->orWhere(function ($q) use ($user, $blockedUserId) {
            $q->where('user_a_id', $blockedUserId)->where('user_b_id', $user->id);
        })->delete();

        return response()->json(['blocked' => true]);
    }

    public function unblock(Request $request, $blockedUserId)
    {
        $user = $request->user();

        $deleted = Block::where('user_id', $user->id)->where('blocked_user_id', $blockedUserId)->delete();
        return response()->json(['unblocked' => (bool) $deleted]);
    }
}
