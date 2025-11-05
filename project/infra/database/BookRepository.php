<?php

namespace Infra\Database;

use App\Entities\Book;
use PDO;

class BookRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("
            SELECT b.*, a.name as author_name 
            FROM books b 
            LEFT JOIN authors a ON b.author_id = a.id 
            ORDER BY b.title
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT b.*, a.name as author_name 
            FROM books b 
            LEFT JOIN authors a ON b.author_id = a.id 
            WHERE b.id = ?
        ");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function findByAuthor(int $authorId): array
    {
        $stmt = $this->db->prepare("
            SELECT b.*, a.name as author_name 
            FROM books b 
            LEFT JOIN authors a ON b.author_id = a.id 
            WHERE b.author_id = ?
            ORDER BY b.title
        ");
        $stmt->execute([$authorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByCategory(string $category): array
    {
        $stmt = $this->db->prepare("
            SELECT b.*, a.name as author_name 
            FROM books b 
            LEFT JOIN authors a ON b.author_id = a.id 
            WHERE b.category = ?
            ORDER BY b.title
        ");
        $stmt->execute([$category]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save(Book $book): int
    {
        if ($book->getId() === null) {
            return $this->insert($book);
        } else {
            $this->update($book);
            return $book->getId();
        }
    }

    private function insert(Book $book): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO books (title, author_id, category, year) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            $book->getTitle(),
            $book->getAuthorId(),
            $book->getCategory(),
            $book->getYear()
        ]);
        return (int)$this->db->lastInsertId();
    }

    private function update(Book $book): void
    {
        $stmt = $this->db->prepare("
            UPDATE books 
            SET title = ?, author_id = ?, category = ?, year = ? 
            WHERE id = ?
        ");
        $stmt->execute([
            $book->getTitle(),
            $book->getAuthorId(),
            $book->getCategory(),
            $book->getYear(),
            $book->getId()
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM books WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT category FROM books ORDER BY category");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}

