<?php

require_once __DIR__ . '/../src/autoload.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

function displayTickets(array $tickets): void
{
    foreach ($tickets as $ticket) {
        echo "  #" . $ticket->getId() . " " . $ticket->getTitle() . " (" . $ticket->getStatus() . ")" . PHP_EOL;
    }
}

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

echo "1. Création de l'utilisateur demandeur" . PHP_EOL;
$client = new Client(1, "Alice Martin", "alice@example.com");
echo "  " . $client->getDisplayName() . PHP_EOL;

echo PHP_EOL . "2. Création du premier ticket" . PHP_EOL;
$result = $controller->create("Écran noir au démarrage", "L'écran reste noir au démarrage du PC.", $client);
$firstTicket = $result["ticket"];
echo "  Ticket #" . $firstTicket->getId() . " créé" . PHP_EOL;

echo PHP_EOL . "3. Création du deuxième ticket" . PHP_EOL;
$result = $controller->create("Problème de messagerie", "Impossible d'envoyer des e-mails.", $client);
echo "  Ticket #" . $result["ticket"]->getId() . " créé" . PHP_EOL;

echo PHP_EOL . "4. Liste des tickets" . PHP_EOL;
displayTickets($controller->index());

echo PHP_EOL . "5. Consultation du premier ticket" . PHP_EOL;
$result = $controller->show($firstTicket->getId());
echo "  " . $result["ticket"]->getTitle() . " - demandé par " . $result["ticket"]->getCreator()->getName() . PHP_EOL;

echo PHP_EOL . "6. Fermeture du premier ticket" . PHP_EOL;
$result = $controller->close($firstTicket->getId());
echo "  Ticket #" . $result["ticket"]->getId() . " fermé" . PHP_EOL;

echo PHP_EOL . "7. Liste des tickets après fermeture" . PHP_EOL;
displayTickets($controller->index());

echo PHP_EOL . "8. Vérification du statut du premier ticket" . PHP_EOL;
echo "  Statut : " . $controller->show($firstTicket->getId())["ticket"]->getStatus() . PHP_EOL;

echo PHP_EOL . "9. Deuxième tentative de fermeture du premier ticket" . PHP_EOL;
$result = $controller->close($firstTicket->getId());

echo PHP_EOL . "10. Réponse du service" . PHP_EOL;
if ($result["success"] === false) {
    echo "  Opération refusée : " . $result["error"] . PHP_EOL;
}
