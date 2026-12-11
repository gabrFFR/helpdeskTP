<?php

namespace App\Controllers;

use App\Entities\User;
use App\Services\TicketService;
use Exception;

class TicketController
{
    private TicketService $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): array
    {
        try {
            $ticket = $this->ticketService->getTicket($id);

            return ["success" => true, "ticket" => $ticket];
        } catch (Exception $exception) {
            return ["success" => false, "error" => $exception->getMessage()];
        }
    }

    public function create(string $title, string $description, User $creator): array
    {
        try {
            $ticket = $this->ticketService->createTicket($title, $description, $creator);

            return ["success" => true, "ticket" => $ticket];
        } catch (Exception $exception) {
            return ["success" => false, "error" => $exception->getMessage()];
        }
    }

    public function close(int $id): array
    {
        try {
            $ticket = $this->ticketService->closeTicket($id);

            return ["success" => true, "ticket" => $ticket];
        } catch (Exception $exception) {
            return ["success" => false, "error" => $exception->getMessage()];
        }
    }
}
