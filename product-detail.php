<?php
/**
 * Halaman Detail Produk (Product Detail)
 * Benang Rupa - Pakaian & Jahit (Figma Clean Minimalism)
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = getDbConnection();

// Ambil ID produk dari parameter URL
$productId = (int)($_GET['id'] ?? 0);

if ($productId <= 0) {
    setFlash('error', 'Produk tidak ditemukan.');
    redirect('products.php');
}

// Ambil detail produk beserta kategori
$stmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name, c.slug AS category_slug 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = :id AND p.is_active = 1
    LIMIT 1
");
$stmt->execute([':id' => $productId]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Produk yang Anda cari tidak tersedia atau telah dinonaktifkan.');
    redirect('products.php');
}

// Ambil 4 Produk Terkait (Rekomendasi Lainnya)
$relatedStmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name, c.slug AS category_slug 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id != :id AND p.is_active = 1
    ORDER BY (p.category_id = :cat_id) DESC, p.id DESC
    LIMIT 4
");
$relatedStmt->execute([
    ':id'     => $productId,
    ':cat_id' => $product['category_id'] ?? 0,
]);
$relatedProducts = $relatedStmt->fetchAll();

// Generate WhatsApp Order Direct Link
$waMessage = "Halo Admin " . APP_NAME . ", saya tertarik untuk memesan produk:\n\n"
    . "• Nama: {$product['name']}\n"
    . "• Harga: " . formatRupiah($product['price']) . "\n"
    . "• Link: " . url('product-detail.php?id=' . $product['id']) . "\n\n"
    . "Apakah produk ini masih tersedia?";
$waDirectUrl = generateWhatsAppUrl($waMessage);

$pageTitle = $product['name'];
$activeNav = 'products';

require_once __DIR__ . '/includes/header.php';
?>

<!-- ==================== BREADCRUMB ==================== -->
<div class="mx-auto max-w-[1280px] px-5 pt-8 sm:px-8">
    <nav class="flex items-center gap-2 text-xs text-[#6d817a]" aria-label="Breadcrumb">
        <a href="<?= url('') ?>" class="hover:text-[#193b37] transition-colors">Home</a>
        <span>/</span>
        <a href="<?= url('products.php') ?>" class="hover:text-[#193b37] transition-colors">Produk</a>
        <span>/</span>
        <?php if (!empty($product['category_slug'])): ?>
            <a href="<?= url('products.php?category=' . urlencode($product['category_slug'])) ?>" class="hover:text-[#193b37] transition-colors">
                <?= sanitize($product['category_name']) ?>
            </a>
            <span>/</span>
        <?php endif; ?>
        <span class="text-[#193b37] font-medium truncate max-w-[200px] sm:max-w-xs">
            <?= sanitize($product['name']) ?>
        </span>
    </nav>
</div>

<!-- ==================== PRODUCT DETAIL SECTION ==================== -->
<section class="mx-auto max-w-[1280px] px-5 py-10 sm:px-8 lg:py-16">
    <div class="grid gap-12 lg:grid-cols-[1.1fr_.9fr] lg:items-start lg:gap-16">
        
        <!-- Left: High-Res Product Image Showcase -->
        <div class="relative overflow-hidden bg-[#d9dfd8] aspect-[4/4.8] shadow-xs">
            <img src="<?= htmlspecialchars(getImageUrl($product['image'], 'products')) ?>" 
                 alt="<?= sanitize($product['name']) ?>" 
                 class="h-full w-full object-cover">
            
            <!-- Category Badge -->
            <span class="absolute left-4 top-4 bg-[#faf9f5] px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-[#193b37]">
                <?= sanitize($product['category_name'] ?? 'Pakaian') ?>
            </span>

            <?php if ($product['stock'] <= 0): ?>
                <span class="absolute right-4 top-4 bg-stone-900/90 text-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider">
                    Stok Habis
                </span>
            <?php endif; ?>
        </div>

        <!-- Right: Product Information & Purchase Actions -->
        <div class="flex flex-col">
            
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
                <?= sanitize($product['category_name'] ?? 'Koleksi Studio') ?>
            </p>

            <h1 class="mt-2 font-serif text-3xl sm:text-4xl lg:text-5xl tracking-tight text-[#193b37] leading-[1.1]">
                <?= sanitize($product['name']) ?>
            </h1>

            <div class="mt-4 flex items-baseline gap-4">
                <span class="text-2xl font-semibold text-[#193b37]">
                    <?= formatRupiah($product['price']) ?>
                </span>

                <!-- Stock Indicator -->
                <?php if ($product['stock'] > 5): ?>
                    <span class="inline-flex items-center gap-1.5 text-xs text-[#2e7d32]">
                        <span class="h-2 w-2 rounded-full bg-[#2e7d32]"></span>
                        Tersedia (<?= $product['stock'] ?> stok)
                    </span>
                <?php elseif ($product['stock'] > 0): ?>
                    <span class="inline-flex items-center gap-1.5 text-xs text-amber-700 font-medium">
                        <span class="h-2 w-2 rounded-full bg-amber-600"></span>
                        Stok menipis, sisa <?= $product['stock'] ?> item
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 text-xs text-rose-700 font-medium">
                        <span class="h-2 w-2 rounded-full bg-rose-600"></span>
                        Habis terjual
                    </span>
                <?php endif; ?>
            </div>

            <!-- Description -->
            <div class="mt-6 border-t border-[#193b37]/10 pt-6">
                <h2 class="text-xs font-bold uppercase tracking-[0.14em] text-[#6d817a]">Deskripsi Pakaian</h2>
                <p class="mt-3 text-sm leading-7 text-[#61736d] whitespace-pre-line">
                    <?= sanitize($product['description'] ?: 'Pakaian harian berkualitas tinggi dengan bahan pilihan yang nyaman dan jahitan presisi.') ?>
                </p>
            </div>

            <!-- Add to Cart / Order Actions -->
            <?php if ($product['stock'] > 0): ?>
                <form action="<?= url('cart.php?action=add') ?>" method="POST" class="mt-8 space-y-4">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                    <!-- Quantity Control -->
                    <div>
                        <label for="quantity" class="block text-xs font-semibold text-[#193b37] mb-2">Jumlah Pesanan</label>
                        <div class="inline-flex items-center border border-[#193b37]/25 bg-white">
                            <button type="button" 
                                    onclick="adjustQty(-1)" 
                                    class="px-3.5 py-2 text-sm text-[#193b37] hover:bg-[#faf9f5] transition-colors focus:outline-none">
                                −
                            </button>
                            <input type="number" 
                                   id="quantity" 
                                   name="quantity" 
                                   value="1" 
                                   min="1" 
                                   max="<?= $product['stock'] ?>" 
                                   class="w-12 text-center text-sm font-semibold outline-none bg-transparent [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                            <button type="button" 
                                    onclick="adjustQty(1)" 
                                    class="px-3.5 py-2 text-sm text-[#193b37] hover:bg-[#faf9f5] transition-colors focus:outline-none">
                                +
                            </button>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit" 
                                class="flex-1 bg-[#193b37] px-6 py-3.5 text-center text-sm font-semibold text-white transition hover:bg-[#28554e] flex items-center justify-center gap-2">
                            <i class="fa-solid fa-bag-shopping text-xs"></i>
                            <span>Tambah ke Keranjang</span>
                        </button>

                        <a href="<?= $waDirectUrl ?>" 
                           target="_blank" 
                           rel="noopener" 
                           class="border border-[#193b37]/30 px-6 py-3.5 text-center text-sm font-semibold text-[#193b37] transition hover:border-[#193b37] hover:bg-stone-50 flex items-center justify-center gap-2">
                            <i class="fa-brands fa-whatsapp text-base text-emerald-700"></i>
                            <span>Beli Cepat via WA</span>
                        </a>
                    </div>
                </form>
            <?php else: ?>
                <div class="mt-8 p-4 bg-stone-100 border border-stone-200 text-stone-700 text-sm">
                    <p class="font-semibold">Stok Saat Ini Kosong</p>
                    <p class="text-xs text-stone-500 mt-1">Anda bisa menghubungi pengrajin via WhatsApp untuk meminta pembuatan ulang atau pesanan jahit custom serupa.</p>
                    <a href="<?= $waDirectUrl ?>" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-2 text-xs font-semibold text-[#193b37] hover:underline">
                        <span>Tanyakan ketersediaan / pre-order jahit</span>
                        <span>→</span>
                    </a>
                </div>
            <?php endif; ?>

            <!-- Additional UMKM Value Props -->
            <div class="mt-10 border-t border-[#193b37]/10 pt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-[#61736d]">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-scissors text-[#193b37] mt-0.5 text-sm"></i>
                    <div>
                        <strong class="block text-[#193b37] font-semibold">Layanan Permak Pas</strong>
                        <span>Bisa disesuaikan panjang atau ukurannya langsung di studio kami.</span>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-leaf text-[#193b37] mt-0.5 text-sm"></i>
                    <div>
                        <strong class="block text-[#193b37] font-semibold">Bahan Bernapas Alami</strong>
                        <span>Serat pilihan lembut yang sejuk dan ramah untuk pemakaian harian.</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ==================== RELATED PRODUCTS SECTION ==================== -->
<?php if (!empty($relatedProducts)): ?>
<section class="border-t border-[#193b37]/10 bg-[#f2f1eb]/50 py-16">
    <div class="mx-auto max-w-[1280px] px-5 sm:px-8">
        
        <div class="mb-8 flex items-end justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
                    Rekomendasi Terkait
                </p>
                <h2 class="mt-2 font-serif text-3xl tracking-[-.04em] text-[#193b37]">
                    Koleksi pakaian lainnya
                </h2>
            </div>
            <a href="<?= url('products.php') ?>" 
               class="border-b border-[#193b37] pb-0.5 text-xs font-semibold text-[#193b37] hover:opacity-80 transition-opacity">
                Lihat Semua
            </a>
        </div>

        <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-4">
            <?php foreach ($relatedProducts as $rel): ?>
                <article class="group">
                    <div class="relative overflow-hidden bg-[#d9dfd8]">
                        <a href="<?= url('product-detail.php?id=' . $rel['id']) ?>" class="block">
                            <img src="<?= htmlspecialchars(getImageUrl($rel['image'], 'products')) ?>" 
                                 alt="<?= sanitize($rel['name']) ?>" 
                                 class="aspect-[.86] w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                                 loading="lazy">
                        </a>
                        <span class="absolute left-3 top-3 bg-[#faf9f5] px-2 py-1 text-[9px] font-bold uppercase tracking-wider text-[#193b37]">
                            <?= sanitize($rel['category_name'] ?? 'Pilihan') ?>
                        </span>
                    </div>
                    <div class="flex items-start justify-between gap-3 pt-3">
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-semibold text-[#193b37] truncate">
                                <a href="<?= url('product-detail.php?id=' . $rel['id']) ?>" class="hover:underline">
                                    <?= sanitize($rel['name']) ?>
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-[#61736d]">
                                <?= formatRupiah($rel['price']) ?>
                            </p>
                        </div>
                        <a href="<?= url('product-detail.php?id=' . $rel['id']) ?>" 
                           class="border-b border-[#193b37]/40 pb-0.5 text-xs font-semibold text-[#193b37] hover:border-[#193b37]">
                            Detail
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>

<script>
    function adjustQty(change) {
        const input = document.getElementById('quantity');
        if (!input) return;
        const current = parseInt(input.value) || 1;
        const min = parseInt(input.min) || 1;
        const max = parseInt(input.max) || 99;
        const next = current + change;
        if (next >= min && next <= max) {
            input.value = next;
        }
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

