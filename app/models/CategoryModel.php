<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class CategoryModel
{
    public function __construct(private PDO $db)
    {
    }

    public function all(): array
    {
        return $this->db->query('SELECT id, name FROM category ORDER BY name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name FROM category WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name): bool
    {
        $stmt = $this->db->prepare('INSERT INTO category (name) VALUES (?)');
        return $stmt->execute([trim($name)]);
    }
}
