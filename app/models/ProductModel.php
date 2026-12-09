<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class ProductModel
{
    public function __construct(private PDO $db)
    {
    }

    public function all(): array
    {
        return $this->db->query('SELECT p.*, c.name AS category_name FROM product p JOIN category c ON c.id = p.category_id ORDER BY p.name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT p.*, c.name AS category_name FROM product p JOIN category c ON c.id = p.category_id WHERE p.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO product (name, description, price, stock, category_id, image) VALUES (?, ?, ?, ?, ?, ?)');
        return $stmt->execute([
            trim($data['name']),
            trim($data['description'] ?? ''),
            (float) $data['price'],
            (int) $data['stock'],
            (int) $data['category_id'],
            trim($data['image'] ?? '') ?: null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE product SET name = ?, description = ?, price = ?, stock = ?, category_id = ?, image = ? WHERE id = ?');
        return $stmt->execute([
            trim($data['name']),
            trim($data['description'] ?? ''),
            (float) $data['price'],
            (int) $data['stock'],
            (int) $data['category_id'],
            trim($data['image'] ?? '') ?: null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM product WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
