<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class ClientMessageController extends Controller
{
    public function index()
    {
        $messages = Message::where('user_id', Auth::id())
                           ->orderBy('created_at', 'desc')
                           ->paginate(20);
        return view('client.messages.index', compact('messages'));
    }

    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // 2. Save Message
        Message::create([
            'user_id' => Auth::id(), // Login client ki ID
            'subject' => $request->subject,
            'message' => $request->message,
            'is_replied' => false,
        ]);

        // 3. Response
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Admin ko aapka sandesh bhej diya gaya hai.'
            ]);
        }

        return redirect()->route('client.messages.index')->with('success', 'Message sent successfully!');
    }
}