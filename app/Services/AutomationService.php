<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\User;
use App\Models\TicketHistory;

class AutomationService
{
     
    public function applyRules(Ticket $ticket, User $currentUser): array
    {
        $appliedRules = [];
        $title = strtolower($ticket->title);
        $description = strtolower($ticket->description);

         if (str_contains($title, 'serveur') || str_contains($title, 'server') || str_contains($title, 'datacenter')) {
            if ($ticket->priority !== 'high') {
                $ticket->update(['priority' => 'high']);
                $appliedRules[] = 'Règle "Serveur Critique" appliquée : Priorité passée à Haute automatiquement.';
            }
        }

         if (str_contains($title, 'urgent') || str_contains($description, 'urgent') || str_contains($description, 'bloqué')) {
            $admin = User::where('role', 'admin')->first();
            if ($admin && $ticket->tech_id !== $admin->id) {
                $ticket->update(['tech_id' => $admin->id]);
                $appliedRules[] = 'Règle "Urgence" appliquée : Ticket assigné automatiquement à l\'Administrateur.';
            }
        }

         if (str_contains($title, 'wifi') || str_contains($title, 'réseau') || str_contains($title, 'internet')) {
            $tech = User::where('role', 'tech')->first();
            if ($tech && !$ticket->tech_id) {
                $ticket->update(['tech_id' => $tech->id]);
                $appliedRules[] = 'Règle "Réseau" appliquée : Ticket routé vers le pool Technicien.';
            }
        }

         foreach ($appliedRules as $rule) {
            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'user_id' => $currentUser->id,
                'action' => 'automation',
                'old_value' => null,
                'new_value' => $rule,
            ]);
        }

        return $appliedRules;
    }
}