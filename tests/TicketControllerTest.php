<?php

require_once __DIR__ . '/../src/autoload.php';

use App\Controllers\TicketController;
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
$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));

check($controller->index() === [], "la liste est vide au départ");

$result = $controller->create("Écran noir au démarrage", "L'écran reste noir.", $client);
check($result["success"] === true, "un ticket est créé depuis le contrôleur");
$ticket = $result["ticket"];

$controller->create("Problème de messagerie", "Outlook ne s'ouvre plus.", $client);
check(count($controller->index()) === 2, "index() retourne les tickets");

$result = $controller->show($ticket->getId());
check($result["success"] === true && $result["ticket"] === $ticket, "show() avec un identifiant valide");

$result = $controller->show(999);
check($result["success"] === false, "show() avec un identifiant inexistant échoue");
check($result["error"] === "Ticket introuvable : identifiant 999.", "show() renvoie un message compréhensible");

$result = $controller->close($ticket->getId());
check($result["success"] === true && $ticket->getStatus() === "ferme", "un ticket est fermé depuis le contrôleur");

$result = $controller->close($ticket->getId());
check($result["success"] === false, "la règle métier est appliquée : pas de double fermeture");
check($result["error"] === "Le ticket #1 est déjà fermé.", "le message d'erreur vient du service");

$result = $controller->create("", "Description.", $client);
check($result["success"] === false, "la règle métier est appliquée : titre obligatoire");

echo "Tous les tests sont passés." . PHP_EOL;
