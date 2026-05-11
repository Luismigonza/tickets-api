<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class TicketController extends Controller
{
    public function __construct(protected TicketService $ticketService)
    {
    }

    public function index(): JsonResponse
    {
        try {
            $tickets = $this->ticketService->getAll();

            return response()->json([
                'message' => 'Tickets obtenidos correctamente',
                'data'    => $tickets,
                'status'  => 200
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener tickets',
                'error'   => $e->getMessage(),
                'status'  => 500
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $ticket = $this->ticketService->getById($id);

            return response()->json([
                'message' => 'Ticket obtenido correctamente',
                'data'    => $ticket,
                'status'  => 200
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Ticket no encontrado',
                'error'   => $e->getMessage(),
                'status'  => 404
            ], 404);
        }
    }

    public function store(StoreTicketRequest $request): JsonResponse
    {
        try {
            $ticket = $this->ticketService->create([
                'user_id'     => auth()->id(),
                'title'       => $request->title,
                'description' => $request->description,
                'priority'    => $request->priority,
            ]);

            return response()->json([
                'message' => 'Ticket creado correctamente',
                'data'    => $ticket,
                'status'  => 201
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear el ticket',
                'error'   => $e->getMessage(),
                'status'  => 500
            ], 500);
        }
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): JsonResponse
    {
        try {
            $ticket = $this->ticketService->update($ticket, $request->validated());

            return response()->json([
                'message' => 'Ticket actualizado correctamente',
                'data'    => $ticket,
                'status'  => 200
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar el ticket',
                'error'   => $e->getMessage(),
                'status'  => 500
            ], 500);
        }
    }

    public function destroy(Ticket $ticket): JsonResponse
    {
        try {
            $this->ticketService->delete($ticket);

            return response()->json([
                'message' => 'Ticket eliminado correctamente',
                'status'  => 200
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar el ticket',
                'error'   => $e->getMessage(),
                'status'  => 500
            ], 500);
        }
    }
}
