<?php

namespace App\Interfaces;

use Infra\Facade\LibraryFacade;

class AuthorController
{
    private LibraryFacade $facade;

    public function __construct()
    {
        $this->facade = new LibraryFacade();
    }

    public function index(): array
    {
        $authors = $this->facade->getAuthors();
        return ['authors' => $authors];
    }

    public function create(): array
    {
        return [];
    }

    public function store(): array
    {
        $name = $_POST['name'] ?? '';

        $result = $this->facade->addAuthor($name);

        if ($result['success']) {
            header('Location: authors.php?success=created');
            exit;
        }

        return [
            'errors' => $result['errors'] ?? [],
            'old' => $_POST
        ];
    }

    public function edit(int $id): array
    {
        $author = $this->facade->getAuthorById($id);
        if (!$author) {
            header('Location: authors.php?error=not_found');
            exit;
        }

        return ['author' => $author];
    }

    public function update(int $id): array
    {
        $name = $_POST['name'] ?? '';

        $result = $this->facade->updateAuthor($id, $name);

        if ($result['success']) {
            header('Location: authors.php?success=updated');
            exit;
        }

        $author = $this->facade->getAuthorById($id);
        return [
            'errors' => $result['errors'] ?? [],
            'author' => $author
        ];
    }

    public function delete(int $id): void
    {
        $result = $this->facade->deleteAuthor($id);
        
        if ($result['success']) {
            header('Location: authors.php?success=deleted');
        } else {
            header('Location: authors.php?error=delete_failed');
        }
        exit;
    }
}

