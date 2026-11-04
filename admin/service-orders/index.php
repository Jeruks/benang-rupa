<?php
/**
 * Kelola Permintaan Jasa Jahit (Admin Service Orders)
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';

requireAdminAuth();

$pdo = getDbConnection();

$statusFilter = trim($_GET['status'] ?? 'all');
$sql = "
    SELECT so.*, s.name AS service_name 
    FROM service_orders so
    LEFT JOIN services s ON so.service_id = s.id
";
$params = [];

if ($statusFilter !== 'all' && !empty($statusFilter)) {
    $sql .= " WHERE so.status = :status";
    $params[':status'] = $statusFilter;
}

$sql .= " ORDER BY so.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$pageTitle = 'Permintaan Jasa Jahit Masuk';
$activeAdminNav = 'service-orders';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mx-auto max-w-[1280px] px-5 py-8 sm:px-8">
    
    <div class="border-b border-[#193b37]/10 pb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl text-[#193b37]">Permintaan Jasa Jahit</h1>
            <p class="mt-1 text-xs text-[#61736d]">Daftar permintaan potong pakaian, perbaikan, dan jahit custom dari pelanggan.</p>
        </div>

        <!-- Filter Status Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto text-xs">
            <?php 
            $tabs = [
                'all'        => 'Semua',
                'pending'    => 'Menunggu',
                'quoted'     => 'Dikutip',
                'approved'   => 'Disetujui',
                'processing' => 'Dijahit',
                'completed'  => 'Selesai',
                'cancelled'  => 'Batal',
            ];
            foreach ($tabs as $k => $label): 
                $isActive = ($statusFilter === $k);
            ?>
                <a href="<?= url('admin/service-orders/index.php?status=' . $k) ?>" 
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
                    <th class="p-4">No. Permintaan</th>
                    <th class="p-4">Layanan</th>
                    <th class="p-4">Nama Pelanggan</th>
                    <th class="p-4">WhatsApp</th>
                    <th class="p-4 text-right">Biaya Dikutip</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#193b37]/10">
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $so): ?>
                        <tr class="hover:bg-stone-50 transition-colors">
                            <td class="p-4 font-bold text-[#193b37]">
                                <a href="<?= url('admin/service-orders/detail.php?id=' . $so['id']) ?>" class="hover:underline">
                                    <?= sanitize($so['order_number']) ?>
                                </a>
                            </td>
                            <td class="p-4">
                                <span class="font-semibold text-[#193b37]"><?= sanitize($so['service_name'] ?? 'Jasa Jahit') ?></span>
                                <span class="block text-[11px] text-[#87968f]"><?= date('d/m/Y H:i', strtotime($so['created_at'])) ?></span>
                            </td>
                            <td class="p-4 font-medium text-[#193b37]">
                                <?= sanitize($so['customer_name']) ?>
                            </td>
                            <td class="p-4 text-[#61736d]">
                                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $so['customer_phone']) ?>" target="_blank" class="text-emerald-700 hover:underline">
                                    <?= sanitize($so['customer_phone']) ?>
                                </a>
                            </td>
                            <td class="p-4 text-right font-semibold">
                                <?php if ($so['quoted_price'] !== null): ?>
                                    <span class="text-[#193b37]"><?= formatRupiah($so['quoted_price']) ?></span>
                                <?php else: ?>
                                    <span class="italic text-amber-700 text-[11px]">Belum dikutip</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-center">
                                <span class="inline-block px-2 py-0.5 text-[10px] font-semibold border rounded-xs <?= $so['status'] === 'pending' ? 'bg-amber-50 text-amber-800 border-amber-300' : ($so['status'] === 'completed' ? 'bg-[#e1ebe5] text-[#193b37] border-[#193b37]/30' : 'bg-indigo-50 text-indigo-800 border-indigo-300') ?>">
                                    <?= ucfirst($so['status']) ?>
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <a href="<?= url('admin/service-orders/detail.php?id=' . $so['id']) ?>" class="border border-[#193b37]/20 px-3 py-1 font-semibold text-[#193b37] hover:border-[#193b37]">
                                    Review →
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="p-8 text-center text-xs text-[#87968f]">
                            Tidak ada permintaan jasa jahit dengan status ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

