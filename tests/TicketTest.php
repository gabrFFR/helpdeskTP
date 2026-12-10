<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Comment.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';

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

$user = new Client(1, "Alice Martin", "alice@example.com");
$technician = new Technician(2, "Karim Dupont", "karim@example.com", "Réseau");

$ticket = new Ticket(1, "Imprimante en panne", "L'imprimante ne répond plus.", "normale", "ouvert", $user);

check($ticket->getCreator() === $user, "le créateur est le bon utilisateur");

check($ticket->getAssignedTechnician() === null, "un ticket sans technicien retourne null");

$ticket->assignTo($technician);
check($ticket->getAssignedTechnician() === $technician, "le technicien affecté est le bon");

$ticket->unassign();
check($ticket->getAssignedTechnician() === null, "unassign() retire le technicien");

check($ticket->getComments() === [], "la collection de commentaires est vide au départ");

$comment1 = new Comment($technician, "Avez-vous vérifié le câble ?");
$comment2 = new Comment($user, "Oui, il est bien branché.");

$ticket->addComment($comment1);
$ticket->addComment($comment2);

check(count($ticket->getComments()) === 2, "le nombre de commentaires est 2");
check($ticket->getComments() === [$comment1, $comment2], "les commentaires récupérés sont ceux ajoutés");

echo "Tous les tests sont passés." . PHP_EOL;
