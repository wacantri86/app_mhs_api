<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;

class ChatController extends Controller
{
    
    public function index()
    {
        $chats = Chat::with('mahasiswa')->orderBy('created_at', 'asc')->get();
        return response()->json($chats);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender' => 'required|string',
            'message' => 'required|string',
        ]);

        $chat = Chat::create($validated);
        return response()->json($chat, 201);
    }
}
