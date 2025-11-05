<?php

namespace App\UseCases;

use App\Entities\Author;
use Infra\Database\AuthorRepository;

class UpdateAuthor
{
    private AuthorRepository $repository;

    public function __construct(AuthorRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id, string $name): array
    {
        $errors = $this->validate($name);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $existingAuthor = $this->repository->findById($id);
        if (!$existingAuthor) {
            return ['success' => false, 'errors' => ['general' => 'Autor no encontrado']];
        }

        $author = new Author($id, $name);
        $this->repository->save($author);

        return ['success' => true];
    }

    private function validate(string $name): array
    {
        $errors = [];

        if (empty(trim($name))) {
            $errors['name'] = 'El nombre del autor es obligatorio';
        }

        return $errors;
    }
}

