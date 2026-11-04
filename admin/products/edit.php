<?php
/**
 * Ubah Produk (Admin Edit Product)
 * Benang Rupa - Pakaian & Jahit
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireAdminAuth();

$pdo = getDbConnection();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('admin/products/index.php');
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Produk tidak ditemukan.');
    redirect('admin/products/index.php');
}

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll();

$errors = [];
$formData = [
    'category_id' => $product['category_id'] ?? '',
    'name'        => $product['name'],
    'description' => $product['description'] ?? '',
    'price'       => $product['price'],
    'stock'       => $product['stock'],
    'is_active'   => $product['is_active'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['category_id'] = trim($_POST['category_id'] ?? '');
    $formData['name']        = trim($_POST['name'] ?? '');
    $formData['description'] = trim($_POST['description'] ?? '');
    $formData['price']       = trim($_POST['price'] ?? '');
    $formData['stock']       = trim($_POST['stock'] ?? '0');
    $formData['is_active']   = isset($_POST['is_active']) ? 1 : 0;

    if (empty($formData['name'])) {
        $errors['name'] = 'Nama produk wajib diisi.';
    }
    if (empty($formData['price']) || !is_numeric($formData['price'])) {
        $errors['price'] = 'Harga harus berupa angka valid.';
    }
    if (!is_numeric($formData['stock'])) {
        $errors['stock'] = 'Stok harus berupa angka valid.';
    }

    $imageUrl = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadRes = uploadImageSmart($_FILES['image'], UPLOAD_DIR_PRODUCTS);
        if ($uploadRes['success']) {
            $imageUrl = $uploadRes['url'] ?? $uploadRes['path'] ?? $uploadRes['filename'] ?? $product['image'];
        } else {
            $errors['image'] = $uploadRes['error'];
        }
    }

    if (empty($errors)) {
        try {
            $updateStmt = $pdo->prepare("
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
            $updateStmt->execute([
                ':cat_id' => !empty($formData['category_id']) ? (int)$formData['category_id'] : null,
                ':name'   => $formData['name'],
                ':desc'   => $formData['description'],
                ':price'  => (float)$formData['price'],
                ':stock'  => (int)$formData['stock'],
                ':img'    => $imageUrl,
                ':active' => $formData['is_active'],
                ':id'     => $id,
            ]);

            setFlash('success', "Produk {$formData['name']} berhasil diperbarui!");
            redirect('admin/products/index.php');

        } catch (Exception $e) {
            $errors['general'] = 'Gagal memperbarui produk: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Ubah Produk — ' . $product['name'];
$activeAdminNav = 'products';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mx-auto max-w-[800px] px-5 py-8 sm:px-8">
    
    <div class="border-b border-[#193b37]/10 pb-6 flex items-center justify-between">
        <div>
            <h1 class="font-serif text-3xl text-[#193b37]">Ubah Data Pakaian</h1>
            <p class="mt-1 text-xs text-[#61736d]">Edit spesifikasi, harga, stok, atau gambar pakaian.</p>
        </div>
        <a href="<?= url('admin/products/index.php') ?>" class="text-xs text-[#6d817a] hover:text-[#193b37]">
            ← Kembali
        </a>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="mt-6 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <?= sanitize($errors['general']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= url('admin/products/edit.php?id=' . $id) ?>" enctype="multipart/form-data" class="mt-8 border border-[#193b37]/15 bg-white p-6 sm:p-8 space-y-5">
        
        <div>
            <label for="name" class="block text-xs font-semibold text-[#193b37]">Nama Pakaian *</label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   value="<?= htmlspecialchars($formData['name']) ?>" 
                   required 
                   class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="category_id" class="block text-xs font-semibold text-[#193b37]">Kategori Pakaian</label>
                <select id="category_id" 
                        name="category_id" 
                        class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $formData['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                            <?= sanitize($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="price" class="block text-xs font-semibold text-[#193b37]">Harga (Rupiah) *</label>
                <input type="number" 
                       id="price" 
                       name="price" 
                       value="<?= htmlspecialchars($formData['price']) ?>" 
                       required 
                       class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
            <div>
                <label for="stock" class="block text-xs font-semibold text-[#193b37]">Jumlah Stok *</label>
                <input type="number" 
                       id="stock" 
                       name="stock" 
                       value="<?= htmlspecialchars($formData['stock']) ?>" 
                       required 
                       min="0" 
                       class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]">
            </div>

            <div class="sm:pt-5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" <?= $formData['is_active'] ? 'checked' : '' ?> class="accent-[#193b37] h-4 w-4">
                    <span class="text-xs font-semibold text-[#193b37]">Tampilkan di Katalog (Aktif)</span>
                </label>
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-semibold text-[#193b37]">Deskripsi &amp; Karakteristik Bahan</label>
            <textarea id="description" 
                      name="description" 
                      rows="4" 
                      class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]"><?= htmlspecialchars($formData['description']) ?></textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#193b37] mb-1.5">Foto Produk Saat Ini</label>
            <?php if (!empty($product['image'])): ?>
                <div class="mb-3">
                    <img src="<?= htmlspecialchars(getImageUrl($product['image'], 'products')) ?>" 
                         alt="Foto Produk" 
                         class="h-28 w-24 object-cover border border-[#193b37]/20 bg-[#d9dfd8]">
                </div>
            <?php endif; ?>
            <input type="file" 
                   name="image" 
                   accept="image/*" 
                   class="block w-full text-xs text-[#6d817a] file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-[#e1ebe5] file:text-[#193b37] hover:file:bg-[#d0dfd6] file:cursor-pointer">
            <span class="text-[11px] text-[#87968f] block mt-1">Kosongkan jika tidak ingin mengubah foto. Foto baru otomatis di-resize &amp; dikompres oleh sistem.</span>
        </div>

        <div class="pt-4 border-t border-[#193b37]/10 flex items-center justify-end gap-3">
            <a href="<?= url('admin/products/index.php') ?>" class="px-4 py-2 text-xs font-semibold text-[#6d817a] hover:text-[#193b37]">
                Batal
            </a>
            <button type="submit" 
                    class="bg-[#193b37] px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-[#28554e]">
                Perbarui Produk
            </button>
        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

