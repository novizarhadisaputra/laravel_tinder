<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserMatch;

class MessagePolicy
{
    public function send(User $user, int $toUserId): bool
    {
        return UserMatch::where(function ($q) use ($user, $toUserId) {
            $q->where('user_a_id', $user->id)->where('user_b_id', $toUserId);
        })->orWhere(function ($q) use ($user, $toUserId) {
            $q->where('user_a_id', $toUserId)->where('user_b_id', $user->id);
        })->exists();
    }

    public function viewConversation(User $user, int $matchId): bool
    {
        return UserMatch::where('id', $matchId)
            ->where(function ($q) use ($user) {
                $q->where('user_a_id', $user->id)->orWhere('user_b_id', $user->id);
            })->exists();
    }
}
