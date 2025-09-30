<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Requests\MessageRequest;

class MessageController extends Controller
{
    public function index(Request $request,Chat $chat) {
        $messages = $chat->messages()->paginate(20);
        return response()->json(['messages' => $messages]);
    }

    public function store(MessageRequest $request, Chat $chat) {
        $message = new Message;
        $message->chat_id = $chat->id;
        $message->author_id = $request->user()->id;
        $message->body = $request->input('body');
        $message->save();

        return response()->json(['message' => $message]);
    }

    public function update(MessageRequest $request, Message $message) {
        $message->body = $request->input('body');
        $message->save();

        return response()->json(['message'=>$message]);
    }

    public function destroy(MessageRequest $request, Message $message) {
        $message->delete();

        return response()->json(['message'=>'Message deleted successfully']);
    }
}
