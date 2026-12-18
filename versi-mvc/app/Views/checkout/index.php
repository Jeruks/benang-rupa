<?php
/**
 * View: Formulir Checkout Pesanan
 */
?>
<section class="mx-auto max-w-[1280px] px-5 py-12 sm:px-8 sm:py-16">

    <div class="border-b border-[#193b37]/10 pb-8">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
            Tahap Akhir
        </p>
        <h1 class="mt-2 font-serif text-4xl sm:text-5xl tracking-[-.05em] text-[#193b37]">
            Formulir Pemesanan
        </h1>
        <p class="mt-3 max-w-lg text-sm leading-6 text-[#61736d]">
            Lengkapi alamat dan kontak Anda. Kami akan mengonfirmasi detail pesanan dan ketersediaan kain.
        </p>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="mt-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <?= sanitize($errors['general']) ?>
        </div>
    <?php endif; ?>

    <div class="mt-10 grid gap-12 lg:grid-cols-[1.2fr_.8fr] lg:items-start">

        <form method="POST" action="<?= url('checkout') ?>" class="space-y-6">
            <?= csrfField() ?>

            <div>
                <label for="customer_name" class="block text-xs font-semibold text-[#193b37]">
                    Nama Lengkap <span class="text-rose-600">*</span>
                </label>
                <input type="text"
                       id="customer_name"
                       name="customer_name"
                       value="<?= htmlspecialchars($formData['customer_name']) ?>"
                       placeholder="Contoh: Dian Ayu Permata"
                       required
                       class="mt-2 w-full border <?= isset($errors['customer_name']) ? 'border-rose-400' : 'border-[#193b37]/20' ?> bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#193b37]">
                <?php if (isset($errors['customer_name'])): ?>
                    <p class="mt-1 text-xs text-rose-600"><?= $errors['customer_name'] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="customer_phone" class="block text-xs font-semibold text-[#193b37]">
                    Nomor WhatsApp Aktif <span class="text-rose-600">*</span>
                </label>
                <input type="tel"
                       id="customer_phone"
                       name="customer_phone"
                       value="<?= htmlspecialchars($formData['customer_phone']) ?>"
                       placeholder="Contoh: 081234567890"
                       required
                       class="mt-2 w-full border <?= isset($errors['customer_phone']) ? 'border-rose-400' : 'border-[#193b37]/20' ?> bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#193b37]">
                <p class="mt-1 text-[11px] text-[#6d817a]">Digunakan untuk konfirmasi pesanan, nomor rekening, dan nomor resi pengiriman.</p>
                <?php if (isset($errors['customer_phone'])): ?>
                    <p class="mt-1 text-xs text-rose-600"><?= $errors['customer_phone'] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="customer_address" class="block text-xs font-semibold text-[#193b37]">
                    Alamat Pengiriman Lengkap <span class="text-rose-600">*</span>
                </label>
                <textarea id="customer_address"
                          name="customer_address"
                          rows="3"
                          required
                          placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota/kabupaten, dan kode pos"
                          class="mt-2 w-full border <?= isset($errors['customer_address']) ? 'border-rose-400' : 'border-[#193b37]/20' ?> bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#193b37]"><?= htmlspecialchars($formData['customer_address']) ?></textarea>
                <?php if (isset($errors['customer_address'])): ?>
                    <p class="mt-1 text-xs text-rose-600"><?= $errors['customer_address'] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#193b37] mb-2">Metode Pembayaran</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-center gap-3 border border-[#193b37]/20 bg-white p-3 cursor-pointer hover:border-[#193b37] transition-colors">
                        <input type="radio" name="payment_method" value="bank_transfer" <?= $formData['payment_method'] === 'bank_transfer' ? 'checked' : '' ?> class="accent-[#193b37]">
                        <span class="text-xs">
                            <strong class="block text-[#193b37]">Transfer Bank / QRIS</strong>
                            <span class="text-[11px] text-[#6d817a]">BCA, Mandiri, BRI, QRIS</span>
                        </span>
                    </label>

                    <label class="flex items-center gap-3 border border-[#193b37]/20 bg-white p-3 cursor-pointer hover:border-[#193b37] transition-colors">
                        <input type="radio" name="payment_method" value="cash" <?= $formData['payment_method'] === 'cash' ? 'checked' : '' ?> class="accent-[#193b37]">
                        <span class="text-xs">
                            <strong class="block text-[#193b37]">Tunai / Ambil di Studio</strong>
                            <span class="text-[11px] text-[#6d817a]">Langsung di Kajoran, Magelang</span>
                        </span>
                    </label>
                </div>
            </div>

            <div>
                <label for="notes" class="block text-xs font-semibold text-[#193b37]">
                    Catatan Tambahan (Opsional)
                </label>
                <textarea id="notes"
                          name="notes"
                          rows="2"
                          placeholder="Misal: Penyesuaian panjang lengan, kartu ucapan kado, instruksi kurir..."
                          class="mt-2 w-full border border-[#193b37]/20 bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#193b37]"><?= htmlspecialchars($formData['notes']) ?></textarea>
            </div>

            <button type="submit"
                    class="group w-full bg-[#193b37] py-4 text-center text-sm font-semibold text-white transition hover:bg-[#28554e] flex items-center justify-center gap-2">
                <span>Konfirmasi Pesanan Sekarang</span>
                <span class="inline-block transition-transform group-hover:translate-x-1">→</span>
            </button>

            <p class="text-center text-[11px] text-[#6d817a]">
                Dengan mengonfirmasi pesanan, ringkasan belanja Anda akan disimpan dan disiapkan untuk koordinasi melalui WhatsApp.
            </p>

        </form>

        <div class="border border-[#193b37]/15 bg-[#f2f1eb]/60 p-6 sm:p-8">
            <h2 class="font-serif text-xl text-[#193b37]">
                Pakaian dalam Pesanan (<?= $totalItems ?>)
            </h2>

            <div class="mt-6 divide-y divide-[#193b37]/10 text-xs">
                <?php foreach ($cartItems as $item): ?>
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="<?= htmlspecialchars(getImageUrl($item['image'], 'products')) ?>"
                                 alt="<?= sanitize($item['name']) ?>"
                                 class="h-12 w-10 object-cover flex-shrink-0 bg-[#d9dfd8]">
                            <div class="truncate">
                                <strong class="block text-sm text-[#193b37] truncate"><?= sanitize($item['name']) ?></strong>
                                <span class="text-[#6d817a]"><?= $item['quantity'] ?> × <?= formatRupiah($item['price']) ?></span>
                            </div>
                        </div>
                        <span class="font-semibold text-sm text-[#193b37] whitespace-nowrap">
                            <?= formatRupiah($item['price'] * $item['quantity']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-6 border-t border-[#193b37]/10 pt-5 space-y-2.5 text-xs text-[#61736d]">
                <div class="flex justify-between">
                    <span>Subtotal Produk</span>
                    <span class="font-medium text-[#193b37]"><?= formatRupiah($subtotal) ?></span>
                </div>
                <div class="flex justify-between">
                    <span>Biaya Pengiriman</span>
                    <span class="italic text-[#6d817a]">Akan dikonfirmasi pengrajin</span>
                </div>
            </div>

            <div class="mt-5 border-t border-[#193b37]/10 pt-4 flex justify-between items-baseline text-[#193b37]">
                <span class="font-semibold text-sm">Total Produk</span>
                <span class="font-bold text-xl"><?= formatRupiah($subtotal) ?></span>
            </div>

            <a href="<?= url('cart') ?>" class="mt-6 block text-center text-xs text-[#61736d] hover:text-[#193b37] underline">
                Ubah isi keranjang belanja
            </a>
        </div>

    </div>

</section>
