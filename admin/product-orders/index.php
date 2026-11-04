<?php
/**
 * Kelola Pesanan Pakaian (Admin Product Orders)
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireAdminAuth();

$pdo = getDbConnection();

$statusFilter = trim($_GET['status'] ?? 'all');
$sql = "SELECT * FROM product_orders";
$params = [];

if ($statusFilter !== 'all' && !empty($statusFilter)) {
    $sql .= " WHERE status = :status";
    $params[':status'] = $statusFilter;
}

$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$pageTitle = 'Pesanan Pakaian Masuk';
$activeAdminNav = 'product-orders';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mx-auto max-w-[1280px] px-5 py-8 sm:px-8">
    
    <div class="border-b border-[#193b37]/10 pb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl text-[#193b37]">Pesanan Pakaian</h1>
            <p class="mt-1 text-xs text-[#61736d]">Daftar transaksi pembelian pakaian jadi dari pelanggan.</p>
        </div>

        <!-- Filter Status Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto text-xs">
            <?php 
            $tabs = [
                'all'        => 'Semua',
                'pending'    => 'Menunggu',
                'confirmed'  => 'Dikonfirmasi',
                'processing' => 'Diproses',
                'completed'  => 'Selesai',
                'cancelled'  => 'Batal',
            ];
            foreach ($tabs as $k => $label): 
                $isActive = ($statusFilter === $k);
            ?>
                <a href="<?= url('admin/product-orders/index.php?status=' . $k) ?>" 
                   class="px-3 py-1.5 border <?= $isActive ? 'border-[#193b37] bg-[#193b37] text-white font-semibold' : 'border-[#193b37]/20 text-[#61736d] hover:border-[#193b37]' ?> whitespace-nowrap">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="mt-8 overflow-x-auto border border-[#193b37]/15 bg-white">
        <table class="w-full text-left text-xs">
            <thead class="border-b border-[#193b37]/10 bg-[#faf9f5] text-[10px] font-bold uppercase tracking-wider text-[#6d817a]">
                <tr>
                    <th class="p-4">No. Pesanan</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Nama Pelanggan</th>
                    <th class="p-4">WhatsApp</th>
                    <th class="p-4 text-right">Total Belanja</th>
                    <th class="p-4 text-center">Status Pembayaran</th>
                    <th class="p-4 text-center">Status Pesanan</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#193b37]/10">
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $o): ?>
                        <tr class="hover:bg-stone-50 transition-colors">
                            <td class="p-4 font-bold text-[#193b37]">
                                <a href="<?= url('admin/product-orders/detail.php?id=' . $o['id']) ?>" class="hover:underline">
                                    <?= sanitize($o['order_number']) ?>
                                </a>
                            </td>
                            <td class="p-4 text-[#61736d]">
                                <?= date('d M Y, H:i', strtotime($o['created_at'])) ?>
                            </td>
                            <td class="p-4 font-semibold text-[#193b37]">
                                <?= sanitize($o['customer_name']) ?>
                            </td>
                            <td class="p-4 text-[#61736d]">
                                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $o['customer_phone']) ?>" target="_blank" class="text-emerald-700 hover:underline">
                                    <?= sanitize($o['customer_phone']) ?>
                                </a>
                            </td>
                            <td class="p-4 text-right font-bold text-[#193b37]">
                                <?= formatRupiah($o['total_amount']) ?>
                            </td>
                            <td class="p-4 text-center">
                                <span class="inline-block px-2 py-0.5 text-[10px] font-semibold border rounded-xs <?= $o['payment_status'] === 'paid' ? 'bg-emerald-50 text-emerald-800 border-emerald-300' : 'bg-stone-100 text-stone-600 border-stone-200' ?>">
                                    <?= ucfirst($o['payment_status']) ?>
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <span class="inline-block px-2 py-0.5 text-[10px] font-semibold border rounded-xs <?= $o['status'] === 'pending' ? 'bg-amber-50 text-amber-800 border-amber-300' : ($o['status'] === 'completed' ? 'bg-[#e1ebe5] text-[#193b37] border-[#193b37]/30' : 'bg-sky-50 text-sky-800 border-sky-300') ?>">
                                    <?= ucfirst($o['status']) ?>
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <a href="<?= url('admin/product-orders/detail.php?id=' . $o['id']) ?>" class="border border-[#193b37]/20 px-3 py-1 font-semibold text-[#193b37] hover:border-[#193b37]">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="p-8 text-center text-xs text-[#87968f]">
                            Tidak ada pesanan produk dengan kriteria ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

