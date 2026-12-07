<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus",
    "haute",
    "ouvert"
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "La connexion à la messagerie est impossible",
    "normale",
    "ouvert"
);

echo $ticket1->title . PHP_EOL;
echo $ticket2->title . PHP_EOL;