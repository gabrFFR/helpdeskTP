<?php

namespace App\Entities;

use App\Contract\NotifiableInterface;
use InvalidArgumentException;

class Ticket implements NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?Technician $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->creator = $creator;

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

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
    }

    public function getNotificationMessage(): string
    {
        return "Le ticket #" . $this->id . " \"" . $this->title . "\" est actuellement " . $this->status . ".";
    }

    public function display(): void
    {
        $technician = "aucun";

        if ($this->assignedTechnician !== null) {
            $technician = $this->assignedTechnician->getDisplayName();
        }

        echo "ID : " . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorité : " . $this->priority . PHP_EOL;
        echo "État : " . $this->status . PHP_EOL;
        echo "Créateur : " . $this->creator->getDisplayName() . PHP_EOL;
        echo "Technicien : " . $technician . PHP_EOL;
        echo "Commentaires (" . count($this->comments) . ") :" . PHP_EOL;

        foreach ($this->comments as $comment) {
            echo "- " . $comment->getAuthor()->getName() . " : " . $comment->getContent() . PHP_EOL;
        }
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
