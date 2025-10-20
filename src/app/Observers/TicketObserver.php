<?php

namespace App\Observers;

use App\Models\Ticket;
use App\Models\TicketLog;

class TicketObserver
{
    public function saved(Ticket $ticket)
    {
        if ($ticket->isDirty()) {
            TicketLog::query()->create([
                'user_id' => auth()->user()?->id,
                'ticket_id' => $ticket->id,
                'role_id' => $ticket->role_id,
                'status' => $ticket->status ?? '0',
            ]);
        }
    }
}
