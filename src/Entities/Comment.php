<?php

namespace App\Entities;

use App\Contract\NotifiableInterface;
use InvalidArgumentException;

class Comment implements NotifiableInterface
{
    private User $author;
    private string $content;

    public function __construct(User $author, string $content)
    {
        if (trim($content) === "") {
            throw new InvalidArgumentException("Le commentaire ne peut pas être vide.");
        }

        $this->author = $author;
        $this->content = trim($content);
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getNotificationMessage(): string
    {
        return "Un nouveau commentaire a été ajouté par " . $this->author->getName() . ".";
    }
}
