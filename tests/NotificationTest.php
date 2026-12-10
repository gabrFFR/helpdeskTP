<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Comment.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/functions.php';

use App\Contract\NotifiableInterface;
use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Comment;
use App\Entities\Ticket;

function check(bool $condition, string $label): void
{
    if (!$condition) {
        echo "ÉCHEC : " . $label . PHP_EOL;
        exit(1);
    }

    echo "OK : " . $label . PHP_EOL;
}

$client = new Client(1, "Alice Martin", "alice@example.com");
$technician = new Technician(2, "Karim Dupont", "karim@example.com", "Réseau");

$ticket = new Ticket(12, "Connexion impossible", "Le Wi-Fi ne fonctionne plus.", "haute", "ouvert", $client);
$comment = new Comment($technician, "Pouvez-vous redémarrer votre box ?");

$ticketMessage = 'Le ticket #12 "Connexion impossible" est actuellement ouvert.';
$commentMessage = "Un nouveau commentaire a été ajouté par Karim Dupont.";

check($ticket instanceof NotifiableInterface, "Ticket implémente NotifiableInterface");
check($comment instanceof NotifiableInterface, "Comment implémente NotifiableInterface");

check($ticket->getNotificationMessage() === $ticketMessage, "le ticket retourne le bon message");
check($comment->getNotificationMessage() === $commentMessage, "le commentaire retourne le bon message");

ob_start();
displayNotification($ticket);
$output = ob_get_clean();
check($output === $ticketMessage . PHP_EOL, "displayNotification() fonctionne avec un ticket");

ob_start();
displayNotification($comment);
$output = ob_get_clean();
check($output === $commentMessage . PHP_EOL, "displayNotification() fonctionne avec un commentaire");

$items = [$ticket, $comment];

ob_start();
foreach ($items as $item) {
    displayNotification($item);
}
$output = ob_get_clean();
check($output === $ticketMessage . PHP_EOL . $commentMessage . PHP_EOL, "parcours d'une collection d'objets notifiables");

echo "Tous les tests sont passés." . PHP_EOL;
