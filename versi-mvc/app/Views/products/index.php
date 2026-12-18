<?php
/**
 * View: Katalog Produk (Products Index)
 */
?>
<section class="mx-auto max-w-[1280px] px-5 py-12 sm:px-8 sm:py-16">

    <div class="border-b border-[#193b37]/10 pb-8">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
            Koleksi pakaian
        </p>
        <h1 class="mt-2 font-serif text-5xl tracking-[-.05em] sm:text-6xl text-[#193b37]">
            Produk
        </h1>
        <p class="mt-3 max-w-lg text-sm leading-6 text-[#61736d]">
            Pilihan pakaian yang dirancang agar mudah dipadu-padankan dan nyaman digunakan.
        </p>
    </div>

    <div class="my-7 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

        <form method="GET" action="<?= url('products') ?>" class="flex max-w-md flex-1 items-center gap-3 border-b border-[#193b37]/30 py-3 text-sm focus-within:border-[#193b37] transition-colors">
            <?php if ($selectedCategory !== '' && $selectedCategory !== 'semua'): ?>
                <input type="hidden" name="category" value="<?= htmlspecialchars($selectedCategory) ?>">
            <?php endif; ?>
            <?php if ($sort !== 'terbaru'): ?>
                <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
            <?php endif; ?>

            <span class="text-lg text-[#193b37]/60">⌕</span>
            <input type="text"
                   id="product-search-input"
                   name="q"
                   value="<?= htmlspecialchars($searchQuery) ?>"
                   placeholder="Cari produk"
                   class="w-full bg-transparent outline-none placeholder:text-[#87968f] text-[#193b37]">

            <?php if ($searchQuery !== ''): ?>
                <a href="<?= url('products' . ($selectedCategory !== '' && $selectedCategory !== 'semua' ? '?category=' . urlencode($selectedCategory) : '')) ?>"
                   class="text-xs text-[#87968f] hover:text-[#193b37] px-1"
                   title="Hapus pencarian">
                    ✕
                </a>
            <?php endif; ?>
        </form>

        <div class="flex items-center justify-between gap-3">
            <span class="text-xs text-[#6d817a]" id="product-count-display">
                <span id="product-count-num"><?= count($products) ?></span> produk
            </span>

            <form method="GET" action="<?= url('products') ?>" id="sort-form" class="inline">
                <?php if ($searchQuery !== ''): ?>
                    <input type="hidden" name="q" value="<?= htmlspecialchars($searchQuery) ?>">
                <?php endif; ?>
                <?php if ($selectedCategory !== '' && $selectedCategory !== 'semua'): ?>
                    <input type="hidden" name="category" value="<?= htmlspecialchars($selectedCategory) ?>">
                <?php endif; ?>

                <select name="sort"
                        onchange="this.form.submit()"
                        class="border border-[#193b37]/20 bg-transparent px-3 py-2 text-xs outline-none text-[#193b37] cursor-pointer hover:border-[#193b37]/50 transition-colors">
                    <option value="terbaru" <?= $sort === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="termurah" <?= $sort === 'termurah' ? 'selected' : '' ?>>Harga terendah</option>
                    <option value="termahal" <?= $sort === 'termahal' ? 'selected' : '' ?>>Harga tertinggi</option>
                </select>
            </form>
        </div>

    </div>

    <div class="mb-8 flex gap-2 overflow-x-auto pb-1 scrollbar-none">
        <?php
        $allActive = ($selectedCategory === 'semua' || $selectedCategory === '');
        $allUrl    = url('products' . ($searchQuery !== '' ? '?q=' . urlencode($searchQuery) : '') . ($sort !== 'terbaru' ? ($searchQuery !== '' ? '&' : '?') . 'sort=' . urlencode($sort) : ''));
        ?>
        <a href="<?= $allUrl ?>"
           class="whitespace-nowrap border px-3 py-2 text-xs transition <?= $allActive ? 'border-[#193b37] bg-[#193b37] text-white font-medium' : 'border-[#193b37]/15 text-[#193b37] hover:border-[#193b37]/50' ?>">
            Semua
        </a>

        <?php foreach ($categories as $cat):
            $isActive = ($selectedCategory === $cat['slug'] || $selectedCategory == $cat['id']);
            $catUrl   = url('products?category=' . urlencode($cat['slug']) . ($searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '') . ($sort !== 'terbaru' ? '&sort=' . urlencode($sort) : ''));
        ?>
            <a href="<?= $catUrl ?>"
               class="whitespace-nowrap border px-3 py-2 text-xs transition <?= $isActive ? 'border-[#193b37] bg-[#193b37] text-white font-medium' : 'border-[#193b37]/15 text-[#193b37] hover:border-[#193b37]/50' ?>">
                <?= sanitize($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($products)): ?>
        <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4" id="products-grid">
            <?php foreach ($products as $prod): ?>
                <article class="group product-card"
                         data-name="<?= strtolower(sanitize($prod['name'])) ?>"
                         data-category="<?= sanitize($prod['category_slug'] ?? '') ?>">

                    <div class="relative overflow-hidden bg-[#d9dfd8]">
                        <a href="<?= url('products/' . $prod['id']) ?>" class="block">
                            <img src="<?= htmlspecialchars(getImageUrl($prod['image'], 'products')) ?>"
                                 alt="<?= sanitize($prod['name']) ?>"
                                 class="aspect-[.86] w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                                 loading="lazy">
                        </a>

                        <span class="absolute left-3 top-3 bg-[#faf9f5] px-2 py-1 text-[9px] font-bold uppercase tracking-wider text-[#193b37] shadow-xs">
                            <?= sanitize($prod['category_name'] ?? 'Pakaian') ?>
                        </span>

                        <?php if ($prod['stock'] <= 0): ?>
                            <span class="absolute right-3 top-3 bg-stone-900/90 text-white px-2 py-1 text-[9px] font-bold uppercase tracking-wider">
                                Habis
                            </span>
                        <?php elseif ($prod['stock'] < 5): ?>
                            <span class="absolute right-3 top-3 bg-amber-800/90 text-white px-2 py-1 text-[9px] font-bold tracking-wider">
                                Sisa <?= $prod['stock'] ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="flex items-start justify-between gap-4 pt-3">
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-semibold text-[#193b37] truncate" title="<?= sanitize($prod['name']) ?>">
                                <a href="<?= url('products/' . $prod['id']) ?>" class="hover:underline">
                                    <?= sanitize($prod['name']) ?>
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-[#61736d]">
                                <?= formatRupiah($prod['price']) ?>
                            </p>
                        </div>
                        <a href="<?= url('products/' . $prod['id']) ?>"
                           class="border-b border-[#193b37]/40 pb-0.5 text-xs font-semibold text-[#193b37] hover:border-[#193b37] transition-colors whitespace-nowrap">
                            Detail
                        </a>
                    </div>

                </article>
            <?php endforeach; ?>
        </div>

        <div id="no-match-client" class="hidden py-24 text-center text-sm text-[#6d817a]">
            Produk tidak ditemukan. Coba kata kunci lain.
        </div>
    <?php else: ?>
        <div class="py-24 text-center">
            <p class="text-sm text-[#6d817a]">
                Produk tidak ditemukan. Coba kata kunci lain.
            </p>
            <a href="<?= url('products') ?>"
               class="mt-4 inline-block border-b border-[#193b37] pb-1 text-xs font-semibold text-[#193b37] hover:opacity-80 transition-opacity">
                Lihat Semua Koleksi
            </a>
        </div>
    <?php endif; ?>

</section>

<script>
    const searchInput  = document.getElementById('product-search-input');
    const cards        = document.querySelectorAll('.product-card');
    const countDisplay = document.getElementById('product-count-num');
    const noMatchMsg   = document.getElementById('no-match-client');

    if (searchInput && cards.length > 0) {
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();
            let visibleCount = 0;

            cards.forEach(card => {
                const name = card.getAttribute('data-name') || '';
                if (query === '' || name.includes(query)) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (countDisplay) countDisplay.textContent = visibleCount;
            if (noMatchMsg) {
                noMatchMsg.classList.toggle('hidden', visibleCount !== 0);
            }
        });
    }
</script>
