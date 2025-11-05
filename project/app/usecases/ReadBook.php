<?php

namespace App\UseCases;

use Infra\Database\BookRepository;

class ReadBook
{
    private BookRepository $repository;

    public function __construct(BookRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(): array
    {
        return $this->repository->findAll();
    }

    public function getById(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    public function getByAuthor(int $authorId): array
    {
        return $this->repository->findByAuthor($authorId);
    }

    public function getByCategory(string $category): array
    {
        return $this->repository->findByCategory($category);
    }
}

