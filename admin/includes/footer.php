<?php
/**
 * Footer Admin Panel with Interactive Modals
 * Benang Rupa - Pakaian & Jahit
 */
?>
    </main>

    <footer class="mt-auto border-t border-[#193b37]/10 bg-white px-5 py-4 text-xs text-[#6d817a]">
        <div class="mx-auto flex max-w-[1280px] items-center justify-between">
            <p>&copy; <?= date('Y') ?> <?= APP_NAME ?> &bull; Panel Pengelola UMKM</p>
            <p>Pemrograman Web Lanjut &bull; PDO &amp; MySQL</p>
        </div>
    </footer>

    <!-- ==================== LOGOUT MODAL ==================== -->
    <div id="logout-modal" class="fixed inset-0 z-50 hidden bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 transition-opacity duration-200">
        <div class="relative w-full max-w-sm border border-[#193b37]/20 bg-white p-6 sm:p-7 shadow-2xl text-center">
            
            <!-- Icon -->
            <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-[#e1ebe5] text-[#193b37] text-lg mb-4">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </div>

            <h3 class="font-serif text-xl text-[#193b37]">Konfirmasi Keluar</h3>
            <p class="mt-2 text-xs text-[#61736d] leading-5">
                Apakah Anda yakin ingin mengakhiri sesi pengelola Benang Rupa sekarang?
            </p>

            <div class="mt-6 flex items-center justify-center gap-3">
                <button type="button" 
                        onclick="closeLogoutModal()" 
                        class="flex-1 border border-[#193b37]/20 py-2.5 text-xs font-semibold text-[#61736d] hover:text-[#193b37] hover:border-[#193b37] transition-colors">
                    Batal
                </button>
                <a href="<?= url('admin/logout.php') ?>" 
                   class="flex-1 bg-[#193b37] py-2.5 text-xs font-semibold text-white transition hover:bg-[#28554e] text-center">
                    Ya, Keluar
                </a>
            </div>

        </div>
    </div>

    <!-- ==================== DELETE MODAL ==================== -->
    <div id="delete-modal" class="fixed inset-0 z-50 hidden bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 transition-opacity duration-200">
        <div class="relative w-full max-w-sm border border-rose-200 bg-white p-6 sm:p-7 shadow-2xl text-center">
            
            <!-- Icon -->
            <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-rose-50 text-rose-600 text-lg mb-4">
                <i class="fa-solid fa-trash-can"></i>
            </div>

            <h3 class="font-serif text-xl text-[#193b37]">Hapus Produk</h3>
            <p class="mt-2 text-xs text-[#61736d] leading-5">
                Pakaian <strong id="delete-modal-item-name" class="text-[#193b37]"></strong> akan dihapus dari etalase. Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="mt-6 flex items-center justify-center gap-3">
                <button type="button" 
                        onclick="closeDeleteModal()" 
                        class="flex-1 border border-stone-200 py-2.5 text-xs font-semibold text-[#61736d] hover:text-stone-800 transition-colors">
                    Batal
                </button>
                <a id="delete-modal-confirm-btn" 
                   href="#" 
                   class="flex-1 bg-rose-600 py-2.5 text-xs font-semibold text-white transition hover:bg-rose-700 text-center">
                    Ya, Hapus
                </a>
            </div>

        </div>
    </div>

    <!-- Modal Scripts -->
    <script>
        function openLogoutModal() {
            const modal = document.getElementById('logout-modal');
            if (modal) modal.classList.remove('hidden');
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logout-modal');
            if (modal) modal.classList.add('hidden');
        }

        function openDeleteModal(url, itemName) {
            const modal = document.getElementById('delete-modal');
            const nameEl = document.getElementById('delete-modal-item-name');
            const btnEl = document.getElementById('delete-modal-confirm-btn');

            if (nameEl) nameEl.textContent = itemName || 'ini';
            if (btnEl) btnEl.href = url;
            if (modal) modal.classList.remove('hidden');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-modal');
            if (modal) modal.classList.add('hidden');
        }

        // Close on backdrop click
        window.addEventListener('click', (e) => {
            const logoutModal = document.getElementById('logout-modal');
            const deleteModal = document.getElementById('delete-modal');
            if (e.target === logoutModal) closeLogoutModal();
            if (e.target === deleteModal) closeDeleteModal();
        });

        // Close on ESC key
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeLogoutModal();
                closeDeleteModal();
            }
        });
    </script>

</body>
</html>
