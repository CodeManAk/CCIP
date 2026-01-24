<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMessageController extends Controller
{
    public function index()
    {
        // Saare messages fetch karna with User details
        $messages = Message::with('user')->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.messages.index', compact('messages'));
    }

    public function show($id)
    {
        $message = Message::with('user')->findOrFail($id);
        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply_message' => 'required|string',
        ]);

        $message = Message::findOrFail($id);
        $message->update([
            'reply_message' => $request->reply_message,
            'reply_by' => Auth::id(),
            'is_replied' => true,
        ]);

        return redirect()->route('admin.messages.index')->with('success', 'Reply sent successfully!');
    }

    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Message deleted successfully.'
        ]);
    }
}