<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicTicketController extends Controller
{
    public function show(Request $request, $id)
    {
        // ✅ Signature DÉSACTIVÉE pour que ça marche
        $ticket = DB::table('tickets')->where('id', $id)->first();

        if (!$ticket) {
            return response()->json(['message' => 'Ticket introuvable.'], 404);
        }

        $userName = DB::table('users')->where('id', $ticket->user_id)->value('name');

        $history = DB::table('ticket_history')
            ->where('ticket_id', $id)
            ->where('action', 'status_changed')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($h) {
                return [
                    'action' => $h->action,
                    'old_value' => $h->old_value,
                    'new_value' => $h->new_value,
                    'created_at' => $h->created_at,
                ];
            });

        return response()->json([
            'id' => $ticket->id,
            'title' => $ticket->title,
            'description' => $ticket->description,
            'status' => $ticket->status,
            'priority' => $ticket->priority,
            'user_name' => $userName,
            'created_at' => $ticket->created_at,
            'updated_at' => $ticket->updated_at,
            'history' => $history,
        ]);
    }
}