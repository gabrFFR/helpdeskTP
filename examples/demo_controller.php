<?php

require_once __DIR__ . '/../src/autoload.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$client = new Client(1, "Alice Martin", "alice@example.com");
$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));

$result = $controller->create("Imprimante bloquée", "Bourrage papier.", $client);
echo "create : " . $result["ticket"]->getTitle() . PHP_EOL;

echo "index : " . count($controller->index()) . " ticket(s)" . PHP_EOL;

$result = $controller->show(1);
echo "show(1) : " . $result["ticket"]->getTitle() . PHP_EOL;

$result = $controller->show(999);
echo "show(999) : " . $result["error"] . PHP_EOL;

$result = $controller->close(1);
echo "close(1) : " . $result["ticket"]->getStatus() . PHP_EOL;

$result = $controller->close(1);
echo "close(1) encore : " . $result["error"] . PHP_EOL;
