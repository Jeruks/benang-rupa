<?php
/**
 * Footer Template Modular
 * Benang Rupa - Pakaian & Jahit (Exact Figma Clean Minimalism)
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/helpers.php';
?>
    </main>
    <!-- Main Content Area Ends -->

    <!-- Minimalist Footer (Exact Figma Design) -->
    <footer class="border-t border-[#193b37]/10 px-5 py-8 sm:px-8 bg-[#faf9f5]">
        <div class="mx-auto flex max-w-[1280px] flex-col justify-between gap-3 text-xs text-[#6d817a] sm:flex-row sm:items-center">
            
            <div class="flex items-center gap-3">
                <span class="font-serif text-sm text-[#193b37] font-bold">benang rupa</span>
                <span>&bull;</span>
                <span class="text-[11px] text-[#6d817a]">Pakaian &amp; Jahit &bull; Kajoran, Magelang</span>
            </div>

            <div class="flex flex-wrap items-center gap-4 text-[11px]">
                <span>&copy; <?= date('Y') ?> Benang Rupa. Dibuat dengan teliti di Indonesia.</span>
                <span class="text-stone-300">|</span>
                <a href="<?= url('track.php') ?>" class="hover:text-[#193b37] transition-colors">Lacak Pesanan</a>
                <span class="text-stone-300">|</span>
                <?php if (isAdminLoggedIn()): ?>
                    <a href="<?= url('admin/index.php') ?>" class="text-[#193b37] font-semibold hover:underline">
                        Dashboard Admin
                    </a>
                <?php else: ?>
                    <a href="<?= url('admin/login.php') ?>" class="hover:text-[#193b37] transition-colors">
                        Pengelola
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </footer>

    <?php if (isAdminLoggedIn()): ?>
        <!-- ==================== LOGOUT MODAL FOR ADMIN ==================== -->
        <div id="logout-modal" class="fixed inset-0 z-50 hidden bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 transition-opacity duration-200">
            <div class="relative w-full max-w-sm border border-[#193b37]/20 bg-white p-6 sm:p-7 shadow-2xl text-center">
                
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

        <script>
            function openLogoutModal() {
                const modal = document.getElementById('logout-modal');
                if (modal) modal.classList.remove('hidden');
            }

            function closeLogoutModal() {
                const modal = document.getElementById('logout-modal');
                if (modal) modal.classList.add('hidden');
            }

            window.addEventListener('click', (e) => {
                const modal = document.getElementById('logout-modal');
                if (e.target === modal) closeLogoutModal();
            });

            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeLogoutModal();
            });
        </script>
    <?php endif; ?>

    <!-- Interactive Scripts: Mobile Menu Toggle & Auto Flash Dismiss -->
    <script>
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const iconBars = document.getElementById('menu-icon-bars');
        const iconTimes = document.getElementById('menu-icon-times');

        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                const isOpen = !mobileMenu.classList.contains('hidden');
                if (isOpen) {
                    mobileMenu.classList.add('hidden');
                    iconBars.classList.remove('hidden');
                    iconTimes.classList.add('hidden');
                } else {
                    mobileMenu.classList.remove('hidden');
                    iconBars.classList.add('hidden');
                    iconTimes.classList.remove('hidden');
                }
            });
        }

        // Auto dismiss flash alerts after 5s
        setTimeout(() => {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.4s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 400);
            });
        }, 5000);
    </script>
</body>
</html>
