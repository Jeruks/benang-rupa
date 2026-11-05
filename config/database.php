<?php
/**
 * Koneksi Database menggunakan PDO
 * Benang Rupa - Pakaian & Jahit
 */

// Deteksi Environment: Lokal vs Hosting Online
$httpHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
$isLocalEnv = in_array($httpHost, ['localhost', '127.0.0.1', '::1'])
    || str_ends_with($httpHost, '.test')
    || str_ends_with($httpHost, '.local');

if ($isLocalEnv) {
    // 1. Konfigurasi Database Lokal (Laragon / XAMPP)
    define('DB_HOST', '127.0.0.1');
    define('DB_PORT', '3306');
    define('DB_NAME', 'umkm_jahit');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_CHARSET', 'utf8mb4');
} else {
    // 2. Konfigurasi Database Hosting Online (InfinityFree / cPanel)
    // Sesuaikan parameter di bawah ini dari menu "MySQL Databases" di vPanel InfinityFree Anda:
    define('DB_HOST', getenv('DB_HOST') ?: 'sqlXXX.infinityfree.com'); // Contoh: sql105.infinityfree.com
    define('DB_PORT', getenv('DB_PORT') ?: '3306');
    define('DB_NAME', getenv('DB_NAME') ?: 'if0_xxxxxxx_umkm_jahit');  // Nama database lengkap dari vPanel
    define('DB_USER', getenv('DB_USER') ?: 'if0_xxxxxxx');             // Username MySQL dari vPanel
    define('DB_PASS', getenv('DB_PASS') ?: 'PASSWORD_VPANEL_ANDA');    // Password akun vPanel
    define('DB_CHARSET', 'utf8mb4');
}

/**
 * Mendapatkan koneksi singleton PDO ke database
 * 
 * @return PDO
 */
function getDbConnection(): PDO {
    static $pdo = null;
    
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Tampilkan pesan error ramah jika dalam pengembangan lokal
            die('Gagal terhubung ke database: ' . htmlspecialchars($e->getMessage()));
        }
    }

    return $pdo;
}
