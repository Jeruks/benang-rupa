<?php
/**
 * Hapus Produk (Admin Delete Product)
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireAdminAuth();

$pdo = getDbConnection();
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        // Ambil nama sebelum dihapus
        $name = $pdo->query("SELECT name FROM products WHERE id = {$id}")->fetchColumn();

        // Hapus produk
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);

        setFlash('info', "Produk {$name} berhasil dihapus dari sistem.");
    } catch (Exception $e) {
        // Jika ada foreign key constraint (misal sudah pernah dipesan), set is_active = 0
        $pdo->prepare("UPDATE products SET is_active = 0 WHERE id = :id")->execute([':id' => $id]);
        setFlash('warning', "Produk telah dipesan sebelumnya, status diubah menjadi Nonaktif.");
    }
}

redirect('admin/products/index.php');

