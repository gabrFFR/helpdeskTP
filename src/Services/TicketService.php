<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    private TicketRepositoryInterface $repository;

    public function __construct(TicketRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createTicket(string $title, string $description, User $creator): Ticket
    {
        if (trim($title) === "") {
            throw new InvalidArgumentException("Le titre du ticket est obligatoire.");
        }

        if (trim($description) === "") {
            throw new InvalidArgumentException("La description du ticket est obligatoire.");
        }

        $ticket = new Ticket($this->getNextId(), $title, $description, "normale", "ouvert", $creator);

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new RuntimeException("Ticket introuvable : identifiant " . $id . ".");
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === "ferme") {
            throw new RuntimeException("Le ticket #" . $id . " est déjà fermé.");
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw new RuntimeException("Suppression impossible : ticket introuvable (identifiant " . $id . ").");
        }
    }

    private function getNextId(): int
    {
        $maxId = 0;

        foreach ($this->repository->findAll() as $ticket) {
            if ($ticket->getId() > $maxId) {
                $maxId = $ticket->getId();
            }
        }

        return $maxId + 1;
    }
}
