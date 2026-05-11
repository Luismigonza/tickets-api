<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class TicketService
{
    public function getAll()
    {
        return Ticket::with(['user', 'incidents'])->get();
    }

    public function getById(int $id)
    {
        return Ticket::with(['user', 'incidents'])->findOrFail($id);
    }

    public function create(array $data)
    {
        $ticket = Ticket::create($data);

        $this->logAction('ticket_created', $ticket->id);

        return $ticket;
    }

    public function update(Ticket $ticket, array $data)
    {
        $ticket->update($data);

        $this->logAction('ticket_updated', $ticket->id);

        return $ticket;
    }

    public function delete(Ticket $ticket)
    {
        $this->logAction('ticket_deleted', $ticket->id);

        $ticket->delete();
    }

    private function logAction(string $action, int $entityId)
    {
        Log::create([
            'user_id'     => Auth::id(),
            'action'      => $action,
            'entity_type' => 'ticket',
            'entity_id'   => $entityId,
            'ip_address'  => request()->ip(),
        ]);
    }
}
