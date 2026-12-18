<?php
/**
 * Model Admin
 * Mengelola autentikasi dan data pengelola dari tabel `admins`.
 */

namespace App\Models;

use App\Core\Model;

class Admin extends Model
{
    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM admins WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
