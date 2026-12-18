<?php
/**
 * Konfigurasi Utama Aplikasi (MVC Version)
 * Benang Rupa - Pakaian & Jahit
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Identitas Aplikasi
define('APP_NAME', 'Benang Rupa');
define('APP_TAGLINE', 'Pakaian & Jahit');
define('APP_CITY', 'Magelang');

// Nomor WhatsApp Admin UMKM (format internasional tanpa +)
define('ADMIN_WHATSAPP', '628895639221');

// Deteksi Base Path & Base URL secara dinamis (mendukung subfolder XAMPP, /public, maupun root domain)
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$scriptDir  = rtrim(dirname($scriptName), '/');
$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (str_ends_with($scriptDir, '/public')) {
    $parentDir = substr($scriptDir, 0, -7); // hapus suffix '/public'
    if ($requestUri === $scriptDir || str_starts_with($requestUri, $scriptDir . '/')) {
        $basePath = $scriptDir;
    } else {
        $basePath = $parentDir;
    }
} else {
    $basePath = $scriptDir;
}

define('BASE_PATH', $basePath === '' ? '' : '/' . ltrim($basePath, '/'));

$isHttps  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? null) == 443);
$protocol = $isHttps ? 'https://' : 'http://';
$httpHost = $_SERVER['HTTP_HOST'] ?? 'localhost';

define('BASE_URL', rtrim($protocol . $httpHost . BASE_PATH, '/'));

// Path Direktori Fisik
define('DIR_ROOT', dirname(__DIR__));
define('DIR_APP', DIR_ROOT . '/app');
define('DIR_VIEWS', DIR_APP . '/Views');
define('DIR_PUBLIC', DIR_ROOT . '/public');

// Path Direktori Upload Fisik (mandiri di dalam versi-mvc/public/assets/uploads)
define('UPLOADS_DIR', DIR_PUBLIC . '/assets/uploads');
define('UPLOAD_DIR_PRODUCTS', UPLOADS_DIR . '/products/');
define('UPLOAD_DIR_SERVICES', UPLOADS_DIR . '/services/');
define('UPLOAD_DIR_REFERENCES', UPLOADS_DIR . '/references/');

// URL Direktori Upload & Assets
define('ASSETS_URL', BASE_URL . '/assets/');
define('UPLOAD_URL_PRODUCTS', ASSETS_URL . 'uploads/products/');
define('UPLOAD_URL_SERVICES', ASSETS_URL . 'uploads/services/');
define('UPLOAD_URL_REFERENCES', ASSETS_URL . 'uploads/references/');

// Konfigurasi Cloud Image Hosting (ImgBB API) - opsional
define('IMGBB_API_KEY', '');

// Pengaturan Zona Waktu
date_default_timezone_set('Asia/Jakarta');
