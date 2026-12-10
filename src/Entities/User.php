<?php

namespace App\Entities;

use InvalidArgumentException;

abstract class User
{
    private int $id;
    private string $name;
    private string $email;

    public function __construct(int $id, string $name, string $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->changeEmail($email);
    }

    abstract public function getRole(): string;

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->name . " (" . $this->getRole() . ")";
    }

    public function display(): void
    {
        echo "ID : " . $this->id . PHP_EOL;
        echo "Nom : " . $this->name . PHP_EOL;
        echo "E-mail : " . $this->email . PHP_EOL;
        echo "Rôle : " . $this->getRole() . PHP_EOL;
    }

    public function changeEmail(string $newEmail): void
    {
        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Adresse e-mail invalide.");
        }

        $this->email = $newEmail;
    }
}
