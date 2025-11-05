<?php

namespace Infra\Database;

use App\Entities\Author;
use PDO;

class AuthorRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM authors ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM authors WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function save(Author $author): int
    {
        if ($author->getId() === null) {
            return $this->insert($author);
        } else {
            $this->update($author);
            return $author->getId();
        }
    }

    private function insert(Author $author): int
    {
        $stmt = $this->db->prepare("INSERT INTO authors (name) VALUES (?)");
        $stmt->execute([$author->getName()]);
        return (int)$this->db->lastInsertId();
    }

    private function update(Author $author): void
    {
        $stmt = $this->db->prepare("UPDATE authors SET name = ? WHERE id = ?");
        $stmt->execute([$author->getName(), $author->getId()]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM authors WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

