<?php

namespace App\Observers;

use App\Models\Swipe;
use App\Models\UserMatch;

class SwipeObserver
{
    public function created(Swipe $swipe)
    {
        // Only consider 'like' swipes for match creation
        if ($swipe->direction !== 'like') {
            return;
        }

        // Check reciprocal like
        $reciprocal = Swipe::where('from_user_id', $swipe->to_user_id)
            ->where('to_user_id', $swipe->from_user_id)
            ->where('direction', 'like')
            ->first();

        if ($reciprocal) {
            // Avoid duplicate matches
            $exists = UserMatch::where(function ($q) use ($swipe) {
                $q->where('user_a_id', $swipe->from_user_id)->where('user_b_id', $swipe->to_user_id);
            })->orWhere(function ($q) use ($swipe) {
                $q->where('user_a_id', $swipe->to_user_id)->where('user_b_id', $swipe->from_user_id);
            })->exists();

            if (! $exists) {
                UserMatch::create(['user_a_id' => $swipe->from_user_id, 'user_b_id' => $swipe->to_user_id]);
            }
        }
    }
}
