<?php

namespace App\Http\Controllers;

use App\Http\Requests\MessageRequest;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use Illuminate\Support\Facades\Gate;

class MessageController extends Controller
{
    public function send(MessageRequest $request)
    {
        $from = $request->user();

        $toUserId = $request->input('to_user_id');
        if (! Gate::allows('message.send', $toUserId)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $message = Message::create([
            'match_id' => $request->input('match_id'),
            'from_user_id' => $from->id,
            'to_user_id' => $toUserId,
            'body' => $request->input('body'),
        ]);

        return new MessageResource($message);
    }

    public function list($matchId)
    {
        if (! Gate::allows('message.view', $matchId)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $messages = Message::where('match_id', $matchId)->orderBy('created_at')->get();
        return MessageResource::collection($messages);
    }
}
