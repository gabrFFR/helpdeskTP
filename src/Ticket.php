<?php

class ticket

{
public int $id;
public string $title;
public string $description;
public string $priority;
public string $status;

public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
) {

        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
    }

public function display(): void
{
    echo "ID : " . $this->id . PHP_EOL;
    echo "Titre : " . $this->title . PHP_EOL;
    echo "Description : " . $this->description . PHP_EOL;
    echo "Priorité : " . $this->priority . PHP_EOL;
    echo "État : " . $this->status . PHP_EOL;
}


public function changetitle(string $newtitle): void
{
        if (trim($newtitle) === "") {
                throw new InvalidArgumentException("Le titre ne peut pas être vide.");
        }
$this->title = $newtitle;
}

public function close(): void
{
$this ->status = "fermée";
}

public function changepriority(string $priority): void
{
        $allowedpriorities = [
                "basse",
                "normal",
                "haute",
                "critique",
        ];
        if (!in_array($priority, $allowedpriorities, true)){
                throw new InvalidArgumentException("Priorité invalide.");
        }

        $this->priority = $priority;
}
}