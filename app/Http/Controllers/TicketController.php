<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Models\TicketHistory;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Services\AuditService;

class TicketController extends Controller
{
    /**
     * Liste des tickets (filtrée par rôle)
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json(['message' => 'Non authentifié'], 401);
            }

            $query = Ticket::query();

            // Filtrer par utilisateur si ce n'est pas admin/tech
            if ($user->role !== 'admin' && $user->role !== 'tech') {
                $query->where('user_id', $user->id);
            }

            $tickets = $query->with([
                'user' => fn($q) => $q->select('id', 'name', 'email'),
                'tech' => fn($q) => $q->select('id', 'name', 'email')
            ])->latest()->get();

            $cleanTickets = $tickets->map(fn($t) => [
                'id' => $t->id,
                'title' => $t->title,
                'description' => $t->description,
                'priority' => $t->priority,
                'status' => $t->status,
                'user' => $t->user ? ['id' => $t->user->id, 'name' => $t->user->name, 'email' => $t->user->email] : null,
                'tech' => $t->tech ? ['id' => $t->tech->id, 'name' => $t->tech->name, 'email' => $t->tech->email] : null,
                'created_at' => $t->created_at,
                'updated_at' => $t->updated_at,
            ]);

            return response()->json($cleanTickets);
            
        } catch (\Exception $e) {
            \Log::error('TicketController@index: ' . $e->getMessage());
            return response()->json(['message' => 'Erreur serveur'], 500);
        }
    }

    /**
     * Créer un nouveau ticket + générer le lien public signé
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        // Créer le ticket
        $ticket = Ticket::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'] ?? 'medium',
            'status' => 'open',
        ]);
        AuditService::log('ticket_created', 'App\Models\Ticket', null, $ticket->toArray());

        // ✅ Générer l'URL signée (valide 7 jours)
        $signedApiUrl = URL::temporarySignedRoute(
            'public.track',
            Carbon::now()->addDays(7),
            ['id' => $ticket->id]  // ⚠️ Doit correspondre au nom du paramètre dans la route
        );

        // Construire le lien frontend avec les paramètres de signature
        $parsed = parse_url($signedApiUrl);
        $queryParams = $parsed['query'] ?? '';
        $frontendLink = "http://localhost:5173/track/{$ticket->id}?{$queryParams}";
$automationService = new \App\Services\AutomationService();
$appliedRules = $automationService->applyRules($ticket, $request->user());

        // Historique de création
        TicketHistory::create([
    'ticket_id' => $ticket->id,
    'user_id' => $request->user()->id,
    'action' => 'created',
    'old_value' => null,
    'new_value' => 'open',
]);

        return response()->json([
    'message' => 'Ticket créé avec succès',
    'ticket' => $ticket,
    'tracking_url' => $frontendLink,
    'automation_logs' => $appliedRules, 
], 201);
    }

    /**
     * Afficher un ticket spécifique
     */
    public function show(Ticket $ticket)
    {
        return response()->json($ticket->load(['user', 'tech']));
    }

    /**
     * Mettre à jour un ticket (statut, technicien)
     */
   public function update(Request $request, Ticket $ticket)
{
    $user = $request->user();
    
    if (!in_array($user->role, ['admin', 'tech'])) {
        return response()->json(['message' => 'Non autorisé'], 403);
    }

    // ✅ Accepter les DEUX noms (assigned_to ET tech_id) pour compatibilité
    $validated = $request->validate([
        'status' => 'nullable|in:open,in_progress,resolved,closed',
        'assigned_to' => 'nullable|exists:users,id',
        'tech_id' => 'nullable|exists:users,id',
    ]);

    // Récupérer la valeur du technicien (peu importe le nom envoyé)
    $techId = $validated['assigned_to'] ?? $validated['tech_id'] ?? null;

    // Mise à jour du statut
    if (isset($validated['status']) && $validated['status'] !== $ticket->status) {
        $oldStatus = $ticket->status;
        
        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'action' => 'status_changed',
            'old_value' => $oldStatus,
            'new_value' => $validated['status'],
        ]);
        $ticket->status = $validated['status'];
    }

    // ✅ Assignation technicien (avec le BON nom de champ)
    if ($techId !== null && $techId != $ticket->tech_id) {
        $oldTech = $ticket->tech_id ? "ID:{$ticket->tech_id}" : 'null';
        $newTech = $techId ? "ID:{$techId}" : 'null';
        
        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'action' => 'assigned',
            'old_value' => $oldTech,
            'new_value' => $newTech,
        ]);
        
        $ticket->tech_id = $techId; // ✅ Utiliser tech_id (nom réel en DB)
    }
AuditService::log(
    'ticket_updated', 
    'App\Models\Ticket', 
    $ticket->getOriginal(), // Valeurs avant modification
    $ticket->getDirty()     // Valeurs après modification
);
    $ticket->save();
    
    return response()->json($ticket->load(['user', 'tech']));
}

    /**
     * Supprimer un ticket
     */
    public function destroy(Ticket $ticket)
    {
        $user = request()->user();
        
        // Vérifier que c'est le propriétaire ou un admin
        if ($ticket->user_id !== $user->id && !in_array($user->role, ['admin', 'tech'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }
AuditService::log('ticket_deleted', 'App\Models\Ticket', $ticket->toArray(), null);
        $ticket->delete();
        return response()->json(['message' => 'Ticket supprimé avec succès']);
    }
}