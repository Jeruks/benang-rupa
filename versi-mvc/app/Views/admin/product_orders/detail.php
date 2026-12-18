<?php
/**
 * View: Detail Pesanan Produk & Update Status (Admin)
 */
?>
<div class="mx-auto max-w-[1000px] px-5 py-8 sm:px-8">

    <div class="border-b border-[#193b37]/10 pb-6 flex items-center justify-between">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#6d817a]">Pesanan Produk</span>
            <h1 class="font-serif text-3xl text-[#193b37] mt-1"><?= sanitize($order['order_number']) ?></h1>
            <p class="mt-1 text-xs text-[#61736d]">Masuk pada <?= date('d M Y, H:i', strtotime($order['created_at'])) ?> WIB</p>
        </div>
        <a href="<?= url('admin/product-orders') ?>" class="text-xs text-[#6d817a] hover:text-[#193b37]">
            ← Kembali ke Daftar
        </a>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-[1.2fr_.8fr]">

        <div class="space-y-6">

            <div class="border border-[#193b37]/15 bg-white p-6">
                <h2 class="font-serif text-lg text-[#193b37] mb-4">Pakaian yang Dipesan</h2>
                <div class="divide-y divide-[#193b37]/10 text-xs">
                    <?php foreach ($items as $it): ?>
                        <div class="py-3 flex justify-between items-center">
                            <div>
                                <strong class="block text-sm text-[#193b37]"><?= sanitize($it['product_name']) ?></strong>
                                <span class="text-[#6d817a]"><?= $it['quantity'] ?> item × <?= formatRupiah($it['unit_price']) ?></span>
                            </div>
                            <span class="font-bold text-sm text-[#193b37]"><?= formatRupiah($it['subtotal']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-4 border-t border-[#193b37]/10 pt-4 flex justify-between text-sm font-semibold text-[#193b37]">
                    <span>Total Pembayaran</span>
                    <span class="text-lg font-bold"><?= formatRupiah($order['total_amount']) ?></span>
                </div>
            </div>

            <div class="border border-[#193b37]/15 bg-white p-6 text-xs">
                <h2 class="font-serif text-lg text-[#193b37] mb-3">Informasi Pelanggan</h2>
                <div class="space-y-2 text-[#61736d]">
                    <p><strong>Nama:</strong> <?= sanitize($order['customer_name']) ?></p>
                    <p>
                        <strong>WhatsApp:</strong>
                        <a href="https://wa.me/<?= normalizePhoneNumber($order['customer_phone']) ?>" target="_blank" rel="noopener" class="text-emerald-700 font-semibold hover:underline">
                            <?= sanitize($order['customer_phone']) ?> <i class="fa-brands fa-whatsapp ml-1"></i>
                        </a>
                    </p>
                    <p><strong>Alamat Pengiriman:</strong><br><?= nl2br(sanitize($order['customer_address'])) ?></p>
                    <?php if (!empty($order['notes'])): ?>
                        <p class="pt-2 border-t border-[#193b37]/10"><strong>Catatan Pelanggan:</strong><br><?= nl2br(sanitize($order['notes'])) ?></p>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <div class="border border-[#193b37]/15 bg-white p-6 sm:p-7 space-y-6">
            <h2 class="font-serif text-lg text-[#193b37]">Kelola Status Pesanan</h2>

            <form method="POST" action="<?= url('admin/product-orders/' . $order['id']) ?>" class="space-y-4">
                <?= csrfField() ?>

                <div>
                    <label class="block text-xs font-semibold text-[#193b37] mb-1">Status Progres</label>
                    <select name="status" class="w-full border border-[#193b37]/20 bg-white p-2.5 text-xs outline-none focus:border-[#193b37]">
                        <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Menunggu Konfirmasi (Pending)</option>
                        <option value="confirmed" <?= $order['status'] === 'confirmed' ? 'selected' : '' ?>>Dikonfirmasi (Confirmed)</option>
                        <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Sedang Dikemas / Siap Kirim</option>
                        <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Selesai / Terkirim</option>
                        <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#193b37] mb-1">Status Pembayaran</label>
                    <select name="payment_status" class="w-full border border-[#193b37]/20 bg-white p-2.5 text-xs outline-none focus:border-[#193b37]">
                        <option value="unpaid" <?= $order['payment_status'] === 'unpaid' ? 'selected' : '' ?>>Belum Dibayar (Unpaid)</option>
                        <option value="pending_verification" <?= $order['payment_status'] === 'pending_verification' ? 'selected' : '' ?>>Menunggu Verifikasi Bukti Transfer</option>
                        <option value="partially_paid" <?= $order['payment_status'] === 'partially_paid' ? 'selected' : '' ?>>DP Terbayar (Partially Paid)</option>
                        <option value="paid" <?= $order['payment_status'] === 'paid' ? 'selected' : '' ?>>Lunas (Paid)</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-[#193b37] py-2.5 text-center text-xs font-semibold text-white transition hover:bg-[#28554e]">
                    Perbarui Status Pesanan
                </button>
            </form>

            <div class="border-t border-[#193b37]/10 pt-4">
                <?php
                $waCustomerMsg = "Halo kak {$order['customer_name']}, terima kasih telah memesan di " . APP_NAME . ". Pesanan Anda ({$order['order_number']}) saat ini statusnya: " . ucfirst($order['status']) . ".";
                $waCustomerUrl = generateWhatsAppUrl($waCustomerMsg, $order['customer_phone']);
                ?>
                <a href="<?= $waCustomerUrl ?>" target="_blank" rel="noopener" class="block w-full border border-emerald-700/40 text-emerald-800 text-center py-2.5 text-xs font-semibold hover:bg-emerald-50 transition-colors">
                    <i class="fa-brands fa-whatsapp mr-1 text-sm"></i> Chat Pelanggan via WA
                </a>
            </div>

        </div>

    </div>

</div>
