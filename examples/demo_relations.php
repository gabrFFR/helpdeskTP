<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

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
