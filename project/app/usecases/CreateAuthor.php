<?php

namespace App\UseCases;

use App\Entities\Author;
use Infra\Database\AuthorRepository;

class CreateAuthor
{
    private AuthorRepository $repository;

    public function __construct(AuthorRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $name): array
    {
        $errors = $this->validate($name);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $author = new Author(null, $name);
        $id = $this->repository->save($author);

        return ['success' => true, 'id' => $id];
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

