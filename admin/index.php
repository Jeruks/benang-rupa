<?php
/**
 * Dashboard Pengelola
 * Benang Rupa - Pakaian & Jahit (Figma Clean Minimalism)
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdminAuth();

$pdo = getDbConnection();

// 1. Hitung Statistik Ringkasan
$totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();
$pendingProductOrders = (int)$pdo->query("SELECT COUNT(*) FROM product_orders WHERE status = 'pending'")->fetchColumn();
$pendingServiceOrders = (int)$pdo->query("SELECT COUNT(*) FROM service_orders WHERE status = 'pending'")->fetchColumn();

$revenueStmt = $pdo->query("SELECT SUM(total_amount) FROM product_orders WHERE payment_status = 'paid'");
$totalRevenue = (float)$revenueStmt->fetchColumn();

// 2. Ambil 5 Pesanan Produk Terbaru
$recentProdOrders = $pdo->query("
    SELECT * FROM product_orders 
    ORDER BY id DESC 
    LIMIT 5
")->fetchAll();

// 3. Ambil 5 Permintaan Jasa Jahit Terbaru
$recentSrvOrders = $pdo->query("
    SELECT so.*, s.name AS service_name 
    FROM service_orders so
    LEFT JOIN services s ON so.service_id = s.id
    ORDER BY so.id DESC 
    LIMIT 5
")->fetchAll();

$pageTitle = 'Dashboard Pengelola';
$activeAdminNav = 'dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="mx-auto max-w-[1280px] px-5 py-8 sm:px-8">

    <!-- Top Bar Title -->
    <div class="border-b border-[#193b37]/10 pb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl text-[#193b37]">Ringkasan Studio</h1>
            <p class="mt-1 text-xs text-[#61736d]">Ikhtisar pesanan pakaian siap pakai dan permintaan jasa jahit harian Anda.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= url('admin/products/create.php') ?>" 
               class="bg-[#193b37] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#28554e] inline-flex items-center gap-2">
                <span>+ Tambah Pakaian Baru</span>
            </a>
        </div>
    </div>

    <!-- Summary Metrics Cards -->
    <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
        
        <!-- Active Products -->
        <div class="border border-[#193b37]/15 bg-white p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#6d817a]">Koleksi Pakaian</span>
            <p class="mt-2 font-serif text-3xl font-bold text-[#193b37]"><?= $totalProducts ?></p>
            <a href="<?= url('admin/products/index.php') ?>" class="mt-2 inline-block text-[11px] text-[#193b37] hover:underline">
                Kelola katalog →
            </a>
        </div>

        <!-- Pending Product Orders -->
        <div class="border border-[#193b37]/15 bg-white p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800">Pesanan Baru (Produk)</span>
            <p class="mt-2 font-serif text-3xl font-bold text-amber-700"><?= $pendingProductOrders ?></p>
            <a href="<?= url('admin/product-orders/index.php') ?>" class="mt-2 inline-block text-[11px] text-amber-800 hover:underline">
                Periksa pesanan →
            </a>
        </div>

        <!-- Pending Service Orders -->
        <div class="border border-[#193b37]/15 bg-white p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#193b37]">Permintaan Jahit Baru</span>
            <p class="mt-2 font-serif text-3xl font-bold text-[#193b37]"><?= $pendingServiceOrders ?></p>
            <a href="<?= url('admin/service-orders/index.php') ?>" class="mt-2 inline-block text-[11px] text-[#193b37] hover:underline">
                Beri estimasi biaya →
            </a>
        </div>

        <!-- Total Revenue -->
        <div class="border border-[#193b37]/15 bg-white p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800">Total Penjualan Lunas</span>
            <p class="mt-2 font-serif text-2xl font-bold text-emerald-700"><?= formatRupiah($totalRevenue) ?></p>
            <span class="mt-2 block text-[11px] text-[#6d817a]">Dari pesanan lunas</span>
        </div>

    </div>

    <!-- Recent Tables Grid -->
    <div class="mt-10 grid gap-8 lg:grid-cols-2">
        
        <!-- Recent Product Orders -->
        <div class="border border-[#193b37]/15 bg-white p-6">
            <div class="flex items-center justify-between border-b border-[#193b37]/10 pb-4">
                <h2 class="font-serif text-lg text-[#193b37]">Pesanan Pakaian Terbaru</h2>
                <a href="<?= url('admin/product-orders/index.php') ?>" class="text-xs font-semibold text-[#193b37] hover:underline">
                    Semua (<?= count($recentProdOrders) ?>) →
                </a>
            </div>

            <?php if (!empty($recentProdOrders)): ?>
                <div class="divide-y divide-[#193b37]/10 text-xs">
                    <?php foreach ($recentProdOrders as $po): ?>
                        <div class="py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <a href="<?= url('admin/product-orders/detail.php?id=' . $po['id']) ?>" class="font-bold text-[#193b37] hover:underline">
                                    <?= sanitize($po['order_number']) ?>
                                </a>
                                <p class="text-[#6d817a] mt-0.5"><?= sanitize($po['customer_name']) ?> &bull; <?= formatRupiah($po['total_amount']) ?></p>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-2 py-0.5 text-[10px] font-semibold border rounded-xs <?= $po['status'] === 'pending' ? 'bg-amber-50 text-amber-800 border-amber-300' : 'bg-emerald-50 text-emerald-800 border-emerald-300' ?>">
                                    <?= ucfirst($po['status']) ?>
                                </span>
                                <span class="block text-[10px] text-[#87968f] mt-1"><?= date('d/m H:i', strtotime($po['created_at'])) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="py-8 text-center text-xs text-[#87968f]">Belum ada pesanan pakaian masuk.</p>
            <?php endif; ?>
        </div>

        <!-- Recent Tailoring Requests -->
        <div class="border border-[#193b37]/15 bg-white p-6">
            <div class="flex items-center justify-between border-b border-[#193b37]/10 pb-4">
                <h2 class="font-serif text-lg text-[#193b37]">Permintaan Jasa Jahit Terbaru</h2>
                <a href="<?= url('admin/service-orders/index.php') ?>" class="text-xs font-semibold text-[#193b37] hover:underline">
                    Semua (<?= count($recentSrvOrders) ?>) →
                </a>
            </div>

            <?php if (!empty($recentSrvOrders)): ?>
                <div class="divide-y divide-[#193b37]/10 text-xs">
                    <?php foreach ($recentSrvOrders as $so): ?>
                        <div class="py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <a href="<?= url('admin/service-orders/detail.php?id=' . $so['id']) ?>" class="font-bold text-[#193b37] hover:underline">
                                    <?= sanitize($so['order_number']) ?>
                                </a>
                                <p class="text-[#6d817a] mt-0.5"><?= sanitize($so['customer_name']) ?> &bull; <?= sanitize($so['service_name'] ?? 'Jasa Jahit') ?></p>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-2 py-0.5 text-[10px] font-semibold border rounded-xs <?= $so['status'] === 'pending' ? 'bg-amber-50 text-amber-800 border-amber-300' : 'bg-indigo-50 text-indigo-800 border-indigo-300' ?>">
                                    <?= ucfirst($so['status']) ?>
                                </span>
                                <span class="block text-[10px] text-[#87968f] mt-1"><?= date('d/m H:i', strtotime($so['created_at'])) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="py-8 text-center text-xs text-[#87968f]">Belum ada permintaan jasa jahit masuk.</p>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

