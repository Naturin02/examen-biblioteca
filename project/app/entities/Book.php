<?php

namespace App\Entities;

class Book
{
    private ?int $id;
    private string $title;
    private int $authorId;
    private string $category;
    private int $year;

    public function __construct(?int $id, string $title, int $authorId, string $category, int $year)
    {
        $this->id = $id;
        $this->title = $title;
        $this->authorId = $authorId;
        $this->category = $category;
        $this->year = $year;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getAuthorId(): int
    {
        return $this->authorId;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}

