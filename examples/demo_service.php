<?php

require_once __DIR__ . '/../src/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$client = new Client(1, "Alice Martin", "alice@example.com");
$ticketService = new TicketService(new InMemoryTicketRepository());

$ticket = $ticketService->createTicket("Ordinateur en panne", "Le poste ne démarre plus.", $client);
echo "Ticket créé : #" . $ticket->getId() . " " . $ticket->getTitle() . " (" . $ticket->getStatus() . ")" . PHP_EOL;

$ticketService->closeTicket($ticket->getId());
echo "Après fermeture : " . $ticketService->getTicket($ticket->getId())->getStatus() . PHP_EOL;

try {
    $ticketService->closeTicket($ticket->getId());
} catch (RuntimeException $exception) {
    echo "Refusé : " . $exception->getMessage() . PHP_EOL;
}

try {
    $ticketService->createTicket("", "Sans titre.", $client);
} catch (InvalidArgumentException $exception) {
    echo "Refusé : " . $exception->getMessage() . PHP_EOL;
}

try {
    $ticketService->getTicket(999);
} catch (RuntimeException $exception) {
    echo "Refusé : " . $exception->getMessage() . PHP_EOL;
}
