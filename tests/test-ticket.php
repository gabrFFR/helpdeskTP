
<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket = new ticket(
    1,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus",
    "normal",
    "ouvert"
);

echo "TEST 1 : Afficher le ticket" . PHP_EOL;
$ticket->display();

echo PHP_EOL . "TEST 2 : Modifier le titre" . PHP_EOL;
$ticket->changetitle("Imprimante hors service");
echo $ticket->title . PHP_EOL;

echo PHP_EOL . "TEST 3 : Refuser un titre vide" . PHP_EOL;

try {
    $ticket->changetitle("");
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "TEST 4 : Priorité invalide" . PHP_EOL;

try {
    $ticket->changepriority("urgente++");
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "TEST 5 : Modifier la priorité" . PHP_EOL;

$ticket->changepriority("critique");
echo $ticket->priority . PHP_EOL;


