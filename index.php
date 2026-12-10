<?php

require_once __DIR__ . '/src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/src/Entities/User.php';
require_once __DIR__ . '/src/Entities/Client.php';
require_once __DIR__ . '/src/Entities/Comment.php';
require_once __DIR__ . '/src/Entities/Ticket.php';

use App\Entities\Client;
use App\Entities\Ticket;

$user = new Client(1, "Alice Martin", "alice@example.com");

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus.",
    "haute",
    "ouvert",
    $user
);

$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "La connexion Wi-Fi ne fonctionne plus.",
    "normale",
    "ouvert",
    $user
);

$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "Impossible de se connecter à la messagerie.",
    "critique",
    "ouvert",
    $user
);

echo "LISTE DES TICKETS" . PHP_EOL . PHP_EOL;

$ticket1->display();
echo PHP_EOL;

$ticket2->display();
echo PHP_EOL;

$ticket3->display();
echo PHP_EOL;

$ticket1->changePriority("critique");

$ticket2->changeTitle("Connexion Wi-Fi rétablie");

$ticket3->close();

echo "ETAT FINAL DES TICKETS" . PHP_EOL . PHP_EOL;

$ticket1->display();
echo PHP_EOL;

$ticket2->display();
echo PHP_EOL;

$ticket3->display();