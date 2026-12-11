<?php

require_once __DIR__ . '/../src/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

function check(bool $condition, string $label): void
{
    if (!$condition) {
        echo "ÉCHEC : " . $label . PHP_EOL;
        exit(1);
    }

    echo "OK : " . $label . PHP_EOL;
}

$client = new Client(1, "Alice Martin", "alice@example.com");
$service = new TicketService(new InMemoryTicketRepository());

$ticket = $service->createTicket("Ordinateur en panne", "Le poste ne démarre plus.", $client);
check($ticket->getTitle() === "Ordinateur en panne", "un ticket valide est créé");
check($ticket->getStatus() === "ouvert", "le statut initial est ouvert");
check($ticket->getCreator() === $client, "le ticket est associé à son demandeur");
check($service->getTicket($ticket->getId()) === $ticket, "le ticket est enregistré");

$error = "";
try {
    $service->createTicket("", "Une description.", $client);
} catch (InvalidArgumentException $exception) {
    $error = $exception->getMessage();
}
check($error === "Le titre du ticket est obligatoire.", "un titre vide est refusé");

$error = "";
try {
    $service->createTicket("Imprimante", "   ", $client);
} catch (InvalidArgumentException $exception) {
    $error = $exception->getMessage();
}
check($error === "La description du ticket est obligatoire.", "une description vide est refusée");
check(count($service->getAllTickets()) === 1, "les créations refusées ne sont pas enregistrées");

$service->closeTicket($ticket->getId());
check($service->getTicket($ticket->getId())->getStatus() === "ferme", "un ticket ouvert peut être fermé");

$error = "";
try {
    $service->closeTicket($ticket->getId());
} catch (RuntimeException $exception) {
    $error = $exception->getMessage();
}
check($error === "Le ticket #1 est déjà fermé.", "une deuxième fermeture est refusée");

$error = "";
try {
    $service->getTicket(999);
} catch (RuntimeException $exception) {
    $error = $exception->getMessage();
}
check($error === "Ticket introuvable : identifiant 999.", "un ticket inexistant est signalé");

$second = $service->createTicket("Problème de messagerie", "Outlook ne s'ouvre plus.", $client);
check($second->getId() === 2, "le deuxième ticket reçoit l'identifiant 2");

$service->deleteTicket(2);
check(count($service->getAllTickets()) === 1, "un ticket existant est supprimé");

$error = "";
try {
    $service->deleteTicket(999);
} catch (RuntimeException $exception) {
    $error = $exception->getMessage();
}
check($error === "Suppression impossible : ticket introuvable (identifiant 999).", "la suppression d'un ticket inexistant est signalée");

echo "Tous les tests sont passés." . PHP_EOL;
