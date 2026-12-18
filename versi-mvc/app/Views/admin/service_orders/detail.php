<?php
/**
 * View: Review Permintaan Jasa Jahit & Input Estimasi Biaya (Admin)
 */
?>
<div class="mx-auto max-w-[1000px] px-5 py-8 sm:px-8">

    <div class="border-b border-[#193b37]/10 pb-6 flex items-center justify-between">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#6d817a]">Permintaan Jahit &bull; <?= sanitize($order['service_name'] ?? 'Layanan') ?></span>
            <h1 class="font-serif text-3xl text-[#193b37] mt-1"><?= sanitize($order['order_number']) ?></h1>
            <p class="mt-1 text-xs text-[#61736d]">Masuk pada <?= date('d M Y, H:i', strtotime($order['created_at'])) ?> WIB</p>
        </div>
        <a href="<?= url('admin/service-orders') ?>" class="text-xs text-[#6d817a] hover:text-[#193b37]">
            ← Kembali ke Daftar
        </a>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-[1.2fr_.8fr]">

        <div class="space-y-6">

            <div class="border border-[#193b37]/15 bg-white p-6">
                <h2 class="font-serif text-lg text-[#193b37] mb-4">Rincian Spesifikasi Jahit</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-[#faf9f5] p-4 border border-[#193b37]/10">
                    <div>
                        <span class="text-[#6d817a] block">Jenis Layanan:</span>
                        <strong class="text-sm text-[#193b37]"><?= sanitize($order['service_name'] ?? 'Jasa Jahit') ?></strong>
                    </div>

                    <?php foreach ($details as $d): ?>
                        <div>
                            <span class="text-[#6d817a] block"><?= sanitize($d['detail_name']) ?>:</span>
                            <strong class="text-sm text-[#193b37]"><?= sanitize($d['detail_value']) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (!empty($order['notes'])): ?>
                    <div class="mt-4 pt-4 border-t border-[#193b37]/10 text-xs">
                        <strong class="text-[#193b37] block mb-1">Catatan Tambahan Pelanggan:</strong>
                        <p class="text-[#61736d] bg-white p-3 border border-stone-200"><?= nl2br(sanitize($order['notes'])) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($order['reference_image'])): ?>
                    <div class="mt-5 pt-4 border-t border-[#193b37]/10">
                        <strong class="text-[#193b37] text-xs block mb-2">Foto Referensi Model yang Diunggah Pelanggan:</strong>
                        <a href="<?= htmlspecialchars(getImageUrl($order['reference_image'], 'services')) ?>" target="_blank" rel="noopener" class="inline-block">
                            <img src="<?= htmlspecialchars(getImageUrl($order['reference_image'], 'services')) ?>"
                                 alt="Referensi Model"
                                 class="max-h-64 object-contain border border-[#193b37]/20 bg-[#faf9f5]">
                        </a>
                    </div>
                <?php endif; ?>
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
                </div>
            </div>

        </div>

        <div class="border border-[#193b37]/15 bg-white p-6 sm:p-7 space-y-6">
            <h2 class="font-serif text-lg text-[#193b37]">Estimasi Biaya &amp; Progres</h2>

            <form method="POST" action="<?= url('admin/service-orders/' . $order['id']) ?>" class="space-y-4">
                <?= csrfField() ?>

                <div>
                    <label class="block text-xs font-semibold text-[#193b37] mb-1">
                        Estimasi Biaya Jahit (Rupiah)
                    </label>
                    <input type="number"
                           name="quoted_price"
                           min="0"
                           value="<?= htmlspecialchars((string)($order['quoted_price'] ?? '')) ?>"
                           placeholder="Contoh: 75000"
                           class="w-full border border-[#193b37]/20 bg-white p-2.5 text-xs outline-none focus:border-[#193b37]">
                    <span class="text-[10px] text-[#6d817a] mt-1 block">Biaya akan terlihat oleh pelanggan saat melacak nomor pesanan.</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#193b37] mb-1">Status Progres</label>
                    <select name="status" class="w-full border border-[#193b37]/20 bg-white p-2.5 text-xs outline-none focus:border-[#193b37]">
                        <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Menunggu Review (Pending)</option>
                        <option value="quoted" <?= $order['status'] === 'quoted' ? 'selected' : '' ?>>Biaya Sudah Dikutip (Quoted)</option>
                        <option value="approved" <?= $order['status'] === 'approved' ? 'selected' : '' ?>>Disetujui Pelanggan (Approved)</option>
                        <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Sedang Dikerjakan / Dijahit</option>
                        <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Selesai Siap Ambil / Dikirim</option>
                        <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#193b37] mb-1">Status Pembayaran</label>
                    <select name="payment_status" class="w-full border border-[#193b37]/20 bg-white p-2.5 text-xs outline-none focus:border-[#193b37]">
                        <option value="unpaid" <?= $order['payment_status'] === 'unpaid' ? 'selected' : '' ?>>Belum Dibayar (Unpaid)</option>
                        <option value="pending_verification" <?= $order['payment_status'] === 'pending_verification' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                        <option value="partially_paid" <?= $order['payment_status'] === 'partially_paid' ? 'selected' : '' ?>>DP Terbayar (Uang Muka)</option>
                        <option value="paid" <?= $order['payment_status'] === 'paid' ? 'selected' : '' ?>>Lunas (Paid)</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-[#193b37] py-2.5 text-center text-xs font-semibold text-white transition hover:bg-[#28554e]">
                    Simpan Perubahan
                </button>
            </form>

            <div class="border-t border-[#193b37]/10 pt-4">
                <?php
                $qPriceText    = $order['quoted_price'] ? "Estimasi biaya pengerjaannya adalah " . formatRupiah($order['quoted_price']) : "kami ingin mendiskusikan detail bahan dan ukurannya.";
                $waCustomerMsg = "Halo kak {$order['customer_name']}, kami dari " . APP_NAME . " mengenai permintaan jahit ({$order['order_number']}) untuk {$order['service_name']}. {$qPriceText}";
                $waCustomerUrl = generateWhatsAppUrl($waCustomerMsg, $order['customer_phone']);
                ?>
                <a href="<?= $waCustomerUrl ?>" target="_blank" rel="noopener" class="block w-full border border-emerald-700/40 text-emerald-800 text-center py-2.5 text-xs font-semibold hover:bg-emerald-50 transition-colors">
                    <i class="fa-brands fa-whatsapp mr-1 text-sm"></i> Kirim Penawaran via WA
                </a>
            </div>

        </div>

    </div>

</div>
