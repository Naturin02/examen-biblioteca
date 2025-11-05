<?php

namespace App\UseCases;

use App\Entities\Book;
use Infra\Database\BookRepository;

class UpdateBook
{
    private BookRepository $repository;

    public function __construct(BookRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id, string $title, int $authorId, string $category, int $year): array
    {
        $errors = $this->validate($title, $authorId, $category, $year);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $existingBook = $this->repository->findById($id);
        if (!$existingBook) {
            return ['success' => false, 'errors' => ['general' => 'Libro no encontrado']];
        }

        $book = new Book($id, $title, $authorId, $category, $year);
        $this->repository->save($book);

        return ['success' => true];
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

