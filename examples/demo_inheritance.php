<?php

require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';

use App\Entities\Client;
use App\Entities\Technician;

$client = new Client(1, "Alice Martin", "alice@example.com");
$technician = new Technician(2, "Karim Dupont", "karim@example.com", "Réseau");

$client->display();
echo PHP_EOL;

$technician->display();
echo "Spécialité : " . $technician->getSpeciality() . PHP_EOL;
echo PHP_EOL;

$users = [$client, $technician];

foreach ($users as $user) {
    echo $user->getDisplayName() . " - " . $user->getEmail() . PHP_EOL;
}
