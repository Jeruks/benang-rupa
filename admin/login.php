<?php
/**
 * Halaman Login Pengelola / Admin
 * Benang Rupa - Pakaian & Jahit (Figma Clean Minimalism)
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';

// Jika sudah login, langsung ke dashboard
if (isAdminLoggedIn()) {
    redirect('admin/index.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Silakan masukkan username dan password.';
    } else {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $admin = $stmt->fetch();

        $passwordHash = $admin['password'] ?? $admin['password_hash'] ?? '';
        if ($admin && password_verify($password, $passwordHash)) {
            // Regenerasi session ID untuk mencegah session fixation attack
            session_regenerate_id(true);

            // Set session login
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id']        = $admin['id'];
            $_SESSION['admin_username']  = $admin['username'];
            $_SESSION['admin_name']      = $admin['full_name'];

            setFlash('success', "Selamat datang kembali, {$admin['full_name']}!");
            redirect('admin/index.php');
        } else {
            $error = 'Username atau kata sandi tidak cocok.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Pengelola — <?= APP_NAME ?></title>
    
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
<body class="min-h-screen bg-[#faf9f5] text-[#193b37] flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-sans antialiased">

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <!-- Logo -->
        <a href="<?= url('') ?>" class="inline-flex items-center gap-2 group mb-6">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-[#193b37] font-serif text-xl text-[#faf9f5]">
                B
            </span>
            <div class="text-left">
                <span class="block font-serif text-2xl tracking-tight text-[#193b37]">benang rupa</span>
                <span class="block text-[9px] font-bold uppercase tracking-[0.18em] text-[#6d817a]">panel pengelola</span>
            </div>
        </a>

        <h1 class="font-serif text-2xl text-[#193b37]">Masuk ke Panel Pengelola</h1>
        <p class="mt-2 text-xs text-[#61736d]">Kelola inventaris pakaian dan pesanan jasa jahit UMKM Anda</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md px-4 sm:px-0">
        <div class="border border-[#193b37]/15 bg-white p-8 sm:rounded-sm shadow-xs">
            
            <?php if (!empty($error)): ?>
                <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                    <span><?= sanitize($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= url('admin/login.php') ?>" class="space-y-5">
                <div>
                    <label for="username" class="block text-xs font-semibold text-[#193b37]">Username Pengelola</label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           value="<?= htmlspecialchars($username) ?>" 
                           required 
                           autofocus 
                           placeholder="Contoh: admin" 
                           class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]">
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-xs font-semibold text-[#193b37]">Kata Sandi</label>
                    </div>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="••••••••" 
                           class="mt-1.5 w-full border border-[#193b37]/20 bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-[#193b37]">
                </div>

                <button type="submit" 
                        class="w-full bg-[#193b37] py-3 text-center text-xs font-semibold text-white transition hover:bg-[#28554e]">
                    Masuk Sekarang →
                </button>
            </form>

            <div class="mt-6 border-t border-[#193b37]/10 pt-4 text-center">
                <a href="<?= url('') ?>" class="text-xs text-[#6d817a] hover:text-[#193b37] transition-colors">
                    ← Kembali ke Halaman Utama
                </a>
            </div>

        </div>

        <p class="mt-6 text-center text-[11px] text-[#6d817a]">
            Benang Rupa Studio &bull; Kajoran, Magelang
        </p>
    </div>

</body>
</html>
