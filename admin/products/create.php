<?php
/**
 * Tambah Pakaian Baru (Admin Create Product)
 * Benang Rupa - Pakaian & Jahit
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireAdminAuth();

$pdo = getDbConnection();

// Ambil Kategori untuk Dropdown
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll();

$errors = [];
$formData = [
    'category_id' => '',
    'name'        => '',
    'description' => '',
    'price'       => '',
    'stock'       => '10',
    'is_active'   => '1',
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

    // Handle Upload Foto Produk (Smart ImgBB Cloud / Local Fallback)
    $imageUrl = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadRes = uploadImageSmart($_FILES['image'], UPLOAD_DIR_PRODUCTS);
        if ($uploadRes['success']) {
            $imageUrl = $uploadRes['url'] ?? $uploadRes['path'] ?? $uploadRes['filename'] ?? null;
        } else {
            $errors['image'] = $uploadRes['error'];
        }
    }

    if (empty($errors)) {
        try {
            $slug = slugify($formData['name']);
            
            // Cek keunikan slug
            $check = $pdo->prepare("SELECT id FROM products WHERE slug = :s LIMIT 1");
            $check->execute([':s' => $slug]);
            if ($check->fetchColumn()) {
                $slug .= '-' . time();
            }

            $stmt = $pdo->prepare("
                INSERT INTO products (category_id, name, slug, description, price, stock, image, is_active)
                VALUES (:cat_id, :name, :slug, :desc, :price, :stock, :img, :active)
            ");
            $stmt->execute([
                ':cat_id' => !empty($formData['category_id']) ? (int)$formData['category_id'] : null,
                ':name'   => $formData['name'],
                ':slug'   => $slug,
                ':desc'   => $formData['description'],
                ':price'  => (float)$formData['price'],
                ':stock'  => (int)$formData['stock'],
                ':img'    => $imageUrl,
                ':active' => $formData['is_active'],
            ]);

            setFlash('success', "Pakaian {$formData['name']} berhasil ditambahkan ke katalog!");
            redirect('admin/products/index.php');

        } catch (Exception $e) {
            $errors['general'] = 'Gagal menyimpan produk: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Tambah Pakaian Baru';
$activeAdminNav = 'products';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mx-auto max-w-[800px] px-5 py-8 sm:px-8">
    
    <div class="border-b border-[#193b37]/10 pb-6 flex items-center justify-between">
        <div>
            <h1 class="font-serif text-3xl text-[#193b37]">Tambah Pakaian Baru</h1>
            <p class="mt-1 text-xs text-[#61736d]">Masukkan informasi produk pakaian yang akan dipajang di etalase web.</p>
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

    <form method="POST" action="<?= url('admin/products/create.php') ?>" enctype="multipart/form-data" class="mt-8 border border-[#193b37]/15 bg-white p-6 sm:p-8 space-y-5">
        
        <!-- Nama Pakaian -->
        <div>
            <label for="name" class="block text-xs font-semibold text-[#193b37]">Nama Pakaian *</label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   value="<?= htmlspecialchars($formData['name']) ?>" 
                   required 
                   placeholder="Contoh: Kemeja Linen Kerah Shanghai" 
                   class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]">
            <?php if (isset($errors['name'])): ?>
                <p class="mt-1 text-xs text-rose-600"><?= $errors['name'] ?></p>
            <?php endif; ?>
        </div>

        <!-- Kategori & Harga -->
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
                       placeholder="Contoh: 185000" 
                       class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]">
                <?php if (isset($errors['price'])): ?>
                    <p class="mt-1 text-xs text-rose-600"><?= $errors['price'] ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Stok & Status Aktif -->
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

        <!-- Deskripsi -->
        <div>
            <label for="description" class="block text-xs font-semibold text-[#193b37]">Deskripsi &amp; Karakteristik Bahan</label>
            <textarea id="description" 
                      name="description" 
                      rows="4" 
                      placeholder="Ceritakan jenis bahan (linen/katun), petunjuk ukuran, dan keunggulan potongan..."
                      class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]"><?= htmlspecialchars($formData['description']) ?></textarea>
        </div>

        <!-- Upload Foto Produk -->
        <div>
            <label class="block text-xs font-semibold text-[#193b37] mb-1.5">Foto Produk Pakaian</label>
            <input type="file" 
                   name="image" 
                   accept="image/*" 
                   class="block w-full text-xs text-[#6d817a] file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-[#e1ebe5] file:text-[#193b37] hover:file:bg-[#d0dfd6] file:cursor-pointer">
            <p class="mt-1 text-[11px] text-[#87968f]">Bebas upload foto kamera HP resolusi tinggi. Sistem otomatis me-resize dan mengompres ukuran file agar hemat storage &amp; loading cepat.</p>
            <?php if (isset($errors['image'])): ?>
                <p class="mt-1 text-xs text-rose-600"><?= $errors['image'] ?></p>
            <?php endif; ?>
        </div>

        <!-- Tombol Aksi -->
        <div class="pt-4 border-t border-[#193b37]/10 flex items-center justify-end gap-3">
            <a href="<?= url('admin/products/index.php') ?>" class="px-4 py-2 text-xs font-semibold text-[#6d817a] hover:text-[#193b37]">
                Batal
            </a>
            <button type="submit" 
                    class="bg-[#193b37] px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-[#28554e]">
                Simpan Produk
            </button>
        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

