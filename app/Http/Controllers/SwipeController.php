<?php

namespace App\Http\Controllers;

use App\Http\Requests\SwipeRequest;
use App\Models\Swipe;
use Illuminate\Http\Request;

class SwipeController extends Controller
{
    public function swipe(SwipeRequest $request)
    {
        $from = $request->user();

        $direction = $request->input('direction');

        if ($direction === 'super_like' && $from->super_likes_remaining <= 0) {
            return response()->json(['message' => 'No super likes remaining'], 402);
        }

        $swipe = Swipe::create([
            'from_user_id' => $from->id,
            'to_user_id' => $request->input('to_user_id'),
            'direction' => $direction,
        ]);

        if ($direction === 'super_like') {
            $from->decrement('super_likes_remaining');
        }

        return response()->json(['swipe' => $swipe], 201);
    }

    public function rewind(Request $request)
    {
        $user = $request->user();
        $last = Swipe::where('from_user_id', $user->id)->latest()->first();
        if (! $last) {
            return response()->json(['message' => 'No swipes to rewind'], 404);
        }

        $last->delete();
        return response()->json(['rewound' => true]);
    }
}
