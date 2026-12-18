<?php
/**
 * View: Edit Produk (Admin)
 */
?>
<div class="mx-auto max-w-[800px] px-5 py-8 sm:px-8">

    <div class="border-b border-[#193b37]/10 pb-6 flex items-center justify-between">
        <div>
            <h1 class="font-serif text-3xl text-[#193b37]">Ubah Data Pakaian</h1>
            <p class="mt-1 text-xs text-[#61736d]">Edit spesifikasi, harga, stok, atau gambar pakaian.</p>
        </div>
        <a href="<?= url('admin/products') ?>" class="text-xs text-[#6d817a] hover:text-[#193b37]">
            ← Kembali
        </a>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="mt-6 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <?= sanitize($errors['general']) ?>
        </div>
    <?php endif; ?>

    <?php
    $formAction    = url('admin/products/edit/' . $product['id']);
    $submitLabel   = 'Perbarui Produk';
    $existingImage = $product['image'] ?? null;
    require __DIR__ . '/_form.php';
    ?>

</div>
