<?php
/**
 * Model Service
 * Mengelola daftar layanan jasa jahit dari tabel `services`.
 */

namespace App\Models;

use App\Core\Model;

class Service extends Model
{
    public function getAllActive(): array
    {
        return $this->db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY id ASC")->fetchAll();
    }
}
