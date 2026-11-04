<?php
/**
 * Halaman Keranjang Belanja (Shopping Cart)
 * Benang Rupa - Pakaian & Jahit (Figma Clean Minimalism)
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = getDbConnection();

// Inisialisasi Cart di Session
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_GET['action'] ?? '';

// ==================== HANDLE CART ACTIONS ====================

// 1. TAMBAH KE KERANJANG
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity  = max(1, (int)($_POST['quantity'] ?? 1));

    $stmt = $pdo->prepare("SELECT id, name, price, stock, image, category_id FROM products WHERE id = :id AND is_active = 1 LIMIT 1");
    $stmt->execute([':id' => $productId]);
    $prod = $stmt->fetch();

    if ($prod) {
        $currentInCart = $_SESSION['cart'][$productId]['quantity'] ?? 0;
        $newQuantity   = $currentInCart + $quantity;

        // Cek ketersediaan stok
        if ($newQuantity > $prod['stock']) {
            $newQuantity = $prod['stock'];
            setFlash('warning', "Jumlah disesuaikan dengan sisa stok maksimal yang tersedia ({$prod['stock']} item).");
        } else {
            setFlash('success', "{$prod['name']} berhasil ditambahkan ke keranjang belanja!");
        }

        if ($newQuantity > 0) {
            $_SESSION['cart'][$productId] = [
                'id'       => $prod['id'],
                'name'     => $prod['name'],
                'price'    => (float)$prod['price'],
                'stock'    => (int)$prod['stock'],
                'image'    => $prod['image'],
                'quantity' => $newQuantity,
            ];
        }
    } else {
        setFlash('error', 'Produk tidak ditemukan atau sudah tidak aktif.');
    }

    redirect('cart.php');
}

// 2. PERBARUI JUMLAH (UPDATE QUANTITY)
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantities = $_POST['quantities'] ?? [];

    if (is_array($quantities)) {
        foreach ($quantities as $id => $qty) {
            $id = (int)$id;
            $qty = (int)$qty;

            if (isset($_SESSION['cart'][$id])) {
                if ($qty <= 0) {
                    unset($_SESSION['cart'][$id]);
                } else {
                    $stock = $_SESSION['cart'][$id]['stock'] ?? 99;
                    $_SESSION['cart'][$id]['quantity'] = min($qty, $stock);
                }
            }
        }
        setFlash('success', 'Keranjang belanja berhasil diperbarui.');
    }

    redirect('cart.php');
}

// 3. HAPUS SATU ITEM
if ($action === 'remove') {
    $removeId = (int)($_GET['id'] ?? 0);
    if (isset($_SESSION['cart'][$removeId])) {
        $removedName = $_SESSION['cart'][$removeId]['name'] ?? 'Item';
        unset($_SESSION['cart'][$removeId]);
        setFlash('info', "{$removedName} telah dihapus dari keranjang.");
    }
    redirect('cart.php');
}

// 4. KOSONGKAN KERANJANG
if ($action === 'clear') {
    $_SESSION['cart'] = [];
    setFlash('info', 'Keranjang belanja telah dikosongkan.');
    redirect('cart.php');
}

// ==================== HITUNG TOTAL HARGA ====================
$cartItems = $_SESSION['cart'];
$subtotal = 0;
$totalItems = 0;

foreach ($cartItems as $item) {
    $subtotal += ($item['price'] * $item['quantity']);
    $totalItems += $item['quantity'];
}

$pageTitle = 'Keranjang Belanja';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ==================== HALAMAN KERANJANG BELANJA ==================== -->
<section class="mx-auto max-w-[1280px] px-5 py-12 sm:px-8 sm:py-16">

    <!-- Header Section -->
    <div class="border-b border-[#193b37]/10 pb-8">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
            Pesanan Pakaian
        </p>
        <h1 class="mt-2 font-serif text-4xl sm:text-5xl tracking-[-.05em] text-[#193b37]">
            Keranjang Belanja
        </h1>
        <p class="mt-3 max-w-lg text-sm leading-6 text-[#61736d]">
            Periksa kembali pakaian pilihan Anda sebelum melanjutkan ke formulir pemesanan.
        </p>
    </div>

    <?php if (!empty($cartItems)): ?>

        <div class="mt-10 grid gap-12 lg:grid-cols-[1.3fr_.7fr] lg:items-start">
            
            <!-- Left: Table of Cart Items -->
            <form action="<?= url('cart.php?action=update') ?>" method="POST" id="cart-form">
                <div class="border-b border-[#193b37]/10">
                    
                    <!-- Table Header -->
                    <div class="hidden sm:grid sm:grid-cols-[2fr_1fr_1fr_auto] gap-4 pb-3 text-[11px] font-bold uppercase tracking-wider text-[#6d817a]">
                        <span>Produk</span>
                        <span class="text-center">Jumlah</span>
                        <span class="text-right">Subtotal</span>
                        <span class="w-8"></span>
                    </div>

                    <!-- Items List -->
                    <div class="divide-y divide-[#193b37]/10">
                        <?php foreach ($cartItems as $pId => $item): 
                            $itemSubtotal = $item['price'] * $item['quantity'];
                        ?>
                            <div class="py-5 flex flex-col sm:grid sm:grid-cols-[2fr_1fr_1fr_auto] gap-4 items-center">
                                
                                <!-- Product Info & Image -->
                                <div class="flex items-center gap-4 w-full">
                                    <div class="h-20 w-16 flex-shrink-0 overflow-hidden bg-[#d9dfd8]">
                                        <img src="<?= htmlspecialchars(getImageUrl($item['image'], 'products')) ?>" 
                                             alt="<?= sanitize($item['name']) ?>" 
                                             class="h-full w-full object-cover">
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-semibold text-[#193b37]">
                                            <a href="<?= url('product-detail.php?id=' . $pId) ?>" class="hover:underline">
                                                <?= sanitize($item['name']) ?>
                                            </a>
                                        </h3>
                                        <p class="mt-1 text-xs text-[#61736d]">
                                            <?= formatRupiah($item['price']) ?>
                                        </p>
                                    </div>
                                </div>

                                <!-- Quantity Controls -->
                                <div class="flex items-center justify-between sm:justify-center w-full sm:w-auto">
                                    <span class="text-xs text-[#6d817a] sm:hidden">Jumlah:</span>
                                    <div class="inline-flex items-center border border-[#193b37]/20 bg-white">
                                        <button type="button" 
                                                onclick="updateCartItem(<?= $pId ?>, -1)" 
                                                class="px-2.5 py-1 text-xs text-[#193b37] hover:bg-[#faf9f5]">
                                            −
                                        </button>
                                        <input type="number" 
                                               id="qty-<?= $pId ?>" 
                                               name="quantities[<?= $pId ?>]" 
                                               value="<?= $item['quantity'] ?>" 
                                               min="1" 
                                               max="<?= $item['stock'] ?>" 
                                               onchange="document.getElementById('cart-form').submit()"
                                               class="w-10 text-center text-xs font-semibold outline-none bg-transparent">
                                        <button type="button" 
                                                onclick="updateCartItem(<?= $pId ?>, 1)" 
                                                class="px-2.5 py-1 text-xs text-[#193b37] hover:bg-[#faf9f5]">
                                            +
                                        </button>
                                    </div>
                                </div>

                                <!-- Subtotal -->
                                <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto text-sm font-semibold text-[#193b37]">
                                    <span class="text-xs text-[#6d817a] font-normal sm:hidden">Subtotal:</span>
                                    <span><?= formatRupiah($itemSubtotal) ?></span>
                                </div>

                                <!-- Remove Action -->
                                <div class="text-right sm:text-center w-full sm:w-auto">
                                    <a href="<?= url('cart.php?action=remove&id=' . $pId) ?>" 
                                       onclick="return confirm('Hapus <?= sanitize($item['name']) ?> dari keranjang?')"
                                       class="text-xs text-[#87968f] hover:text-rose-700 transition-colors" 
                                       title="Hapus produk">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>

                </div>

                <!-- Bottom Button Actions -->
                <div class="mt-6 flex items-center justify-between">
                    <a href="<?= url('products.php') ?>" 
                       class="inline-flex items-center gap-2 border-b border-[#193b37] pb-0.5 text-xs font-semibold text-[#193b37] hover:opacity-80">
                        <span>← Lanjut Belanja</span>
                    </a>

                    <div class="flex items-center gap-3">
                        <a href="<?= url('cart.php?action=clear') ?>" 
                           onclick="return confirm('Kosongkan semua isi keranjang?')"
                           class="text-xs text-[#87968f] hover:text-rose-700">
                            Kosongkan Keranjang
                        </a>
                        <button type="submit" 
                                class="hidden sm:inline-block border border-[#193b37]/25 px-4 py-2 text-xs font-semibold text-[#193b37] hover:border-[#193b37]">
                            Perbarui Keranjang
                        </button>
                    </div>
                </div>
            </form>

            <!-- Right: Order Summary Card -->
            <div class="border border-[#193b37]/15 bg-[#f2f1eb]/60 p-6 sm:p-8">
                <h2 class="font-serif text-xl text-[#193b37]">
                    Ringkasan Pesanan
                </h2>

                <div class="mt-6 space-y-3 text-sm border-b border-[#193b37]/10 pb-5">
                    <div class="flex justify-between text-[#61736d]">
                        <span>Total Pakaian</span>
                        <span class="font-medium text-[#193b37]"><?= $totalItems ?> item</span>
                    </div>
                    <div class="flex justify-between text-[#61736d]">
                        <span>Subtotal Produk</span>
                        <span class="font-semibold text-[#193b37]"><?= formatRupiah($subtotal) ?></span>
                    </div>
                    <div class="flex justify-between text-xs text-[#6d817a]">
                        <span>Ongkos Kirim</span>
                        <span class="italic">Dihitung saat konfirmasi</span>
                    </div>
                </div>

                <div class="mt-5 flex justify-between items-baseline text-base font-semibold text-[#193b37]">
                    <span>Perkiraan Total</span>
                    <span class="text-xl font-bold"><?= formatRupiah($subtotal) ?></span>
                </div>

                <p class="mt-3 text-[11px] leading-5 text-[#6d817a]">
                    Pesanan akan diteruskan langsung ke WhatsApp pemilik UMKM Benang Rupa untuk verifikasi alamat dan detail pengiriman.
                </p>

                <a href="<?= url('checkout.php') ?>" 
                   class="group mt-6 block w-full bg-[#193b37] py-3.5 text-center text-sm font-semibold text-white transition hover:bg-[#28554e]">
                    <span>Lanjut ke Pembayaran</span>
                    <span class="inline-block transition-transform group-hover:translate-x-1 ml-1">→</span>
                </a>
            </div>

        </div>

    <?php else: ?>

        <!-- Empty State -->
        <div class="py-24 text-center">
            <div class="mx-auto mb-4 grid h-16 w-16 place-items-center rounded-full bg-[#e1ebe5] text-2xl text-[#193b37]">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <h2 class="font-serif text-2xl text-[#193b37]">Keranjang Anda Kosong</h2>
            <p class="mt-2 text-sm text-[#61736d] max-w-sm mx-auto">
                Anda belum menambahkan koleksi pakaian apapun ke dalam keranjang belanja.
            </p>
            <a href="<?= url('products.php') ?>" 
               class="group mt-6 inline-flex items-center gap-2 bg-[#193b37] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#28554e]">
                <span>Lihat Koleksi Pakaian</span>
                <span class="inline-block transition-transform group-hover:translate-x-1">→</span>
            </a>
        </div>

    <?php endif; ?>

</section>

<script>
    function updateCartItem(id, change) {
        const input = document.getElementById('qty-' + id);
        if (!input) return;
        const current = parseInt(input.value) || 1;
        const min = parseInt(input.min) || 1;
        const max = parseInt(input.max) || 99;
        const next = current + change;
        if (next >= min && next <= max) {
            input.value = next;
            document.getElementById('cart-form').submit();
        }
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

