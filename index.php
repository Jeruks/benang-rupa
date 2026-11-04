<?php
/**
 * Halaman Utama (Homepage)
 * Benang Rupa - Pakaian & Jahit (Exact Figma Clean Minimalism)
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = getDbConnection();

// Ambil 3 Produk Pilihan Minggu Ini (Sesuai Layout Figma)
$productsStmt = $pdo->query("
    SELECT p.*, c.name AS category_name, c.slug AS category_slug 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.is_active = 1
    ORDER BY p.id ASC
    LIMIT 3
");
$featuredProducts = $productsStmt->fetchAll();

$pageTitle = 'Pakaian sehari-hari, dibuat lebih berarti';
$activeNav = 'home';

require_once __DIR__ . '/includes/header.php';
?>

<!-- ==================== HERO SECTION (EXACT FIGMA DESIGN) ==================== -->
<section class="mx-auto grid max-w-[1280px] gap-10 px-5 py-12 sm:px-8 lg:grid-cols-[.9fr_1.1fr] lg:items-center lg:gap-16 lg:py-20">
    
    <!-- Left Column: Copy & Actions -->
    <div class="order-2 lg:order-1">
        <p class="mb-5 text-[11px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
            Pakaian sehari-hari, dibuat lebih berarti
        </p>

        <h1 class="max-w-xl font-serif text-5xl leading-[.96] tracking-[-0.045em] sm:text-6xl lg:text-7xl text-[#193b37]">
            Yang nyaman dipakai, <em class="font-normal text-[#56776c] italic">dekat di hati.</em>
        </h1>

        <p class="mt-7 max-w-md text-base leading-7 text-[#61736d]">
            Koleksi pakaian siap pakai dan jasa jahit yang dibuat perlahan, untuk menemani keseharian Anda dengan pas.
        </p>

        <!-- Action Buttons -->
        <div class="mt-9 flex flex-wrap gap-3">
            <a href="<?= url('products.php') ?>" 
               class="group inline-flex items-center gap-2 bg-[#193b37] px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-[#28554e]">
                <span>Lihat Produk</span>
                <span class="inline-block transition-transform group-hover:translate-x-1">→</span>
            </a>

            <a href="<?= url('services.php') ?>" 
               class="group inline-flex items-center gap-2 border border-[#193b37]/25 px-5 py-3.5 text-sm font-semibold text-[#193b37] transition hover:border-[#193b37]">
                <span>Pesan Jasa</span>
                <span class="inline-block transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 -rotate-45">→</span>
            </a>
        </div>

        <p class="mt-12 border-t border-[#193b37]/10 pt-4 text-xs leading-5 text-[#6d817a]">
            Dirancang dan dijahit dari studio kecil kami di Yogyakarta.
        </p>
    </div>

    <!-- Right Column: Visual Image with Floating Text Card -->
    <div class="order-1 relative lg:order-2">
        <div class="aspect-[4/4.7] overflow-hidden bg-[#d9dfd8]">
            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1200&q=90" 
                 alt="Pakaian harian terkurasi di gantungan kayu" 
                 class="h-full w-full object-cover">
        </div>
        <div class="absolute -bottom-5 -left-2 max-w-[195px] bg-[#e1ebe5] p-4 sm:-left-7 sm:bottom-8 shadow-sm">
            <p class="font-serif text-lg leading-5 text-[#193b37]">
                Potongan yang dibuat untuk gerak sehari-hari.
            </p>
        </div>
    </div>

</section>

<!-- ==================== SECTION: PILIHAN MINGGU INI ==================== -->
<section class="border-y border-[#193b37]/10 bg-[#f2f1eb]">
    <div class="mx-auto max-w-[1280px] px-5 py-16 sm:px-8">
        
        <div class="mb-8 flex items-end justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
                    Pilihan minggu ini
                </p>
                <h2 class="mt-2 font-serif text-4xl tracking-[-.04em] text-[#193b37]">
                    Siap menemani hari Anda.
                </h2>
            </div>
            <a href="<?= url('products.php') ?>" 
               class="hidden border-b border-[#193b37] pb-1 text-sm font-semibold text-[#193b37] sm:block hover:opacity-80 transition-opacity">
                Lihat Semua Produk
            </a>
        </div>

        <!-- 3 Product Cards Grid (Matching Figma) -->
        <div class="grid gap-5 sm:grid-cols-3">
            <?php foreach ($featuredProducts as $prod): ?>
                <article class="group">
                    <div class="relative overflow-hidden bg-[#d9dfd8]">
                        <img src="<?= htmlspecialchars(getImageUrl($prod['image'], 'products')) ?>" 
                             alt="<?= sanitize($prod['name']) ?>" 
                             class="aspect-[.86] w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                        <span class="absolute left-3 top-3 bg-[#faf9f5] px-2 py-1 text-[9px] font-bold uppercase tracking-wider text-[#193b37]">
                            <?= sanitize($prod['category_name'] ?? 'Pilihan') ?>
                        </span>
                    </div>
                    <div class="flex items-start justify-between gap-4 pt-3">
                        <div>
                            <h3 class="text-sm font-semibold text-[#193b37]">
                                <a href="<?= url('product-detail.php?id=' . $prod['id']) ?>" class="hover:underline">
                                    <?= sanitize($prod['name']) ?>
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-[#61736d]">
                                <?= formatRupiah($prod['price']) ?>
                            </p>
                        </div>
                        <a href="<?= url('product-detail.php?id=' . $prod['id']) ?>" 
                           class="border-b border-[#193b37]/40 pb-0.5 text-xs font-semibold text-[#193b37] hover:border-[#193b37] transition-colors">
                            Detail
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <a href="<?= url('products.php') ?>" 
           class="mt-8 inline-block border-b border-[#193b37] pb-1 text-sm font-semibold text-[#193b37] sm:hidden">
            Lihat Semua Produk
        </a>

    </div>
</section>

<!-- ==================== SECTION: JASA JAHIT HIGHLIGHT ==================== -->
<section class="mx-auto grid max-w-[1280px] gap-9 px-5 py-16 sm:px-8 lg:grid-cols-[1fr_.85fr] lg:gap-20 lg:py-24 items-center">
    
    <!-- Image with Tag -->
    <div class="relative">
        <img class="aspect-[1.24/1] w-full object-cover bg-[#d9dfd8]" 
             src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1000&q=85" 
             alt="Detail proses menjahit pakaian">
        <span class="absolute right-4 top-4 bg-[#faf9f5] px-3 py-2 text-[10px] font-bold uppercase tracking-[.14em] text-[#193b37] font-semibold">
            Jasa jahit
        </span>
    </div>

    <!-- Copy & Action -->
    <div class="flex flex-col justify-center">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
            Untuk yang ingin lebih personal
        </p>

        <h2 class="mt-3 font-serif text-4xl leading-none tracking-[-.04em] sm:text-5xl text-[#193b37]">
            Pakaian yang mengikuti bentuk dan cerita Anda.
        </h2>

        <p class="mt-5 max-w-md leading-7 text-[#61736d]">
            Dari penyesuaian sederhana hingga pakaian custom, kami membantu mewujudkan yang Anda butuhkan—dengan proses yang mudah dan jelas.
        </p>

        <a href="<?= url('services.php') ?>" 
           class="group mt-7 flex w-fit items-center gap-3 border-b border-[#193b37] pb-1 text-sm font-semibold text-[#193b37] hover:opacity-80 transition-opacity">
            <span>Lihat Jasa</span>
            <span class="inline-block transition-transform group-hover:translate-x-1">→</span>
        </a>
    </div>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
