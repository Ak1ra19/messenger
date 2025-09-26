<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;

class ChatController extends Controller
{
    public function index(Request $request) {
        $chats = $request->user()->chats;
        return response()->json(['chats' => $chats]);
    }

    public function store(Request $request) {
        $chat = new Chat;
        $chat->type = $request->input('type');
        $chat->title = $request->input('title');
        $chat->owner_id = $request->user()->id;
        $chat->save();

        $chat->users()->attach($request->user()->id);
        
        return response()->json(['chat' => $chat]);
    }

    public function show(Request $request, Chat $chat) {
        return response()->json(['chat' => $chat]);
    }
}
