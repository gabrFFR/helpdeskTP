<?php

class Ticket
{
private int $id;
private string $title;
private string $description;
private string $priority;
private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->description = $description;

        $this->changeTitle($title);
        $this->changePriority($priority);

        $allowedStatuses = ["ouvert", "en_cours", "ferme"];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException("Etat invalide.");
        }

        $this->status = $status;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function display(): void
    {
        echo "ID : " . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorité : " . $this->priority . PHP_EOL;
        echo "État : " . $this->status . PHP_EOL;
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === "") {
            throw new InvalidArgumentException("Le titre ne peut pas être vide.");
        }

        $this->title = trim($newTitle);
    }

    public function changePriority(string $priority): void
    {
        $allowedPriorities = [
            "basse",
            "normale",
            "haute",
            "critique"
        ];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException("Priorité invalide.");
        }

        $this->priority = $priority;
    }

    public function close(): void
    {
        $this->status = "ferme";
    }
}