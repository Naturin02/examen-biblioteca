<?php

namespace Infra\Facade;

use App\UseCases\CreateBook;
use App\UseCases\ReadBook;
use App\UseCases\UpdateBook;
use App\UseCases\DeleteBook;
use App\UseCases\CreateAuthor;
use App\UseCases\ReadAuthor;
use App\UseCases\UpdateAuthor;
use App\UseCases\DeleteAuthor;
use App\UseCases\FilterBooks;
use Infra\Database\BookRepository;
use Infra\Database\AuthorRepository;

class LibraryFacade
{
    private CreateBook $createBook;
    private ReadBook $readBook;
    private UpdateBook $updateBook;
    private DeleteBook $deleteBook;
    private CreateAuthor $createAuthor;
    private ReadAuthor $readAuthor;
    private UpdateAuthor $updateAuthor;
    private DeleteAuthor $deleteAuthor;
    private FilterBooks $filterBooks;
    private BookRepository $bookRepository;
    private AuthorRepository $authorRepository;

    public function __construct()
    {
        $this->bookRepository = new BookRepository();
        $this->authorRepository = new AuthorRepository();
        
        $this->createBook = new CreateBook($this->bookRepository);
        $this->readBook = new ReadBook($this->bookRepository);
        $this->updateBook = new UpdateBook($this->bookRepository);
        $this->deleteBook = new DeleteBook($this->bookRepository);
        $this->createAuthor = new CreateAuthor($this->authorRepository);
        $this->readAuthor = new ReadAuthor($this->authorRepository);
        $this->updateAuthor = new UpdateAuthor($this->authorRepository);
        $this->deleteAuthor = new DeleteAuthor($this->authorRepository);
        $this->filterBooks = new FilterBooks($this->bookRepository);
    }

    // Métodos para libros
    public function getBooks(): array
    {
        return $this->readBook->getAll();
    }

    public function getBookById(int $id): ?array
    {
        return $this->readBook->getById($id);
    }

    public function addBook(string $title, int $authorId, string $category, int $year): array
    {
        return $this->createBook->execute($title, $authorId, $category, $year);
    }

    public function updateBook(int $id, string $title, int $authorId, string $category, int $year): array
    {
        return $this->updateBook->execute($id, $title, $authorId, $category, $year);
    }

    public function deleteBook(int $id): array
    {
        return $this->deleteBook->execute($id);
    }

    // Métodos para autores
    public function getAuthors(): array
    {
        return $this->readAuthor->getAll();
    }

    public function getAuthorById(int $id): ?array
    {
        return $this->readAuthor->getById($id);
    }

    public function addAuthor(string $name): array
    {
        return $this->createAuthor->execute($name);
    }

    public function updateAuthor(int $id, string $name): array
    {
        return $this->updateAuthor->execute($id, $name);
    }

    public function deleteAuthor(int $id): array
    {
        return $this->deleteAuthor->execute($id);
    }

    // Métodos de filtrado
    public function filterBooksByAuthor(int $authorId): array
    {
        return $this->filterBooks->execute($authorId, null);
    }

    public function filterBooksByCategory(string $category): array
    {
        return $this->filterBooks->execute(null, $category);
    }

    public function getCategories(): array
    {
        return $this->bookRepository->getCategories();
    }
}

