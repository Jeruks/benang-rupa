<?php
/**
 * Halaman Konfirmasi Pesanan Berhasil (Order Success & WhatsApp Link)
 * Benang Rupa - Pakaian & Jahit (Figma Clean Minimalism)
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = getDbConnection();

$orderNumber = trim($_GET['order'] ?? '');
if (empty($orderNumber)) {
    redirect('products.php');
}

// Ambil data order
$stmt = $pdo->prepare("SELECT * FROM product_orders WHERE order_number = :num LIMIT 1");
$stmt->execute([':num' => $orderNumber]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('error', 'Pesanan tidak ditemukan.');
    redirect('products.php');
}

// Ambil item order
$itemStmt = $pdo->prepare("SELECT * FROM product_order_items WHERE product_order_id = :oid");
$itemStmt->execute([':oid' => $order['id']]);
$items = $itemStmt->fetchAll();

// Susun template pesan WhatsApp otomatis
$waText = "Halo Admin " . APP_NAME . ", saya telah membuat pesanan baru:\n\n"
    . "📋 *NO. PESANAN:* {$order['order_number']}\n"
    . "👤 *NAMA:* {$order['customer_name']}\n"
    . "📱 *NO. HP / WA:* {$order['customer_phone']}\n"
    . "📍 *ALAMAT KIRIM:* {$order['customer_address']}\n\n"
    . "📦 *DAFTAR PAKAIAN:*\n";

foreach ($items as $it) {
    $waText .= "• {$it['product_name']} ({$it['quantity']}x) - " . formatRupiah($it['subtotal']) . "\n";
}

$waText .= "\n💰 *TOTAL BELANJA:* " . formatRupiah($order['total_amount']) . "\n";
if (!empty($order['notes'])) {
    $waText .= "📝 *CATATAN:* {$order['notes']}\n";
}
$waText .= "\nMohon konfirmasi ketersediaan dan nomor rekening untuk pembayarannya. Terima kasih!";

$waUrl = generateWhatsAppUrl($waText);

$pageTitle = 'Pesanan Berhasil — ' . $order['order_number'];
require_once __DIR__ . '/includes/header.php';
?>

<!-- ==================== PESANAN BERHASIL ==================== -->
<section class="mx-auto max-w-[800px] px-5 py-12 sm:px-8 sm:py-20 text-center">
    
    <!-- Success Icon & Header -->
    <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-[#e1ebe5] text-2xl text-[#193b37]">
        <i class="fa-solid fa-check"></i>
    </div>

    <p class="mt-6 text-[10px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
        Pesanan Diterima
    </p>

    <h1 class="mt-2 font-serif text-3xl sm:text-4xl text-[#193b37]">
        Terima Kasih, <?= sanitize($order['customer_name']) ?>!
    </h1>

    <p class="mt-3 text-sm leading-6 text-[#61736d] max-w-md mx-auto">
        Pesanan pakaian Anda telah tercatat dengan nomor referensi <strong class="text-[#193b37]"><?= sanitize($order['order_number']) ?></strong>.
    </p>

    <!-- WhatsApp Action Button (Primary CTA) -->
    <div class="mt-8 bg-[#e1ebe5]/60 border border-[#193b37]/15 p-6 sm:p-8 text-left rounded-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-serif text-lg text-[#193b37]">Langkah Terakhir: Konfirmasi via WhatsApp</h2>
                <p class="mt-1 text-xs text-[#61736d]">
                    Klik tombol di samping untuk mengirim rincian pesanan langsung ke WhatsApp pemilik UMKM.
                </p>
            </div>
            <a href="<?= $waUrl ?>" 
               target="_blank" 
               rel="noopener" 
               class="inline-flex items-center justify-center gap-2.5 bg-[#193b37] px-6 py-3.5 text-xs font-semibold text-white transition hover:bg-[#28554e] whitespace-nowrap shadow-xs">
                <i class="fa-brands fa-whatsapp text-base text-emerald-400"></i>
                <span>Kirim ke WhatsApp Admin</span>
            </a>
        </div>
    </div>

    <!-- Order Summary Card -->
    <div class="mt-8 border border-[#193b37]/15 bg-white p-6 sm:p-8 text-left">
        <div class="flex items-center justify-between border-b border-[#193b37]/10 pb-4">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#6d817a]">Nomor Pesanan</span>
                <p class="font-serif text-lg font-bold text-[#193b37]"><?= sanitize($order['order_number']) ?></p>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#6d817a]">Tanggal</span>
                <p class="text-xs text-[#193b37]"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?> WIB</p>
            </div>
        </div>

        <!-- Items Table -->
        <div class="divide-y divide-[#193b37]/10 py-4 text-xs">
            <?php foreach ($items as $it): ?>
                <div class="py-3 flex justify-between items-center">
                    <div>
                        <strong class="text-[#193b37]"><?= sanitize($it['product_name']) ?></strong>
                        <span class="text-[#6d817a] ml-2">× <?= $it['quantity'] ?></span>
                    </div>
                    <span class="font-semibold text-[#193b37]"><?= formatRupiah($it['subtotal']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Total -->
        <div class="border-t border-[#193b37]/10 pt-4 flex justify-between items-baseline text-sm font-semibold text-[#193b37]">
            <span>Total Pembayaran</span>
            <span class="text-xl font-bold"><?= formatRupiah($order['total_amount']) ?></span>
        </div>

        <!-- Shipping Info -->
        <div class="mt-6 border-t border-[#193b37]/10 pt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-[#61736d]">
            <div>
                <strong class="block text-[#193b37] mb-1">Alamat Pengiriman</strong>
                <p><?= nl2br(sanitize($order['customer_address'])) ?></p>
            </div>
            <div>
                <strong class="block text-[#193b37] mb-1">Kontak Pemesan</strong>
                <p>WA: <?= sanitize($order['customer_phone']) ?></p>
                <p class="mt-1">Metode: <?= $order['payment_method'] === 'bank_transfer' ? 'Transfer Bank' : 'Tunai di Studio' ?></p>
            </div>
        </div>
    </div>

    <!-- Navigation Links -->
    <div class="mt-10 flex flex-wrap items-center justify-center gap-6 text-xs font-semibold text-[#193b37]">
        <a href="<?= url('track.php?q=' . urlencode($order['order_number'])) ?>" class="border-b border-[#193b37] pb-0.5 hover:opacity-75">
            Lacak Status Pesanan Ini
        </a>
        <a href="<?= url('products.php') ?>" class="border-b border-[#193b37]/40 pb-0.5 text-[#61736d] hover:text-[#193b37]">
            Kembali ke Koleksi Produk
        </a>
    </div>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

