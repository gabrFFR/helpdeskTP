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

$user = new Client(1, "Alice Martin", "alice@example.com");
$technician = new Technician(2, "Karim Dupont", "karim@example.com", "Réseau");

$ticket = new Ticket(
    1,
    "Connexion impossible",
    "Je n'arrive plus à me connecter au Wi-Fi.",
    "haute",
    "ouvert",
    $user
);

$ticket->assignTo($technician);

$comment1 = new Comment($technician, "Pouvez-vous redémarrer votre box ?");
$comment2 = new Comment($user, "C'est fait, ça ne fonctionne toujours pas.");

$ticket->addComment($comment1);
$ticket->addComment($comment2);

$ticket->display();
