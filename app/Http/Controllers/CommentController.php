<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request, Ticket $ticket)
    {
        return Comment::where('ticket_id', $ticket->id)
            ->with('user:id,name')
            ->latest()
            ->get();
    }

    public function publicComments($id)
    {
        return Comment::where('ticket_id', $id)
            ->where('is_internal', false)
            ->with('user:id,name')
            ->latest()
            ->get();
    }

    public function store(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'is_internal' => 'nullable|boolean',
        ]);

        $comment = Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
            'is_internal' => $validated['is_internal'] ?? false,
        ]);

        return response()->json($comment->load('user:id,name'), 201);
    }
}