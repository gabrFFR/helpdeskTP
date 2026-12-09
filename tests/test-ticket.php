<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

$user = new Client(1, "Alice Martin", "alice@example.com");

$ticket = new Ticket(
    1,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus",
    "normale",
    "ouvert",
    $user
);

echo "TEST 1 : Lecture du titre" . PHP_EOL;
echo $ticket->getTitle() . PHP_EOL;

echo PHP_EOL . "TEST 2 : Modifier le titre" . PHP_EOL;
$ticket->changeTitle("Imprimante hors service");
echo $ticket->getTitle() . PHP_EOL;

echo PHP_EOL . "TEST 3 : Refuser un titre vide" . PHP_EOL;

try {
    $ticket->changeTitle("");
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "TEST 4 : Priorité invalide" . PHP_EOL;

try {
    $ticket->changePriority("urgente++");
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "TEST 5 : Modifier la priorité" . PHP_EOL;
$ticket->changePriority("critique");
echo $ticket->getPriority() . PHP_EOL;

echo PHP_EOL . "TEST 6 : Accès direct à une propriété privée" . PHP_EOL;

try {
    echo $ticket->title;
} catch (Error $e) {
    echo "Accès refusé : propriété privée." . PHP_EOL;
}