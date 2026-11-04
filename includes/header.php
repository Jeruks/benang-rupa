<?php
/**
 * Header Template Modular
 * Benang Rupa - Pakaian & Jahit (Figma Clean Minimalism)
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/helpers.php';

// Hitung total item dalam keranjang belanja
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int)($item['quantity'] ?? 1);
    }
}

// Judul Halaman Dinamis
$documentTitle = isset($pageTitle) 
    ? sanitize($pageTitle) . ' — ' . APP_NAME 
    : APP_NAME . ' — ' . APP_TAGLINE;
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $documentTitle ?></title>
    
    <meta name="description" content="Koleksi pakaian siap pakai dan jasa jahit yang dibuat perlahan, untuk menemani keseharian Anda dengan pas.">
    <meta name="theme-color" content="#faf9f5">

    <!-- Google Fonts: DM Sans & Libre Baskerville (Exact Figma) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS (Play CDN) with Exact Figma Theme Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Libre Baskerville"', 'Georgia', 'serif'],
                        sans: ['"DM Sans"', 'Arial', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: '#193b37',
                            hover: '#28554e',
                            subtle: '#61736d',
                            muted: '#6d817a',
                            accent: '#6e8c83',
                            italic: '#56776c',
                            badge: '#e1ebe5',
                            cardbg: '#f2f1eb',
                            bg: '#faf9f5',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Custom CSS Base matching Figma -->
    <style>
        html { scroll-behavior: smooth; }
        body { 
            margin: 0; 
            font-family: 'DM Sans', Arial, sans-serif; 
            background-color: #faf9f5; 
            color: #193b37; 
        }
        button, input, select, textarea { font: inherit; }
        
        /* Subtle custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #faf9f5; }
        ::-webkit-scrollbar-thumb { background: #d9dfd8; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #6e8c83; }
    </style>
</head>
<body class="min-h-screen bg-[#faf9f5] text-[#193b37] selection:bg-[#bfd0ca] selection:text-[#193b37] flex flex-col antialiased">

    <?php if (isAdminLoggedIn()): ?>
        <!-- Top Admin Bar for Active Admin Session -->
        <div class="bg-[#193b37] text-[#faf9f5] text-xs py-2 px-5 sm:px-8 border-b border-[#28554e]">
            <div class="max-w-[1280px] mx-auto flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Mode Pengelola: <strong class="font-semibold"><?= sanitize($_SESSION['admin_name'] ?? 'Admin') ?></strong></span>
                </div>
                <div class="flex items-center gap-4 text-[11px]">
                    <a href="<?= url('admin/index.php') ?>" class="underline hover:text-stone-200 font-semibold">
                        Ke Dashboard Admin →
                    </a>
                    <span class="text-stone-400">|</span>
                    <button type="button" onclick="openLogoutModal()" class="text-rose-300 hover:text-white underline cursor-pointer">
                        Keluar
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Header / Navbar (Exact Figma Design) -->
    <header class="sticky top-0 z-30 border-b border-[#193b37]/10 bg-[#faf9f5]/95 backdrop-blur">
        <div class="mx-auto flex h-[76px] max-w-[1280px] items-center justify-between px-5 sm:px-8">
            
            <!-- Brand Logo -->
            <a href="<?= url('') ?>" class="group flex items-center gap-2 text-left" aria-label="Ke Beranda Benang Rupa">
                <span class="grid h-8 w-8 place-items-center rounded-full bg-[#193b37] font-serif text-lg text-[#faf9f5] transition-transform group-hover:scale-105">
                    B
                </span>
                <span>
                    <span class="block font-serif text-[21px] leading-4 tracking-tight text-[#193b37]">
                        benang rupa
                    </span>
                    <span class="mt-1 block text-[8px] font-bold uppercase tracking-[0.18em] text-[#6d817a]">
                        pakaian &amp; jahit
                    </span>
                </span>
            </a>

            <!-- Desktop Navigation Menu -->
            <nav class="hidden items-center gap-8 text-sm font-medium md:flex" aria-label="Navigasi utama">
                <a href="<?= url('') ?>" 
                   class="border-b pb-1 transition-colors <?= (!isset($activeNav) || $activeNav === 'home') ? 'border-[#193b37] text-[#193b37] font-semibold' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Home
                </a>

                <a href="<?= url('products.php') ?>" 
                   class="border-b pb-1 transition-colors <?= (isset($activeNav) && $activeNav === 'products') ? 'border-[#193b37] text-[#193b37] font-semibold' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Produk
                </a>

                <a href="<?= url('services.php') ?>" 
                   class="border-b pb-1 transition-colors <?= (isset($activeNav) && $activeNav === 'services') ? 'border-[#193b37] text-[#193b37] font-semibold' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Jasa
                </a>

                <!-- Cart Icon Link -->
                <a href="<?= url('cart.php') ?>" 
                   class="relative p-1 text-[#61736d] hover:text-[#193b37] transition-colors ml-2" 
                   title="Keranjang Belanja">
                    <i class="fa-solid fa-bag-shopping text-base"></i>
                    <?php if ($cartCount > 0): ?>
                        <span class="absolute -top-1.5 -right-2 bg-[#193b37] text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                            <?= $cartCount ?>
                        </span>
                    <?php endif; ?>
                </a>
            </nav>

            <!-- Mobile Hamburger Toggle -->
            <div class="flex items-center gap-3 md:hidden">
                <a href="<?= url('cart.php') ?>" class="relative p-1.5 text-[#193b37]">
                    <i class="fa-solid fa-bag-shopping text-lg"></i>
                    <?php if ($cartCount > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-[#193b37] text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                            <?= $cartCount ?>
                        </span>
                    <?php endif; ?>
                </a>
                <button id="mobile-menu-btn" 
                        type="button" 
                        class="grid h-10 w-10 place-items-center text-xl text-[#193b37] focus:outline-none" 
                        aria-label="Buka navigasi">
                    <span id="menu-icon-bars">☰</span>
                    <span id="menu-icon-times" class="hidden">×</span>
                </button>
            </div>

        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu" class="hidden border-t border-[#193b37]/10 bg-[#faf9f5] px-5 py-4 md:hidden space-y-1">
            <a href="<?= url('') ?>" class="block w-full border-b border-[#193b37]/10 py-3 text-left text-sm font-medium text-[#193b37]">
                Home
            </a>
            <a href="<?= url('products.php') ?>" class="block w-full border-b border-[#193b37]/10 py-3 text-left text-sm font-medium text-[#193b37]">
                Produk
            </a>
            <a href="<?= url('services.php') ?>" class="block w-full border-b border-[#193b37]/10 py-3 text-left text-sm font-medium text-[#193b37]">
                Jasa
            </a>
            <a href="<?= url('track.php') ?>" class="block w-full border-b border-[#193b37]/10 py-3 text-left text-sm font-medium text-[#61736d]">
                Lacak Pesanan
            </a>
        </div>
    </header>

    <!-- Flash Message Notification Container -->
    <div class="max-w-[1280px] mx-auto px-5 sm:px-8 mt-4 w-full">
        <?php
        $flashKeys = ['success', 'error', 'warning', 'info'];
        foreach ($flashKeys as $k):
            if (hasFlash($k)):
                $f = getFlash($k);
                $bgColor = match($f['type']) {
                    'success' => 'bg-[#e1ebe5] border-[#193b37]/20 text-[#193b37]',
                    'error'   => 'bg-rose-50 border-rose-300 text-rose-800',
                    'warning' => 'bg-amber-50 border-amber-300 text-amber-800',
                    default   => 'bg-stone-100 border-stone-300 text-stone-800',
                };
        ?>
            <div class="flex items-center justify-between p-3.5 mb-3 border rounded-lg <?= $bgColor ?> text-sm font-medium" role="alert">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-base"></i>
                    <p><?= sanitize($f['message']) ?></p>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-stone-400 hover:text-stone-700 p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        <?php 
            endif;
        endforeach; 
        ?>
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow">
