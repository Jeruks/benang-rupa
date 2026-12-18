<?php
/**
 * Partial Form Produk (digunakan oleh create.php dan edit.php)
 */
?>
<form method="POST" action="<?= $formAction ?>" enctype="multipart/form-data" class="mt-8 border border-[#193b37]/15 bg-white p-6 sm:p-8 space-y-5">
    <?= csrfField() ?>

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
                   value="<?= htmlspecialchars((string)$formData['price']) ?>"
                   required
                   min="0"
                   placeholder="Contoh: 185000"
                   class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]">
            <?php if (isset($errors['price'])): ?>
                <p class="mt-1 text-xs text-rose-600"><?= $errors['price'] ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
        <div>
            <label for="stock" class="block text-xs font-semibold text-[#193b37]">Jumlah Stok *</label>
            <input type="number"
                   id="stock"
                   name="stock"
                   value="<?= htmlspecialchars((string)$formData['stock']) ?>"
                   required
                   min="0"
                   class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]">
            <?php if (isset($errors['stock'])): ?>
                <p class="mt-1 text-xs text-rose-600"><?= $errors['stock'] ?></p>
            <?php endif; ?>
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
                  placeholder="Ceritakan jenis bahan (linen/katun), petunjuk ukuran, dan keunggulan potongan..."
                  class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]"><?= htmlspecialchars($formData['description']) ?></textarea>
    </div>

    <div>
        <label class="block text-xs font-semibold text-[#193b37] mb-1.5">
            <?= !empty($existingImage) ? 'Foto Produk Saat Ini' : 'Foto Produk Pakaian' ?>
        </label>
        <?php if (!empty($existingImage)): ?>
            <div class="mb-3">
                <img src="<?= htmlspecialchars(getImageUrl($existingImage, 'products')) ?>"
                     alt="Foto Produk"
                     class="h-28 w-24 object-cover border border-[#193b37]/20 bg-[#d9dfd8]">
            </div>
        <?php endif; ?>
        <input type="file"
               name="image"
               accept="image/*"
               class="block w-full text-xs text-[#6d817a] file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-[#e1ebe5] file:text-[#193b37] hover:file:bg-[#d0dfd6] file:cursor-pointer">
        <p class="mt-1 text-[11px] text-[#87968f]">
            <?= !empty($existingImage)
                ? 'Kosongkan jika tidak ingin mengubah foto. Foto baru otomatis di-resize &amp; dikompres oleh sistem.'
                : 'Bebas upload foto kamera HP resolusi tinggi. Sistem otomatis me-resize dan mengompres ukuran file.' ?>
        </p>
        <?php if (isset($errors['image'])): ?>
            <p class="mt-1 text-xs text-rose-600"><?= $errors['image'] ?></p>
        <?php endif; ?>
    </div>

    <div class="pt-4 border-t border-[#193b37]/10 flex items-center justify-end gap-3">
        <a href="<?= url('admin/products') ?>" class="px-4 py-2 text-xs font-semibold text-[#6d817a] hover:text-[#193b37]">
            Batal
        </a>
        <button type="submit"
                class="bg-[#193b37] px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-[#28554e]">
            <?= $submitLabel ?>
        </button>
    </div>

</form>
