<?php
/**
 * Model Product
 * Mengelola katalog pakaian siap pakai pada tabel `products`.
 */

namespace App\Models;

use App\Core\Model;

class Product extends Model
{
    public function countActive(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();
    }

    public function getFeatured(int $limit = 3): array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.is_active = 1
            ORDER BY p.id ASC
            LIMIT :lim
        ");
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getFiltered(string $category = 'semua', string $search = '', string $sort = 'terbaru'): array
    {
        $sql = "
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.is_active = 1
        ";
        $params = [];

        if ($category !== '' && $category !== 'semua') {
            if (is_numeric($category)) {
                $sql .= " AND p.category_id = :category_id";
                $params[':category_id'] = (int)$category;
            } else {
                $sql .= " AND c.slug = :category_slug";
                $params[':category_slug'] = $category;
            }
        }

        if ($search !== '') {
            $sql .= " AND (p.name LIKE :search_name OR p.description LIKE :search_desc)";
            $params[':search_name'] = "%{$search}%";
            $params[':search_desc'] = "%{$search}%";
        }

        $sql .= match ($sort) {
            'termurah' => " ORDER BY p.price ASC",
            'termahal' => " ORDER BY p.price DESC",
            'nama'     => " ORDER BY p.name ASC",
            default    => " ORDER BY p.id DESC",
        };

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getActiveById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id = :id AND p.is_active = 1
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getRelated(int $excludeId, int $categoryId, int $limit = 4): array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id != :id AND p.is_active = 1
            ORDER BY (p.category_id = :cat_id) DESC, p.id DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':id', $excludeId, \PDO::PARAM_INT);
        $stmt->bindValue(':cat_id', $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllWithCategory(): array
    {
        return $this->db->query("
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.id DESC
        ")->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function generateUniqueSlug(string $name): string
    {
        $slug  = slugify($name);
        $check = $this->db->prepare("SELECT id FROM products WHERE slug = :s LIMIT 1");
        $check->execute([':s' => $slug]);
        if ($check->fetchColumn()) {
            $slug .= '-' . time();
        }
        return $slug;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO products (category_id, name, slug, description, price, stock, image, is_active)
            VALUES (:cat_id, :name, :slug, :desc, :price, :stock, :img, :active)
        ");
        $stmt->execute([
            ':cat_id' => $data['category_id'],
            ':name'   => $data['name'],
            ':slug'   => $data['slug'],
            ':desc'   => $data['description'],
            ':price'  => $data['price'],
            ':stock'  => $data['stock'],
            ':img'    => $data['image'],
            ':active' => $data['is_active'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE products
            SET category_id = :cat_id,
                name = :name,
                description = :desc,
                price = :price,
                stock = :stock,
                image = :img,
                is_active = :active
            WHERE id = :id
        ");
        return $stmt->execute([
            ':cat_id' => $data['category_id'],
            ':name'   => $data['name'],
            ':desc'   => $data['description'],
            ':price'  => $data['price'],
            ':stock'  => $data['stock'],
            ':img'    => $data['image'],
            ':active' => $data['is_active'],
            ':id'     => $id,
        ]);
    }

    /**
     * Menghapus produk; jika masih terhubung dengan order (FK constraint), menonaktifkannya.
     *
     * @return array{status: string, name: string}
     */
    public function deleteOrDeactivate(int $id): array
    {
        $nameStmt = $this->db->prepare("SELECT name FROM products WHERE id = :id LIMIT 1");
        $nameStmt->execute([':id' => $id]);
        $name = (string)($nameStmt->fetchColumn() ?: 'Produk');

        try {
            $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['status' => 'deleted', 'name' => $name];
        } catch (\PDOException $e) {
            $upd = $this->db->prepare("UPDATE products SET is_active = 0 WHERE id = :id");
            $upd->execute([':id' => $id]);
            return ['status' => 'deactivated', 'name' => $name];
        }
    }
}
