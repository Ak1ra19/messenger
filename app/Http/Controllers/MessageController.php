<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request,Chat $chat) {
        $messages = $chat->messages;
        return response()->json(['messages' => $messages]);
    }

    public function store(Request $request, Chat $chat) {
        $message = new Message;
        $message->chat_id = $chat->id;
        $message->author_id = $request->user()->id;
        $message->body = $request->input('body');
        $message->save();

        return response()->json(['message' => $message]);
    }

    public function update(Request $request, Message $message) {
        $message->body = $request->input('body');
        $message->save();

        return response()->json(['message'=>$message]);
    }

    public function destroy(Request $request, Message $message) {
        $message->delete();

        return response()->json(['message'=>'Message deleted successfully']);
    }
}
