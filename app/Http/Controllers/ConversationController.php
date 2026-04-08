<?php

namespace App\Http\Controllers;

use App\Events\ClearChat;
use App\Events\NewMessage;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    // public function store()
    // {
    //     $random_usernames = ['Anonymous', 'Someone', 'Some Girl', 'Some Boy', 'Mr. X', 'Mr. Y', 'Mr. ABC', 'Ms. A', 'Ms. B', 'Ms. C'];

    //     $conversation = Conversation::create([
    //         'message' => request('message'),
    //         'user' => $random_usernames[array_rand($random_usernames)],
    //     ]);

    //     broadcast(new NewMessage($conversation))->toOthers();
    // }
    public function index()
    {
        return Conversation::latest()->get();
    }

    public function store(Request $request)
    {
        // dd(request()->all());
        $request->validate([
        'message' => 'required|string|max:255',
    ]);
        $random_usernames =  ['Anonymous', 'Someone', 'Some Girl', 'Some Boy', 'Mr. X', 'Mr. Y', 'Mr. ABC', 'Ms. A', 'Ms. B', 'Ms. C'];

        $conversation = Conversation::create([
            'message' => request('message'),
            'user' => $random_usernames[array_rand($random_usernames)],
        ]);

        broadcast(new NewMessage($conversation))->toOthers();

        return response()->json($conversation); // REQUIRED
    }

    public function clear()
{
    // Delete all conversations from DB
    Conversation::truncate();

    // Broadcast a "ClearChat" event to notify all clients
    broadcast(new ClearChat())->toOthers();

    return response()->json(['status' => 'success']);
}
}
