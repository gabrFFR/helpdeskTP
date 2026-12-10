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
use App\Repositories\TicketRepositoryInterface;

function check(bool $condition, string $label): void
{
    if (!$condition) {
        echo "ÉCHEC : " . $label . PHP_EOL;
        exit(1);
    }

    echo "OK : " . $label . PHP_EOL;
}

$client = new Client(1, "Alice Martin", "alice@example.com");

$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "Le PC reste éteint.", "haute", "ouvert", $client);
$ticket2 = new Ticket(2, "Problème de connexion réseau", "Pas d'accès à internet.", "normale", "ouvert", $client);
$ticket3 = new Ticket(3, "Installation d'un logiciel", "Besoin de la suite Office.", "basse", "en_cours", $client);

$repository = new InMemoryTicketRepository();

check($repository instanceof TicketRepositoryInterface, "le repository respecte l'interface");
check($repository->findAll() === [], "le repository est vide au départ");

check($repository->save($ticket1) === $ticket1, "save() retourne le ticket enregistré");
check($repository->findById(1) === $ticket1, "le premier ticket est présent dans le repository");

$repository->save($ticket2);
$repository->save($ticket3);
check(count($repository->findAll()) === 3, "findAll() retourne trois tickets");
check($repository->findAll() === [$ticket1, $ticket2, $ticket3], "findAll() retourne les bons tickets");

check($repository->findById(2)->getTitle() === "Problème de connexion réseau", "findById(2) retourne le bon ticket");
check($repository->findById(999) === null, "un identifiant inexistant retourne null");

check($repository->delete(2) === true, "delete() d'un ticket existant retourne true");
check($repository->findById(2) === null, "le ticket supprimé n'est plus trouvé");
check($repository->findAll() === [$ticket1, $ticket3], "le ticket supprimé n'apparaît plus dans la liste");

check($repository->delete(999) === false, "delete() d'un identifiant inexistant retourne false");
check(count($repository->findAll()) === 2, "la liste n'a pas changé après une suppression ratée");

echo "Tous les tests sont passés." . PHP_EOL;
