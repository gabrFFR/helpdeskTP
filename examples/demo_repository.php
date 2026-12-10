<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Comment.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$client = new Client(1, "Alice Martin", "alice@example.com");

$repository = new InMemoryTicketRepository();

$repository->save(new Ticket(1, "Ordinateur ne démarre plus", "Le PC reste éteint.", "haute", "ouvert", $client));
$repository->save(new Ticket(2, "Problème de connexion réseau", "Pas d'accès à internet.", "normale", "ouvert", $client));
$repository->save(new Ticket(3, "Installation d'un logiciel", "Besoin de la suite Office.", "basse", "en_cours", $client));

echo "Liste des tickets (findAll) :" . PHP_EOL;

foreach ($repository->findAll() as $ticket) {
    echo "- #" . $ticket->getId() . " " . $ticket->getTitle() . " (" . $ticket->getStatus() . ")" . PHP_EOL;
}

echo PHP_EOL . "Recherche du ticket 2 (findById) :" . PHP_EOL;
echo $repository->findById(2)->getTitle() . PHP_EOL;

echo PHP_EOL . "Suppression du ticket 2 (delete) :" . PHP_EOL;
$repository->delete(2);

foreach ($repository->findAll() as $ticket) {
    echo "- #" . $ticket->getId() . " " . $ticket->getTitle() . " (" . $ticket->getStatus() . ")" . PHP_EOL;
}
