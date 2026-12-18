<?php
/**
 * Model Category
 * Mengelola data kategori pakaian dari tabel `categories`.
 */

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    public function getAll(string $orderBy = 'id ASC'): array
    {
        $allowedOrder = in_array($orderBy, ['id ASC', 'name ASC'], true) ? $orderBy : 'id ASC';
        return $this->db->query("SELECT id, name, slug, description FROM categories ORDER BY {$allowedOrder}")->fetchAll();
    }
}
