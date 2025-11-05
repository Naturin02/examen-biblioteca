<?php

namespace App\UseCases;

use Infra\Database\BookRepository;

class DeleteBook
{
    private BookRepository $repository;

    public function __construct(BookRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id): array
    {
        $book = $this->repository->findById($id);
        if (!$book) {
            return ['success' => false, 'error' => 'Libro no encontrado'];
        }

        $deleted = $this->repository->delete($id);
        
        return ['success' => $deleted];
    }
}

