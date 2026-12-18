<?php
/**
 * Layout Panel Pengelola (Admin Layout - MVC Version)
 * Benang Rupa - Pakaian & Jahit
 */

$adminDocTitle = isset($pageTitle)
    ? sanitize($pageTitle) . ' — Admin ' . APP_NAME
    : 'Admin Dashboard — ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $adminDocTitle ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Libre Baskerville"', 'Georgia', 'serif'],
                        sans: ['"DM Sans"', 'Arial', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#faf9f5] text-[#193b37] flex flex-col font-sans antialiased">

    <header class="sticky top-0 z-30 border-b border-[#193b37]/10 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-[1280px] items-center justify-between px-5 sm:px-8">

            <a href="<?= url('admin') ?>" class="flex items-center gap-2 group">
                <span class="grid h-8 w-8 place-items-center rounded-full bg-[#193b37] font-serif text-lg text-[#faf9f5]">
                    B
                </span>
                <div>
                    <span class="block font-serif text-lg tracking-tight text-[#193b37] leading-4">benang rupa</span>
                    <span class="block text-[8px] font-bold uppercase tracking-[0.16em] text-[#6d817a]">dashboard</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-xs font-semibold">
                <a href="<?= url('admin') ?>"
                   class="pb-1 border-b <?= (!isset($activeAdminNav) || $activeAdminNav === 'dashboard') ? 'border-[#193b37] text-[#193b37]' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Dashboard
                </a>
                <a href="<?= url('admin/products') ?>"
                   class="pb-1 border-b <?= (isset($activeAdminNav) && $activeAdminNav === 'products') ? 'border-[#193b37] text-[#193b37]' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Koleksi Produk
                </a>
                <a href="<?= url('admin/product-orders') ?>"
                   class="pb-1 border-b <?= (isset($activeAdminNav) && $activeAdminNav === 'product-orders') ? 'border-[#193b37] text-[#193b37]' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Pesanan Pakaian
                </a>
                <a href="<?= url('admin/service-orders') ?>"
                   class="pb-1 border-b <?= (isset($activeAdminNav) && $activeAdminNav === 'service-orders') ? 'border-[#193b37] text-[#193b37]' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Permintaan Jahit
                </a>
            </nav>

            <div class="flex items-center gap-4 text-xs">
                <a href="<?= url('') ?>" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-[#61736d] hover:text-[#193b37]">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    <span>Lihat Web</span>
                </a>

                <span class="text-stone-300 hidden sm:inline">|</span>

                <span class="text-[#6d817a] font-medium hidden sm:inline">
                    <?= sanitize($_SESSION['admin_name'] ?? 'Admin') ?>
                </span>

                <button type="button"
                        onclick="openLogoutModal()"
                        class="border border-[#193b37]/20 px-3 py-1.5 text-[11px] font-semibold text-[#193b37] hover:border-rose-600 hover:text-rose-600 transition-colors cursor-pointer">
                    Keluar
                </button>

                <button type="button"
                        id="admin-mobile-menu-btn"
                        class="md:hidden grid h-8 w-8 place-items-center text-lg text-[#193b37]"
                        aria-label="Menu Admin">
                    ☰
                </button>
            </div>

        </div>

        <div id="admin-mobile-menu" class="hidden border-t border-[#193b37]/10 bg-white px-5 py-3 md:hidden space-y-1 text-xs font-semibold">
            <a href="<?= url('admin') ?>" class="block py-2 border-b border-[#193b37]/10 text-[#193b37]">Dashboard</a>
            <a href="<?= url('admin/products') ?>" class="block py-2 border-b border-[#193b37]/10 text-[#193b37]">Koleksi Produk</a>
            <a href="<?= url('admin/product-orders') ?>" class="block py-2 border-b border-[#193b37]/10 text-[#193b37]">Pesanan Pakaian</a>
            <a href="<?= url('admin/service-orders') ?>" class="block py-2 text-[#193b37]">Permintaan Jahit</a>
        </div>
    </header>

    <div class="mx-auto max-w-[1280px] w-full px-5 sm:px-8 mt-4">
        <?php
        $flashKeys = ['success', 'error', 'warning', 'info'];
        foreach ($flashKeys as $k):
            if (hasFlash($k)):
                $f = getFlash($k);
                $bgColor = match ($f['type']) {
                    'success' => 'bg-[#e1ebe5] border-[#193b37]/20 text-[#193b37]',
                    'error'   => 'bg-rose-50 border-rose-300 text-rose-800',
                    'warning' => 'bg-amber-50 border-amber-300 text-amber-800',
                    default   => 'bg-stone-100 border-stone-300 text-stone-800',
                };
        ?>
            <div class="flex items-center justify-between p-3 mb-3 border rounded-xs <?= $bgColor ?> text-xs font-medium" role="alert">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-info"></i>
                    <p><?= sanitize($f['message']) ?></p>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-stone-400 hover:text-stone-700 p-1">
                    ✕
                </button>
            </div>
        <?php
            endif;
        endforeach;
        ?>
    </div>

    <main class="flex-grow">
        <?= $content ?>
    </main>

    <footer class="mt-auto border-t border-[#193b37]/10 bg-white px-5 py-4 text-xs text-[#6d817a]">
        <div class="mx-auto flex max-w-[1280px] items-center justify-between">
            <p>&copy; <?= date('Y') ?> <?= APP_NAME ?> &bull; Panel Pengelola UMKM</p>
            <p>Pemrograman Web Lanjut &bull; PHP Native MVC &amp; PDO</p>
        </div>
    </footer>

    <!-- Logout Modal -->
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
                <a href="<?= url('admin/logout') ?>"
                   class="flex-1 bg-[#193b37] py-2.5 text-xs font-semibold text-white transition hover:bg-[#28554e] text-center">
                    Ya, Keluar
                </a>
            </div>
        </div>
    </div>

    <!-- Delete Modal (POST + CSRF) -->
    <div id="delete-modal" class="fixed inset-0 z-50 hidden bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 transition-opacity duration-200">
        <div class="relative w-full max-w-sm border border-rose-200 bg-white p-6 sm:p-7 shadow-2xl text-center">
            <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-rose-50 text-rose-600 text-lg mb-4">
                <i class="fa-solid fa-trash-can"></i>
            </div>
            <h3 class="font-serif text-xl text-[#193b37]">Hapus Produk</h3>
            <p class="mt-2 text-xs text-[#61736d] leading-5">
                Pakaian <strong id="delete-modal-item-name" class="text-[#193b37]"></strong> akan dihapus dari etalase. Tindakan ini tidak dapat dibatalkan.
            </p>
            <form id="delete-modal-form" method="POST" action="#" class="mt-6 flex items-center justify-center gap-3">
                <?= csrfField() ?>
                <button type="button"
                        onclick="closeDeleteModal()"
                        class="flex-1 border border-stone-200 py-2.5 text-xs font-semibold text-[#61736d] hover:text-stone-800 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 bg-rose-600 py-2.5 text-xs font-semibold text-white transition hover:bg-rose-700 text-center">
                    Ya, Hapus
                </button>
            </form>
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
        function openDeleteModal(actionUrl, itemName) {
            const modal  = document.getElementById('delete-modal');
            const nameEl = document.getElementById('delete-modal-item-name');
            const formEl = document.getElementById('delete-modal-form');

            if (nameEl) nameEl.textContent = itemName || 'ini';
            if (formEl) formEl.action = actionUrl;
            if (modal) modal.classList.remove('hidden');
        }
        function closeDeleteModal() {
            const modal = document.getElementById('delete-modal');
            if (modal) modal.classList.add('hidden');
        }

        const adminMobileBtn  = document.getElementById('admin-mobile-menu-btn');
        const adminMobileMenu = document.getElementById('admin-mobile-menu');
        if (adminMobileBtn && adminMobileMenu) {
            adminMobileBtn.addEventListener('click', () => {
                adminMobileMenu.classList.toggle('hidden');
            });
        }

        window.addEventListener('click', (e) => {
            const logoutModal = document.getElementById('logout-modal');
            const deleteModal = document.getElementById('delete-modal');
            if (e.target === logoutModal) closeLogoutModal();
            if (e.target === deleteModal) closeDeleteModal();
        });
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeLogoutModal();
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
