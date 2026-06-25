<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\PublicTicketController;
use App\Http\Controllers\CommentController;

// ============================================
// ROUTES PUBLIQUES
// ============================================
Route::post('/register', [RegisterController::class, 'store']);
Route::post('/login', [LoginController::class, 'login']);

Route::get('/equipment/scan/{qr_code}', function($qrCode) {
    $eq = \App\Models\Equipment::where('qr_code', $qrCode)->first();
    return $eq ? response()->json($eq) : response()->json(['message' => 'Équipement introuvable'], 404);
});

Route::get('/tickets/public/{id}', [PublicTicketController::class, 'show'])->name('public.track');
Route::get('/tickets/public/{id}/comments', [CommentController::class, 'publicComments']);

// ============================================
// ROUTES PROTÉGÉES
// ============================================
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', fn(Request $r) => $r->user());
    Route::post('/logout', [LoginController::class, 'logout']);

    // ✅ ROUTES COMMENTS (AVANT apiResource)
    Route::get('/tickets/{ticket}/comments', [CommentController::class, 'index']);
    Route::post('/tickets/{ticket}/comments', [CommentController::class, 'store']);

    // CRUD Tickets
    Route::apiResource('tickets', TicketController::class);

    // Historique
    Route::get('/tickets/{ticket}/history', function(Request $request, $ticketId) {
        return \App\Models\TicketHistory::where('ticket_id', $ticketId)
            ->with('user')
            ->latest()
            ->get();
    });

    // Utilisateurs
    Route::get('/users', function(Request $request) {
        return \App\Models\User::select('id', 'name', 'email', 'role')->get();
    });

    // Audit Logs
    Route::get('/admin/audit-logs', function (Request $request) {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }
        return \App\Models\AuditLog::with('user:id,name')->latest()->take(50)->get();
    });

    // Stats Admin
    Route::get('/admin/stats', function (Request $request) {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $resolvedTickets = \App\Models\Ticket::whereIn('status', ['resolved', 'closed'])->get();
        $totalResolved = $resolvedTickets->count();
        $resolutionTimes = [];
        $slaMet = 0;
        $slaThresholdHours = 72; 

        foreach ($resolvedTickets as $t) {
            $created = \Illuminate\Support\Carbon::parse($t->created_at);
            $updated = \Illuminate\Support\Carbon::parse($t->updated_at);
            $hours = $created->diffInHours($updated);
            $resolutionTimes[] = $hours;
            if ($hours <= $slaThresholdHours) $slaMet++;
        }

        $avgResolutionTime = $totalResolved > 0 ? round(array_sum($resolutionTimes) / $totalResolved, 1) : 0;
        $slaCompliancePct = $totalResolved > 0 ? round(($slaMet / $totalResolved) * 100, 1) : 100;

        $predictiveAlerts = \App\Models\Ticket::whereIn('status', ['open', 'in_progress'])
            ->where('created_at', '<', now()->subHours(24))
            ->count();

        return response()->json([
            'total' => \App\Models\Ticket::count(),
            'open' => \App\Models\Ticket::where('status', 'open')->count(),
            'in_progress' => \App\Models\Ticket::where('status', 'in_progress')->count(),
            'resolved' => \App\Models\Ticket::where('status', 'resolved')->count(),
            'closed' => \App\Models\Ticket::where('status', 'closed')->count(),
            'priority' => [
                'low' => \App\Models\Ticket::where('priority', 'low')->count(),
                'medium' => \App\Models\Ticket::where('priority', 'medium')->count(),
                'high' => \App\Models\Ticket::where('priority', 'high')->count(),
            ],
            'sla' => [
                'avg_resolution_hours' => $avgResolutionTime,
                'compliance_pct' => $slaCompliancePct,
                'threshold_hours' => $slaThresholdHours,
            ],
            'predictive_alerts' => $predictiveAlerts,
            'recent' => \App\Models\Ticket::with('user')->latest()->take(5)->get(['id', 'title', 'status', 'created_at', 'user_id']),
        ]);
    });

    // Export Admin
    Route::get('/admin/stats/export', function (Request $request) {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $tickets = \App\Models\Ticket::with(['user', 'tech'])->latest()->get();
        $bom = chr(0xEF).chr(0xBB).chr(0xBF);  
        $output = $bom."ID\tTitre\tStatut\tPriorité\tDemandeur\tTechnicien\tCréé le\tMis à jour le\n";

        foreach ($tickets as $t) {
            $title = str_replace(["\t", "\n", "\r"], " ", $t->title);
            $demandeur = str_replace(["\t", "\n", "\r"], " ", $t->user?->name ?? '');
            $technicien = str_replace(["\t", "\n", "\r"], " ", $t->tech?->name ?? '');
            $output .= "{$t->id}\t{$title}\t{$t->status}\t{$t->priority}\t{$demandeur}\t{$technicien}\t{$t->created_at}\t{$t->updated_at}\n";
        }

        return response($output, 200)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="helpdesk_export_'.date('Y-m-d_H-i-s').'.xls"');
    });

    // RGPD Export
    Route::get('/user/my-data/export', function (Request $request) {
        try {
            $user = $request->user();
            $userData = $user->only(['id', 'name', 'email', 'role', 'created_at']);
            $tickets = \DB::table('tickets')->where('user_id', $user->id)->orderByDesc('created_at')->get();
            $ticketIds = collect($tickets)->pluck('id');
            $history = $ticketIds->count() > 0 
                ? \DB::table('ticket_history')->whereIn('ticket_id', $ticketIds)->orderByDesc('created_at')->get() 
                : collect([]);

            $html = view('pdf.user_data_report', [
                'user' => $userData,
                'tickets' => $tickets,
                'history' => $history,
                'generated_at' => now()->format('d/m/Y à H:i'),
                'total_tickets' => $tickets->count(),
                'open_tickets' => $tickets->whereIn('status', ['open', 'in_progress'])->count(),
                'resolved_tickets' => $tickets->whereIn('status', ['resolved', 'closed'])->count(),
            ])->render();

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
            $pdf->setPaper('A4', 'portrait');
            $pdf->setOption('defaultFont', 'DejaVu Sans');
            $pdf->setOption('isHtml5ParserEnabled', true);
            $pdf->setOption('isRemoteEnabled', true);

            $filename = 'rapport_donnees_' . date('Y-m-d') . '.pdf';
            return $pdf->download($filename);

        } catch (\Exception $e) {
            \Log::error('RGPD Export Error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erreur serveur lors de l\'export PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // RGPD Delete
    Route::delete('/user/my-data/delete', function (Request $request) {
        try {
            $user = $request->user();
            $userId = $user->id;
            $userName = $user->name;

            \DB::table('tickets')->where('user_id', $userId)->update([
                'user_id' => null,
                'title' => \DB::raw("CONCAT('Ticket utilisateur supprimé (ID: ', id, ')')"),
            ]);

            \DB::table('ticket_history')->where('user_id', $userId)->update(['user_id' => null]);
            $user->delete();

            return response()->json([
                'message' => 'Compte anonymisé avec succès conformément au RGPD Art.17',
                'user_name' => $userName,
                'anonymized_at' => now()->toIso8601String()
            ]);

        } catch (\Exception $e) {
            \Log::error('RGPD Delete Error: ' . $e->getMessage());
            return response()->json(['message' => 'Erreur serveur lors de la suppression'], 500);
        }
    });

    // Suppression ticket
    Route::delete('/tickets/{ticket}/delete', function (Request $request, $ticketId) {
        $ticket = \App\Models\Ticket::findOrFail($ticketId);
        
        if ($ticket->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }
        
        if ($ticket->status !== 'open') {
            return response()->json(['message' => 'Impossible de supprimer un ticket qui n\'est plus ouvert'], 400);
        }
        
        $ticket->delete();
        return response()->json(['message' => 'Ticket supprimé avec succès']);
    });
});