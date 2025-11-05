<?php

namespace App\UseCases;

use Infra\Database\BookRepository;

class FilterBooks
{
    private BookRepository $repository;

    public function __construct(BookRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(?int $authorId = null, ?string $category = null): array
    {
        if ($authorId !== null && $authorId > 0) {
            return $this->repository->findByAuthor($authorId);
        }

        if ($category !== null && !empty(trim($category))) {
            return $this->repository->findByCategory($category);
        }

        return $this->repository->findAll();
    }
}

