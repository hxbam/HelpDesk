<?php

namespace App\Observers;

use App\Models\Ticket;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class TicketObserver
{
    public function created(Ticket $ticket)
    {
        $this->logAction($ticket, 'created', null, $ticket->getAttributes());
    }

    public function updated(Ticket $ticket)
    {
        $changes = $ticket->getChanges();
        $original = $ticket->getOriginal();
        $this->logAction($ticket, 'updated', $original, $changes);
    }

    public function deleted(Ticket $ticket)
    {
        $this->logAction($ticket, 'deleted', $ticket->getOriginal(), null);
    }

    private function logAction(Ticket $ticket, string $action, ?array $old, ?array $new)
    {
        AuditLog::create([
            'action' => "ticket_{$action}",
            'user_id' => Auth::id(),
            'model' => 'Ticket',
            'model_id' => $ticket->id,
            'old_values' => $old ? json_encode($old) : null,
            'new_values' => $new ? json_encode($new) : null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}