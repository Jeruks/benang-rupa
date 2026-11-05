<?php
/**
 * Konfigurasi Utama Aplikasi
 * Benang Rupa - Pakaian & Jahit
 */

// Pastikan session sudah aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi Aplikasi Umum
define('APP_NAME', 'Benang Rupa');
define('APP_TAGLINE', 'Pakaian & Jahit');
define('APP_CITY', 'Magelang');

// Deteksi Otomatis Base URL (Lokal Laragon vs Hosting Online)
$httpHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
$isLocalEnv = in_array($httpHost, ['localhost', '127.0.0.1', '::1'])
    || str_ends_with($httpHost, '.test')
    || str_ends_with($httpHost, '.local');

if ($isLocalEnv) {
    define('BASE_URL', 'http://localhost/benang-rupa');
} else {
    // Pada InfinityFree / hosting, aplikasi umumnya berada langsung di root domain
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    define('BASE_URL', rtrim($protocol . $httpHost, '/'));
}

// Nomor WhatsApp Admin UMKM (format internasional tanpa tanda +, contoh 628xxxxxxxx)
define('ADMIN_WHATSAPP', '628895639221');

// Path Direktori Upload
define('DIR_ROOT', dirname(__DIR__));
define('UPLOADS_DIR', DIR_ROOT . '/assets/uploads');
define('UPLOAD_DIR_PRODUCTS', DIR_ROOT . '/assets/uploads/products/');
define('UPLOAD_DIR_SERVICES', DIR_ROOT . '/assets/uploads/services/');
define('UPLOAD_DIR_REFERENCES', DIR_ROOT . '/assets/uploads/references/');

// URL Direktori Upload (untuk pemanggilan file di HTML)
define('UPLOAD_URL_PRODUCTS', BASE_URL . '/assets/uploads/products/');
define('UPLOAD_URL_SERVICES', BASE_URL . '/assets/uploads/services/');
define('UPLOAD_URL_REFERENCES', BASE_URL . '/assets/uploads/references/');

// Konfigurasi Cloud Image Hosting (ImgBB API)
// Dapatkan API Key gratis di https://api.imgbb.com/ (jika kosong, sistem otomatis fallback simpan lokal)
define('IMGBB_API_KEY', '');

// Pengaturan Zona Waktu
date_default_timezone_set('Asia/Jakarta');
