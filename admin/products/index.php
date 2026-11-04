<?php
/**
 * Kelola Produk (Admin Products List)
 * Benang Rupa - Pakaian & Jahit
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireAdminAuth();

$pdo = getDbConnection();

// Ambil semua produk beserta nama kategori
$stmt = $pdo->query("
    SELECT p.*, c.name AS category_name 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
");
$products = $stmt->fetchAll();

$pageTitle = 'Kelola Koleksi Pakaian';
$activeAdminNav = 'products';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mx-auto max-w-[1280px] px-5 py-8 sm:px-8">
    
    <!-- Header -->
    <div class="border-b border-[#193b37]/10 pb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl text-[#193b37]">Koleksi Pakaian</h1>
            <p class="mt-1 text-xs text-[#61736d]">Daftar produk pakaian siap pakai yang tampil pada katalog website.</p>
        </div>
        <a href="<?= url('admin/products/create.php') ?>" 
           class="bg-[#193b37] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#28554e] inline-flex items-center gap-2">
            <span>+ Tambah Pakaian Baru</span>
        </a>
    </div>

    <!-- Products Table -->
    <div class="mt-8 overflow-x-auto border border-[#193b37]/15 bg-white">
        <table class="w-full text-left text-xs">
            <thead class="border-b border-[#193b37]/10 bg-[#faf9f5] text-[10px] font-bold uppercase tracking-wider text-[#6d817a]">
                <tr>
                    <th class="p-4">Foto</th>
                    <th class="p-4">Nama Pakaian</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4 text-right">Harga</th>
                    <th class="p-4 text-center">Stok</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#193b37]/10">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $p): ?>
                        <tr class="hover:bg-stone-50 transition-colors">
                            <td class="p-4 w-16">
                                <img src="<?= htmlspecialchars(getImageUrl($p['image'], 'products')) ?>" 
                                     alt="<?= sanitize($p['name']) ?>" 
                                     class="h-12 w-10 object-cover bg-[#d9dfd8]">
                            </td>
                            <td class="p-4">
                                <strong class="block text-[#193b37] text-sm"><?= sanitize($p['name']) ?></strong>
                                <span class="text-[11px] text-[#87968f]">Slug: <?= sanitize($p['slug']) ?></span>
                            </td>
                            <td class="p-4 text-[#61736d]">
                                <?= sanitize($p['category_name'] ?? 'Tanpa Kategori') ?>
                            </td>
                            <td class="p-4 text-right font-semibold text-[#193b37]">
                                <?= formatRupiah($p['price']) ?>
                            </td>
                            <td class="p-4 text-center">
                                <span class="font-bold <?= $p['stock'] < 5 ? 'text-amber-700' : 'text-[#193b37]' ?>">
                                    <?= $p['stock'] ?>
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <span class="inline-block px-2 py-0.5 text-[10px] font-semibold border rounded-xs <?= $p['is_active'] ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-stone-100 text-stone-600 border-stone-200' ?>">
                                    <?= $p['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <a href="<?= url('product-detail.php?id=' . $p['id']) ?>" target="_blank" class="text-[#6d817a] hover:text-[#193b37]" title="Lihat di Web">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="<?= url('admin/products/edit.php?id=' . $p['id']) ?>" class="text-[#193b37] font-semibold hover:underline">
                                    Ubah
                                </a>
                                <button type="button" 
                                        onclick="openDeleteModal('<?= url('admin/products/delete.php?id=' . $p['id']) ?>', '<?= addslashes(sanitize($p['name'])) ?>')" 
                                        class="text-rose-600 hover:underline cursor-pointer">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="p-8 text-center text-xs text-[#87968f]">
                            Belum ada koleksi pakaian di database.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

