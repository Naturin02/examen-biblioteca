<?php

namespace App\Interfaces;

use Infra\Facade\LibraryFacade;

class BookController
{
    private LibraryFacade $facade;

    public function __construct()
    {
        $this->facade = new LibraryFacade();
    }

    public function index(): array
    {
        $authorId = $_GET['author_id'] ?? null;
        $category = $_GET['category'] ?? null;

        if ($authorId) {
            $books = $this->facade->filterBooksByAuthor((int)$authorId);
        } elseif ($category) {
            $books = $this->facade->filterBooksByCategory($category);
        } else {
            $books = $this->facade->getBooks();
        }

        $authors = $this->facade->getAuthors();
        $categories = $this->facade->getCategories();

        return [
            'books' => $books,
            'authors' => $authors,
            'categories' => $categories
        ];
    }

    public function create(): array
    {
        $authors = $this->facade->getAuthors();
        return ['authors' => $authors];
    }

    public function store(): array
    {
        $title = $_POST['title'] ?? '';
        $authorId = (int)($_POST['author_id'] ?? 0);
        $category = $_POST['category'] ?? '';
        $year = (int)($_POST['year'] ?? 0);

        $result = $this->facade->addBook($title, $authorId, $category, $year);

        if ($result['success']) {
            header('Location: books.php?success=created');
            exit;
        }

        $authors = $this->facade->getAuthors();
        return [
            'errors' => $result['errors'] ?? [],
            'authors' => $authors,
            'old' => $_POST
        ];
    }

    public function edit(int $id): array
    {
        $book = $this->facade->getBookById($id);
        if (!$book) {
            header('Location: books.php?error=not_found');
            exit;
        }

        $authors = $this->facade->getAuthors();
        return [
            'book' => $book,
            'authors' => $authors
        ];
    }

    public function update(int $id): array
    {
        $title = $_POST['title'] ?? '';
        $authorId = (int)($_POST['author_id'] ?? 0);
        $category = $_POST['category'] ?? '';
        $year = (int)($_POST['year'] ?? 0);

        $result = $this->facade->updateBook($id, $title, $authorId, $category, $year);

        if ($result['success']) {
            header('Location: books.php?success=updated');
            exit;
        }

        $book = $this->facade->getBookById($id);
        $authors = $this->facade->getAuthors();
        return [
            'errors' => $result['errors'] ?? [],
            'book' => $book,
            'authors' => $authors
        ];
    }

    public function delete(int $id): void
    {
        $result = $this->facade->deleteBook($id);
        
        if ($result['success']) {
            header('Location: books.php?success=deleted');
        } else {
            header('Location: books.php?error=delete_failed');
        }
        exit;
    }
}

