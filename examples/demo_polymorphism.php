<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Comment.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/functions.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Comment;
use App\Entities\Ticket;

$client = new Client(1, "Alice Martin", "alice@example.com");
$technician = new Technician(2, "Karim Dupont", "karim@example.com", "Réseau");

$ticket = new Ticket(12, "Connexion impossible", "Le Wi-Fi ne fonctionne plus.", "haute", "ouvert", $client);
$comment = new Comment($technician, "Pouvez-vous redémarrer votre box ?");

echo "Appel avec un ticket :" . PHP_EOL;
displayNotification($ticket);

echo PHP_EOL . "Appel avec un commentaire :" . PHP_EOL;
displayNotification($comment);

echo PHP_EOL . "Parcours d'une collection :" . PHP_EOL;

$items = [$ticket, $comment];

foreach ($items as $item) {
    displayNotification($item);
}
