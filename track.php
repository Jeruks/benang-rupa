<?php
/**
 * Halaman Lacak Status Pesanan (Order Tracking)
 * Benang Rupa - Pakaian & Jahit (Figma Clean Minimalism)
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = getDbConnection();

$searchQuery = trim($_GET['q'] ?? '');
$orderData = null;
$orderType = null; // 'product' atau 'service'
$orderDetails = [];

if (!empty($searchQuery)) {
    // 1. Cari di Pesanan Produk (product_orders)
    $stmt1 = $pdo->prepare("SELECT * FROM product_orders WHERE order_number = :num LIMIT 1");
    $stmt1->execute([':num' => $searchQuery]);
    $prodOrder = $stmt1->fetch();

    if ($prodOrder) {
        $orderData = $prodOrder;
        $orderType = 'product';

        // Ambil item produk
        $itemStmt = $pdo->prepare("SELECT * FROM product_order_items WHERE product_order_id = :oid");
        $itemStmt->execute([':oid' => $prodOrder['id']]);
        $orderDetails = $itemStmt->fetchAll();
    } else {
        // 2. Cari di Permintaan Jasa Jahit (service_orders)
        $stmt2 = $pdo->prepare("
            SELECT so.*, s.name AS service_name, s.slug AS service_slug 
            FROM service_orders so
            LEFT JOIN services s ON so.service_id = s.id
            WHERE so.order_number = :num 
            LIMIT 1
        ");
        $stmt2->execute([':num' => $searchQuery]);
        $srvOrder = $stmt2->fetch();

        if ($srvOrder) {
            $orderData = $srvOrder;
            $orderType = 'service';

            // Ambil detail dinamis
            $detailStmt = $pdo->prepare("SELECT * FROM service_order_details WHERE service_order_id = :oid");
            $detailStmt->execute([':oid' => $srvOrder['id']]);
            $orderDetails = $detailStmt->fetchAll();
        }
    }
}

$pageTitle = 'Lacak Status Pesanan';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ==================== HALAMAN LACAK PESANAN ==================== -->
<section class="mx-auto max-w-[900px] px-5 py-12 sm:px-8 sm:py-16">

    <!-- Header Section -->
    <div class="border-b border-[#193b37]/10 pb-8 text-center sm:text-left">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
            Pelacakan Status
        </p>
        <h1 class="mt-2 font-serif text-4xl sm:text-5xl tracking-[-.05em] text-[#193b37]">
            Lacak Pesanan
        </h1>
        <p class="mt-3 max-w-lg text-sm leading-6 text-[#61736d]">
            Pantau progres jahit dan status pengiriman pakaian Anda secara real-time.
        </p>
    </div>

    <!-- Search Box Form -->
    <form method="GET" action="<?= url('track.php') ?>" class="mt-8 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#87968f]">⌕</span>
            <input type="text" 
                   name="q" 
                   value="<?= htmlspecialchars($searchQuery) ?>" 
                   placeholder="Masukkan No. Pesanan (Contoh: ORD-... atau SRV-...)" 
                   required 
                   class="w-full border border-[#193b37]/20 bg-white py-3.5 pl-10 pr-4 text-sm outline-none transition focus:border-[#193b37] placeholder:text-[#87968f]">
        </div>
        <button type="submit" 
                class="bg-[#193b37] px-6 py-3.5 text-xs font-semibold text-white transition hover:bg-[#28554e] whitespace-nowrap">
            Cari Pesanan
        </button>
    </form>

    <!-- HASIL PENCARIAN -->
    <?php if (!empty($searchQuery)): ?>
        <?php if ($orderData): ?>
            
            <div class="mt-12 border border-[#193b37]/15 bg-white p-6 sm:p-8">
                
                <!-- Order Header & Badges -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#193b37]/10 pb-6">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#6d817a]">
                            <?= $orderType === 'product' ? 'Pesanan Produk Pakaian' : 'Permintaan Jasa Jahit' ?>
                        </span>
                        <h2 class="font-serif text-2xl font-bold text-[#193b37] mt-1">
                            <?= sanitize($orderData['order_number']) ?>
                        </h2>
                        <p class="text-xs text-[#61736d] mt-1">
                            Dibuat pada <?= date('d M Y, H:i', strtotime($orderData['created_at'])) ?> WIB
                        </p>
                    </div>

                    <!-- Status Badges -->
                    <div class="flex flex-wrap gap-2">
                        <?php
                        $statusClass = match ($orderData['status']) {
                            'pending'    => 'bg-amber-50 text-amber-800 border-amber-300',
                            'confirmed', 'quoted' => 'bg-sky-50 text-sky-800 border-sky-300',
                            'approved'   => 'bg-indigo-50 text-indigo-800 border-indigo-300',
                            'processing' => 'bg-emerald-50 text-emerald-800 border-emerald-300',
                            'completed'  => 'bg-[#e1ebe5] text-[#193b37] border-[#193b37]/30 font-bold',
                            'cancelled'  => 'bg-rose-50 text-rose-800 border-rose-300',
                            default      => 'bg-stone-50 text-stone-800 border-stone-300',
                        };

                        $statusLabel = match ($orderData['status']) {
                            'pending'    => 'Menunggu Konfirmasi',
                            'confirmed'  => 'Pesanan Dikonfirmasi',
                            'quoted'     => 'Biaya Sudah Dikutip',
                            'approved'   => 'Disetujui Pelanggan',
                            'processing' => ($orderType === 'service' ? 'Sedang Dijahit' : 'Sedang Dikemas'),
                            'completed'  => 'Selesai / Terkirim',
                            'cancelled'  => 'Dibatalkan',
                            default      => ucfirst($orderData['status']),
                        };
                        ?>
                        <span class="inline-block border px-3 py-1.5 text-xs font-semibold rounded-xs <?= $statusClass ?>">
                            <?= $statusLabel ?>
                        </span>
                    </div>
                </div>

                <!-- Visual Stepper Progress -->
                <?php if ($orderData['status'] !== 'cancelled'): ?>
                    <?php
                    $stepIndex = match ($orderData['status']) {
                        'pending'               => 1,
                        'confirmed', 'quoted', 'approved' => 2,
                        'processing'            => 3,
                        'completed'             => 4,
                        default                 => 1,
                    };
                    $steps = [
                        1 => 'Permintaan Masuk',
                        2 => 'Dikonfirmasi',
                        3 => ($orderType === 'service' ? 'Proses Jahit' : 'Pengemasan'),
                        4 => 'Selesai / Terkirim',
                    ];
                    ?>
                    <div class="py-8 border-b border-[#193b37]/10">
                        <div class="grid grid-cols-4 gap-2 text-center">
                            <?php foreach ($steps as $idx => $label): 
                                $isCompleted = ($stepIndex >= $idx);
                                $isCurrent = ($stepIndex === $idx);
                            ?>
                                <div class="flex flex-col items-center">
                                    <div class="h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors <?= $isCompleted ? 'bg-[#193b37] text-white' : 'bg-stone-200 text-stone-500' ?>">
                                        <?= $isCompleted ? '✓' : $idx ?>
                                    </div>
                                    <span class="mt-2 text-[11px] <?= $isCurrent ? 'font-bold text-[#193b37]' : ($isCompleted ? 'font-medium text-[#193b37]' : 'text-stone-400') ?>">
                                        <?= $label ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Detail Content -->
                <div class="mt-6 grid gap-6 sm:grid-cols-2 text-xs">
                    <div>
                        <strong class="block text-sm text-[#193b37] font-semibold mb-2">Informasi Pemesan</strong>
                        <p class="text-[#61736d]"><strong>Nama:</strong> <?= sanitize($orderData['customer_name']) ?></p>
                        <p class="text-[#61736d] mt-1"><strong>WhatsApp:</strong> <?= sanitize($orderData['customer_phone']) ?></p>
                        <?php if (!empty($orderData['customer_address'])): ?>
                            <p class="text-[#61736d] mt-1"><strong>Alamat:</strong> <?= sanitize($orderData['customer_address']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <strong class="block text-sm text-[#193b37] font-semibold mb-2">Rincian Biaya &amp; Pembayaran</strong>
                        <?php if ($orderType === 'product'): ?>
                            <p class="text-[#61736d]"><strong>Total Belanja:</strong> <span class="font-bold text-[#193b37]"><?= formatRupiah($orderData['total_amount']) ?></span></p>
                        <?php else: ?>
                            <p class="text-[#61736d]">
                                <strong>Estimasi Biaya:</strong> 
                                <?php if ($orderData['quoted_price'] !== null): ?>
                                    <span class="font-bold text-[#193b37]"><?= formatRupiah($orderData['quoted_price']) ?></span>
                                <?php else: ?>
                                    <span class="italic text-amber-700">Sedang dihitung oleh penjahit</span>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                        <p class="text-[#61736d] mt-1"><strong>Status Bayar:</strong> <?= ucfirst($orderData['payment_status']) ?></p>
                    </div>
                </div>

                <!-- Items / Detail List -->
                <div class="mt-6 border-t border-[#193b37]/10 pt-6">
                    <strong class="block text-sm text-[#193b37] font-semibold mb-3">
                        <?= $orderType === 'product' ? 'Daftar Pakaian yang Dipesan' : 'Detail Permintaan Jahit' ?>
                    </strong>

                    <?php if ($orderType === 'product'): ?>
                        <div class="divide-y divide-[#193b37]/10 text-xs">
                            <?php foreach ($orderDetails as $it): ?>
                                <div class="py-2.5 flex justify-between">
                                    <span><?= sanitize($it['product_name']) ?> <span class="text-[#6d817a] ml-1">× <?= $it['quantity'] ?></span></span>
                                    <span class="font-semibold text-[#193b37]"><?= formatRupiah($it['subtotal']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs bg-[#faf9f5] p-4 border border-[#193b37]/10">
                            <div>
                                <span class="text-[#6d817a]">Layanan:</span>
                                <strong class="block text-[#193b37]"><?= sanitize($orderData['service_name'] ?? 'Jasa Jahit') ?></strong>
                            </div>
                            <?php foreach ($orderDetails as $dt): ?>
                                <div>
                                    <span class="text-[#6d817a]"><?= sanitize($dt['detail_name']) ?>:</span>
                                    <strong class="block text-[#193b37]"><?= sanitize($dt['detail_value']) ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!empty($orderData['reference_image'])): ?>
                            <div class="mt-4">
                                <span class="text-xs text-[#6d817a] block mb-1">Foto Referensi Model:</span>
                                <img src="<?= htmlspecialchars(getImageUrl($orderData['reference_image'], 'services')) ?>" 
                                     alt="Foto Referensi" 
                                     class="h-32 object-cover border border-[#193b37]/20">
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- Contact Tailor WhatsApp Button -->
                <div class="mt-8 border-t border-[#193b37]/10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-xs text-[#61736d]">
                        Ada pertanyaan atau perubahan terkait pesanan ini?
                    </p>
                    <?php
                    $waFollowUp = "Halo Admin " . APP_NAME . ", saya ingin menanyakan progres pesanan dengan nomor: {$orderData['order_number']}. Terima kasih!";
                    ?>
                    <a href="<?= generateWhatsAppUrl($waFollowUp) ?>" 
                       target="_blank" 
                       rel="noopener" 
                       class="inline-flex items-center gap-2 text-xs font-semibold text-[#193b37] border-b border-[#193b37] pb-0.5 hover:opacity-75">
                        <i class="fa-brands fa-whatsapp text-sm text-emerald-700"></i>
                        <span>Tanyakan ke Penjahit via WhatsApp →</span>
                    </a>
                </div>

            </div>

        <?php else: ?>
            
            <div class="mt-12 py-16 text-center border border-[#193b37]/15 bg-white p-6">
                <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-full bg-stone-100 text-stone-500">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h2 class="font-serif text-lg text-[#193b37]">Pesanan Tidak Ditemukan</h2>
                <p class="mt-1 text-xs text-[#61736d] max-w-sm mx-auto">
                    Nomor pesanan "<?= htmlspecialchars($searchQuery) ?>" tidak terdaftar di sistem kami. Pastikan nomor diawali dengan ORD- atau SRV-.
                </p>
            </div>

        <?php endif; ?>
    <?php endif; ?>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

