<?php

require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';

use App\Entities\User;
use App\Entities\Client;
use App\Entities\Technician;

function check(bool $condition, string $label): void
{
    if (!$condition) {
        echo "ÉCHEC : " . $label . PHP_EOL;
        exit(1);
    }

    echo "OK : " . $label . PHP_EOL;
}

$cannotInstantiate = false;

try {
    $user = new User(99, "Test", "test@example.com");
} catch (Error $error) {
    $cannotInstantiate = true;
}

check($cannotInstantiate, "impossible d'instancier directement User");

$client = new Client(1, "Alice Martin", "alice@example.com");
$technician = new Technician(2, "Karim Dupont", "karim@example.com", "Réseau");

check($client->getName() === "Alice Martin", "le client a un nom");
check($client->getEmail() === "alice@example.com", "le client a un e-mail");

check($technician->getName() === "Karim Dupont", "le technicien a un nom");
check($technician->getEmail() === "karim@example.com", "le technicien a un e-mail");

check($client->getRole() === "Client", "le rôle du client est Client");
check($technician->getRole() === "Technicien", "le rôle du technicien est Technicien");

check($technician->getSpeciality() === "Réseau", "la spécialité du technicien est Réseau");

check($client instanceof User, "le client est compatible avec User");
check($technician instanceof User, "le technicien est compatible avec User");

check($client->getDisplayName() === "Alice Martin (Client)", "getDisplayName() du client");
check($technician->getDisplayName() === "Karim Dupont (Technicien)", "getDisplayName() du technicien");

echo "Tous les tests sont passés." . PHP_EOL;
