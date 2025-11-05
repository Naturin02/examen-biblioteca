<?php

namespace App\UseCases;

use App\Entities\Book;
use Infra\Database\BookRepository;

class CreateBook
{
    private BookRepository $repository;

    public function __construct(BookRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $title, int $authorId, string $category, int $year): array
    {
        $errors = $this->validate($title, $authorId, $category, $year);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $book = new Book(null, $title, $authorId, $category, $year);
        $id = $this->repository->save($book);

        return ['success' => true, 'id' => $id];
    }

    private function validate(string $title, int $authorId, string $category, int $year): array
    {
        $errors = [];

        if (empty(trim($title))) {
            $errors['title'] = 'El título es obligatorio';
        }

        if ($authorId <= 0) {
            $errors['author_id'] = 'Debe seleccionar un autor válido';
        }

        if (empty(trim($category))) {
            $errors['category'] = 'La categoría es obligatoria';
        }

        $currentYear = (int)date('Y');
        if ($year < 1000 || $year > $currentYear) {
            $errors['year'] = "El año debe estar entre 1000 y {$currentYear}";
        }

        return $errors;
    }
}

