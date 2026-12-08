<?php

require_once __DIR__ . '/src/Ticket.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus.",
    "haute",
    "ouvert"
);

$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "La connexion Wi-Fi ne fonctionne plus.",
    "normale",
    "ouvert"
);

$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "Impossible de se connecter à la messagerie.",
    "critique",
    "ouvert"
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