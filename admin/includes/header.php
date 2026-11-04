<?php
/**
 * Header Admin Panel
 * Benang Rupa - Pakaian & Jahit (Figma Clean Minimalism)
 */

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/helpers.php';

// Wajib Login Admin
requireAdminAuth();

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

    <!-- Google Fonts: DM Sans & Libre Baskerville -->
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

    <!-- Admin Navbar -->
    <header class="sticky top-0 z-30 border-b border-[#193b37]/10 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-[1280px] items-center justify-between px-5 sm:px-8">
            
            <!-- Brand Logo -->
            <a href="<?= url('admin/index.php') ?>" class="flex items-center gap-2 group">
                <span class="grid h-8 w-8 place-items-center rounded-full bg-[#193b37] font-serif text-lg text-[#faf9f5]">
                    B
                </span>
                <div>
                    <span class="block font-serif text-lg tracking-tight text-[#193b37] leading-4">benang rupa</span>
                    <span class="block text-[8px] font-bold uppercase tracking-[0.16em] text-[#6d817a]">dashboard</span>
                </div>
            </a>

            <!-- Admin Menu -->
            <nav class="hidden md:flex items-center gap-6 text-xs font-semibold">
                <a href="<?= url('admin/index.php') ?>" 
                   class="pb-1 border-b <?= (!isset($activeAdminNav) || $activeAdminNav === 'dashboard') ? 'border-[#193b37] text-[#193b37]' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Dashboard
                </a>
                <a href="<?= url('admin/products/index.php') ?>" 
                   class="pb-1 border-b <?= (isset($activeAdminNav) && $activeAdminNav === 'products') ? 'border-[#193b37] text-[#193b37]' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Koleksi Produk
                </a>
                <a href="<?= url('admin/product-orders/index.php') ?>" 
                   class="pb-1 border-b <?= (isset($activeAdminNav) && $activeAdminNav === 'product-orders') ? 'border-[#193b37] text-[#193b37]' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Pesanan Pakaian
                </a>
                <a href="<?= url('admin/service-orders/index.php') ?>" 
                   class="pb-1 border-b <?= (isset($activeAdminNav) && $activeAdminNav === 'service-orders') ? 'border-[#193b37] text-[#193b37]' : 'border-transparent text-[#61736d] hover:text-[#193b37]' ?>">
                    Permintaan Jahit
                </a>
            </nav>

            <!-- User Info & Actions -->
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
            </div>

        </div>
    </header>

    <!-- Admin Notification Flash Alerts -->
    <div class="mx-auto max-w-[1280px] w-full px-5 sm:px-8 mt-4">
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

    <!-- Main Content Area -->
    <main class="flex-grow">

