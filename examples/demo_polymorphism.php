<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/functions.php';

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
