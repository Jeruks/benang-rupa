<?php
/**
 * View: Layanan Jasa Jahit & Perbaikan Pakaian (Form Dinamis EAV)
 */
$old = static fn(string $key, string $default = ''): string => htmlspecialchars((string)($formData[$key] ?? $default));
?>
<section class="mx-auto max-w-[1120px] px-5 py-12 sm:px-8 sm:py-16">

    <div class="max-w-2xl">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6e8c83]">
            Jasa jahit &amp; perbaikan
        </p>
        <h1 class="mt-2 font-serif text-5xl tracking-[-.05em] sm:text-6xl text-[#193b37] leading-[1.05]">
            Buat lebih pas,<br>buat lebih Anda.
        </h1>
        <p class="mt-4 max-w-lg leading-7 text-[#61736d]">
            Pilih kebutuhan Anda, lalu isi detailnya. Kami akan menghubungi untuk konfirmasi sebelum pesanan dikerjakan.
        </p>
    </div>

    <div class="mt-12 grid gap-8 lg:grid-cols-[.68fr_1fr]">

        <div class="space-y-2">
            <?php
            $i = 1;
            foreach ($services as $srv):
                $isSelected = ($srv['slug'] === $selectedSlug);
                $tabClass   = $isSelected
                    ? 'border-[#193b37] bg-[#e7ede8]'
                    : 'border-[#193b37]/10 hover:border-[#193b37]/35 bg-white/50';
                $numColor = $isSelected ? 'text-[#193b37]' : 'text-[#9aa6a1]';
                $num      = str_pad((string)$i, 2, '0', STR_PAD_LEFT);
                $i++;
            ?>
                <a href="<?= url('services?service=' . urlencode($srv['slug'])) ?>"
                   class="flex w-full gap-4 border p-4 text-left transition <?= $tabClass ?> block">
                    <span class="pt-0.5 font-serif text-xl <?= $numColor ?>">
                        <?= $num ?>
                    </span>
                    <span>
                        <strong class="block text-sm text-[#193b37] font-semibold">
                            <?= sanitize($srv['name']) ?>
                        </strong>
                        <span class="mt-1 block text-xs leading-5 text-[#61736d]">
                            <?= sanitize($srv['description']) ?>
                        </span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="border border-[#193b37]/15 bg-[#f4f5f0] p-5 sm:p-7">

            <?php if ($isSubmitted): ?>
                <div class="flex min-h-[360px] flex-col justify-center">
                    <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#6e8c83]">
                        Pesan terkirim
                    </p>
                    <h2 class="mt-3 font-serif text-4xl text-[#193b37]">
                        Terima kasih.
                    </h2>
                    <p class="mt-3 max-w-sm text-sm leading-6 text-[#61736d]">
                        Detail pesanan Anda telah kami catat dengan nomor <strong class="text-[#193b37]"><?= sanitize($submittedOrderNumber) ?></strong>. Tim Benang Rupa akan mengonfirmasi via WhatsApp untuk langkah berikutnya.
                    </p>

                    <div class="mt-6 flex flex-col sm:flex-row gap-3">
                        <a href="<?= $waUrl ?>"
                           target="_blank"
                           rel="noopener"
                           class="inline-flex items-center justify-center gap-2 bg-[#193b37] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#28554e]">
                            <i class="fa-brands fa-whatsapp text-sm text-emerald-400"></i>
                            <span>Hubungi Penjahit via WhatsApp</span>
                            <span>→</span>
                        </a>

                        <a href="<?= url('track?q=' . urlencode($submittedOrderNumber)) ?>"
                           class="inline-flex items-center justify-center border border-[#193b37]/30 px-4 py-3 text-xs font-semibold text-[#193b37] hover:border-[#193b37]">
                            Lacak Status
                        </a>
                    </div>

                    <a href="<?= url('services?service=' . urlencode($selectedSlug)) ?>"
                       class="mt-8 w-fit border-b border-[#193b37] pb-1 text-xs font-semibold text-[#193b37] hover:opacity-75">
                        Buat pesanan jahit lain
                    </a>
                </div>
            <?php else: ?>
                <form method="POST" action="<?= url('services?service=' . urlencode($selectedSlug)) ?>" enctype="multipart/form-data">
                    <?= csrfField() ?>
                    <input type="hidden" name="service_id" value="<?= $currentService['id'] ?? 1 ?>">

                    <div class="mb-6 flex items-end justify-between border-b border-[#193b37]/10 pb-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#6e8c83]">
                                Form pemesanan
                            </p>
                            <h2 class="mt-1 font-serif text-3xl tracking-[-.04em] text-[#193b37]">
                                <?= sanitize($currentService['name'] ?? 'Jasa Jahit') ?>
                            </h2>
                        </div>
                        <span class="text-[10px] text-[#6d817a]">
                            * wajib diisi
                        </span>
                    </div>

                    <?php if (!empty($errors['general'])): ?>
                        <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                            <?= sanitize($errors['general']) ?>
                        </div>
                    <?php endif; ?>

                    <div class="grid gap-4 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-[#193b37]">
                                Nama Lengkap *
                                <input type="text"
                                       name="customer_name"
                                       value="<?= $old('customer_name') ?>"
                                       required
                                       placeholder="Contoh: Rian Anggoro"
                                       class="mt-2 w-full border <?= isset($errors['customer_name']) ? 'border-rose-400' : 'border-[#193b37]/20' ?> bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                            </label>
                            <?php if (isset($errors['customer_name'])): ?>
                                <p class="mt-1 text-[11px] text-rose-600"><?= $errors['customer_name'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-[#193b37]">
                                Nomor WhatsApp Aktif *
                                <input type="tel"
                                       name="customer_phone"
                                       value="<?= $old('customer_phone') ?>"
                                       required
                                       placeholder="Contoh: 081234567890"
                                       class="mt-2 w-full border <?= isset($errors['customer_phone']) ? 'border-rose-400' : 'border-[#193b37]/20' ?> bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                            </label>
                            <?php if (isset($errors['customer_phone'])): ?>
                                <p class="mt-1 text-[11px] text-rose-600"><?= $errors['customer_phone'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="<?= ($selectedSlug === 'potong-pakaian' || $selectedSlug === 'perbaikan-pakaian') ? '' : 'sm:col-span-2' ?>">
                            <label class="block text-xs font-semibold text-[#193b37]">
                                Jenis pakaian *
                                <?php $selectedClothing = $formData['clothing_type'] ?? ''; ?>
                                <select name="clothing_type" required class="mt-2 w-full border border-[#193b37]/20 bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                                    <option value="">Pilih jenis</option>
                                    <?php foreach (['Kemeja', 'Celana', 'Dress', 'Rok', 'Gamis', 'Lainnya'] as $opt): ?>
                                        <option value="<?= $opt ?>" <?= $selectedClothing === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        </div>

                        <?php if ($selectedSlug === 'potong-pakaian'): ?>
                            <div>
                                <label class="block text-xs font-semibold text-[#193b37]">
                                    Bagian yang dipendekkan *
                                    <?php $selectedPart = $formData['shorten_part'] ?? ''; ?>
                                    <select name="shorten_part" required class="mt-2 w-full border border-[#193b37]/20 bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                                        <option value="">Pilih bagian</option>
                                        <?php foreach (['Panjang lengan', 'Panjang celana', 'Panjang rok/dress', 'Kelim bawah baju'] as $part): ?>
                                            <option value="<?= $part ?>" <?= $selectedPart === $part ? 'selected' : '' ?>><?= $part ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-[#193b37]">
                                    Penyesuaian panjang *
                                    <input type="number"
                                           name="shorten_length"
                                           value="<?= $old('shorten_length') ?>"
                                           required
                                           step="0.5"
                                           placeholder="Contoh: 5"
                                           class="mt-2 w-full border border-[#193b37]/20 bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                                    <span class="mt-1 block font-normal text-[10px] text-[#6d817a]">dalam sentimeter (cm)</span>
                                </label>
                            </div>
                        <?php endif; ?>

                        <?php if ($selectedSlug === 'jahit-custom'): ?>
                            <div>
                                <label class="block text-xs font-semibold text-[#193b37]">
                                    Model / desain *
                                    <input type="text"
                                           name="custom_model"
                                           value="<?= $old('custom_model') ?>"
                                           required
                                           placeholder="Contoh: Dress A-line kerah v-neck"
                                           class="mt-2 w-full border border-[#193b37]/20 bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                                </label>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#193b37]">
                                    Ukuran *
                                    <input type="text"
                                           name="custom_size"
                                           value="<?= $old('custom_size') ?>"
                                           required
                                           placeholder="Contoh: M / LD 92 cm, LP 74 cm"
                                           class="mt-2 w-full border border-[#193b37]/20 bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                                </label>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#193b37]">
                                    Bahan yang diinginkan
                                    <input type="text"
                                           name="custom_material"
                                           value="<?= $old('custom_material') ?>"
                                           placeholder="Contoh: Linen alami, Katun rami"
                                           class="mt-2 w-full border border-[#193b37]/20 bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                                </label>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#193b37]">
                                    Warna
                                    <input type="text"
                                           name="custom_color"
                                           value="<?= $old('custom_color') ?>"
                                           placeholder="Contoh: Hijau sage, Krem pasir"
                                           class="mt-2 w-full border border-[#193b37]/20 bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                                </label>
                            </div>
                        <?php endif; ?>

                        <?php if ($selectedSlug === 'perbaikan-pakaian'): ?>
                            <div>
                                <label class="block text-xs font-semibold text-[#193b37]">
                                    Bagian yang perlu diperbaiki *
                                    <input type="text"
                                           name="repair_part"
                                           value="<?= $old('repair_part') ?>"
                                           required
                                           placeholder="Contoh: Ganti resleting celana, sambung sobekan"
                                           class="mt-2 w-full border border-[#193b37]/20 bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                                </label>
                            </div>
                        <?php endif; ?>

                        <?php if ($selectedSlug === 'permak-ukuran'): ?>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-[#193b37]">
                                    Detail perubahan ukuran *
                                    <input type="text"
                                           name="alteration_detail"
                                           value="<?= $old('alteration_detail') ?>"
                                           required
                                           placeholder="Contoh: Kecilkan lingkar pinggang 3 cm dan kecilkan paha"
                                           class="mt-2 w-full border border-[#193b37]/20 bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]">
                                </label>
                            </div>
                        <?php endif; ?>

                    </div>

                    <div class="mt-4">
                        <label class="block text-xs font-semibold text-[#193b37]">
                            Catatan tambahan
                            <textarea name="notes"
                                      rows="3"
                                      placeholder="Ceritakan detail yang perlu kami ketahui"
                                      class="mt-2 w-full min-h-[82px] resize-none border border-[#193b37]/20 bg-white px-3 py-3 text-sm font-normal outline-none transition placeholder:text-[#9aa6a1] focus:border-[#193b37]"><?= $old('notes') ?></textarea>
                        </label>
                    </div>

                    <label class="mt-4 flex cursor-pointer items-center gap-3 border border-dashed border-[#193b37]/25 bg-white/50 px-4 py-3 text-xs text-[#61736d] hover:bg-white transition-colors">
                        <span class="grid h-8 w-8 place-items-center border border-[#193b37]/15 text-lg text-[#193b37] font-serif">
                            +
                        </span>
                        <span class="flex-1">
                            <b class="block text-[#193b37]">Unggah foto referensi</b>
                            <span id="file-chosen-text">JPG, PNG, atau WEBP (otomatis dikompres &amp; dioptimasi)</span>
                        </span>
                        <input type="file"
                               name="reference_image"
                               accept="image/*"
                               class="hidden"
                               onchange="document.getElementById('file-chosen-text').textContent = this.files[0] ? this.files[0].name : 'JPG, PNG, atau WEBP (otomatis dikompres &amp; dioptimasi)'">
                    </label>
                    <?php if (isset($errors['reference_image'])): ?>
                        <p class="mt-1 text-[11px] text-rose-600"><?= $errors['reference_image'] ?></p>
                    <?php endif; ?>

                    <button type="submit"
                            class="group mt-6 w-full bg-[#193b37] py-3.5 text-center text-sm font-semibold text-white transition hover:bg-[#28554e] flex items-center justify-center gap-2">
                        <span>Kirim Permintaan</span>
                        <span class="inline-block transition-transform group-hover:translate-x-1">→</span>
                    </button>

                    <p class="mt-3 text-center text-[10px] leading-4 text-[#6d817a]">
                        Pengiriman formulir belum mengikat pesanan. Kami akan konfirmasi terlebih dahulu.
                    </p>

                </form>
            <?php endif; ?>

        </div>

    </div>

</section>
