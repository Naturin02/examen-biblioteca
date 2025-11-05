<?php

namespace App\UseCases;

use Infra\Database\AuthorRepository;

class DeleteAuthor
{
    private AuthorRepository $repository;

    public function __construct(AuthorRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id): array
    {
        $author = $this->repository->findById($id);
        if (!$author) {
            return ['success' => false, 'error' => 'Autor no encontrado'];
        }

        $deleted = $this->repository->delete($id);
        
        return ['success' => $deleted];
    }
}

