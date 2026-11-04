<?php
/**
 * Fungsi Bantuan (Helper Functions)
 * Benang Rupa - Pakaian & Jahit
 */

require_once __DIR__ . '/../config/app.php';

/**
 * Membuat URL absolut untuk aset atau halaman aplikasi
 */
function url(string $path = ''): string {
    $path = ltrim($path, '/');
    return BASE_URL . ($path !== '' ? '/' . $path : '');
}

/**
 * Format angka menjadi format Rupiah Indonesia (contoh: Rp 150.000)
 */
function formatRupiah(float|int|string|null $amount): string {
    if ($amount === null || $amount === '') {
        return '-';
    }
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

/**
 * Sanitasi string input untuk mencegah XSS (Cross-Site Scripting)
 */
function sanitize(?string $data): string {
    if ($data === null) {
        return '';
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate nomor pesanan unik
 * Contoh output: ORD-20261023-9A2F atau SRV-20261023-K81M
 */
function generateOrderNumber(string $prefix = 'ORD'): string {
    $datePart = date('Ymd');
    $randomPart = strtoupper(substr(bin2hex(random_bytes(4)), 0, 4));
    return sprintf('%s-%s-%s', $prefix, $datePart, $randomPart);
}

/**
 * Mengarahkan halaman ke URL tujuan (Redirect)
 */
function redirect(string $path): void {
    if (!str_starts_with($path, 'http://') && !str_starts_with($path, 'https://')) {
        $path = url($path);
    }
    header('Location: ' . $path);
    exit;
}

/**
 * Menyimpan pesan flash (notifikasi sementara dalam session)
 */
function setFlash(string $key, string $message, string $type = 'info'): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type'    => $type
    ];
}

/**
 * Mengambil dan langsung menghapus pesan flash dari session
 */
function getFlash(string $key): ?array {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['flash'][$key])) {
        $flash = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $flash;
    }
    return null;
}

/**
 * Memeriksa ketersediaan pesan flash
 */
function hasFlash(string $key): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['flash'][$key]);
}

/**
 * Generate slug yang bersih dari string judul/nama
 */
function slugify(string $text): string {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'item-' . time() : $text;
}

/**
 * Kompres dan ubah ukuran gambar otomatis menggunakan PHP GD Library
 * Mengurangi ukuran file dari 5-10MB menjadi ~150-300KB dengan tetap menjaga ketajaman visual.
 *
 * @param string $sourcePath Path file gambar asli (tmp_name)
 * @param string $destinationPath Path tujuan penyimpanan file hasil kompresi
 * @param string $mimeType Tipe MIME gambar (image/jpeg, image/png, image/webp)
 * @param int $maxWidth Lebar maksimal gambar dalam piksel (default 1200px)
 * @param int $maxHeight Tinggi maksimal gambar dalam piksel (default 1600px)
 * @param int $quality Kualitas kompresi (1-100, default 82)
 * @return bool Berhasil atau gagal
 */
function compressAndResizeImage(
    string $sourcePath,
    string $destinationPath,
    string $mimeType,
    int $maxWidth = 1200,
    int $maxHeight = 1600,
    int $quality = 82
): bool {
    // 1. Inisialisasi resource GD berdasarkan format
    $sourceImage = match ($mimeType) {
        'image/jpeg' => @imagecreatefromjpeg($sourcePath),
        'image/png'  => @imagecreatefrompng($sourcePath),
        'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
        default      => false,
    };

    if (!$sourceImage) {
        return false;
    }

    // 2. Koreksi rotasi otomatis berdasarkan EXIF orientation (kamera HP/smartphone)
    if ($mimeType === 'image/jpeg' && function_exists('exif_read_data')) {
        $exif = @exif_read_data($sourcePath);
        if (!empty($exif['Orientation'])) {
            $sourceImage = match ((int)$exif['Orientation']) {
                3 => imagerotate($sourceImage, 180, 0),
                6 => imagerotate($sourceImage, -90, 0),
                8 => imagerotate($sourceImage, 90, 0),
                default => $sourceImage,
            };
        }
    }

    $origWidth  = imagesx($sourceImage);
    $origHeight = imagesy($sourceImage);

    // 3. Hitung dimensi baru proporsional (aspect ratio terjaga)
    $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight, 1.0);
    $newWidth  = (int)round($origWidth * $ratio);
    $newHeight = (int)round($origHeight * $ratio);

    // 4. Siapkan kanvas baru
    $targetImage = imagecreatetruecolor($newWidth, $newHeight);

    // 5. Preservasi transparansi untuk format PNG dan WebP
    if ($mimeType === 'image/png' || $mimeType === 'image/webp') {
        imagealphablending($targetImage, false);
        imagesavealpha($targetImage, true);
        $transparent = imagecolorallocatealpha($targetImage, 255, 255, 255, 127);
        imagefilledrectangle($targetImage, 0, 0, $newWidth, $newHeight, $transparent);
    }

    // 6. Resampling gambar berkualitas tinggi (bicubic smooth)
    imagecopyresampled(
        $targetImage,
        $sourceImage,
        0, 0, 0, 0,
        $newWidth,
        $newHeight,
        $origWidth,
        $origHeight
    );

    // 7. Simpan gambar terkompresi ke destinasi
    $saved = match ($mimeType) {
        'image/jpeg' => imagejpeg($targetImage, $destinationPath, $quality),
        'image/png'  => imagepng($targetImage, $destinationPath, (int)round(9 - ($quality * 9 / 100))),
        'image/webp' => function_exists('imagewebp') ? imagewebp($targetImage, $destinationPath, $quality) : false,
        default      => false,
    };

    // Bersihkan memory GD
    imagedestroy($sourceImage);
    imagedestroy($targetImage);

    return (bool)$saved;
}

/**
 * Upload file dengan validasi tipe MIME, ekstensi, batas ukuran, dan auto-compression
 *
 * @param array $file Variabel $_FILES['field_name']
 * @param string $targetDirectory Direktori penyimpanan fisik
 * @param array $allowedMimes Daftar MIME types yang diizinkan
 * @param int $maxSizeBytes Ukuran file maksimal awal sebelum dikompres (default 12MB)
 * @return array ['success' => bool, 'filename' => string|null, 'error' => string|null]
 */
function uploadFile(
    array $file,
    string $targetDirectory,
    array $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'],
    int $maxSizeBytes = 12582912 // 12MB (bisa menampung foto kamera HP resolusi tinggi)
): array {
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['success' => false, 'filename' => null, 'error' => 'Parameter upload tidak valid.'];
    }

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => false, 'filename' => null, 'error' => 'Tidak ada file yang diunggah.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => null, 'error' => 'Terjadi kesalahan saat upload file (Kode: ' . $file['error'] . ').'];
    }

    if ($file['size'] > $maxSizeBytes) {
        return ['success' => false, 'filename' => null, 'error' => 'Ukuran file melebihi batas maksimal server (' . round($maxSizeBytes / 1048576, 1) . 'MB).'];
    }

    // Validasi tipe MIME asli menggunakan FileInfo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    if (!in_array($mimeType, $allowedMimes, true)) {
        return ['success' => false, 'filename' => null, 'error' => 'Format file tidak diizinkan. Hanya menerima foto JPG, PNG, atau WEBP.'];
    }

    // Tentukan ekstensi yang aman
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $extension = $extensions[$mimeType] ?? 'jpg';

    // Buat nama file unik
    $newFileName = sprintf('%s_%s.%s', date('Ymd_His'), bin2hex(random_bytes(6)), $extension);

    // Buat direktori jika belum ada
    if (!is_dir($targetDirectory)) {
        mkdir($targetDirectory, 0755, true);
    }

    $destination = rtrim($targetDirectory, '/\\') . DIRECTORY_SEPARATOR . $newFileName;

    // Coba kompres dan resize otomatis menggunakan GD
    $compressed = compressAndResizeImage($file['tmp_name'], $destination, $mimeType);

    // Jika kompresi gagal (fallback standar)
    if (!$compressed) {
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['success' => false, 'filename' => null, 'error' => 'Gagal memindahkan file yang diunggah.'];
        }
    }

    return [
        'success'  => true, 
        'filename' => $newFileName, 
        'path'     => $newFileName, 
        'url'      => $newFileName, 
        'error'    => null
    ];
}

/**
 * Resolusi URL Gambar Cerdas (Mendukung URL Cloud CDN, Eksternal, maupun File Lokal)
 */
function getImageUrl(?string $image, string $type = 'products'): string {
    if (empty($image)) {
        // Fallback placeholder kain/fashion netral jika produk belum memiliki foto
        return 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=400&q=80';
    }
    // Jika sudah berupa URL eksternal / CDN cloud (http:// atau https://)
    if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
        return $image;
    }
    // Jika berupa nama file lokal
    return match($type) {
        'services'   => UPLOAD_URL_SERVICES . $image,
        'references' => UPLOAD_URL_REFERENCES . $image,
        default      => UPLOAD_URL_PRODUCTS . $image,
    };
}

/**
 * Upload Gambar Cerdas (Cloud ImgBB API dengan Auto-Fallback ke Penyimpanan Lokal)
 * Sangat hemat kuota disk & inodes saat di-hosting di InfinityFree.
 *
 * @param array $file Variabel $_FILES['field']
 * @param string $targetLocalDir Direktori tujuan jika disimpan lokal
 * @return array ['success' => bool, 'path' => string|null, 'url' => string|null, 'error' => string|null, 'is_cloud' => bool]
 */
function uploadImageSmart(array $file, string $targetLocalDir = UPLOAD_DIR_PRODUCTS): array {
    // 1. Jika tidak ada IMGBB_API_KEY, langsung simpan secara lokal
    if (!defined('IMGBB_API_KEY') || empty(IMGBB_API_KEY)) {
        $local = uploadFile($file, $targetLocalDir);
        return [
            'success'  => $local['success'],
            'path'     => $local['filename'],
            'url'      => $local['filename'],
            'filename' => $local['filename'],
            'error'    => $local['error'],
            'is_cloud' => false
        ];
    }

    // 2. Jika ada IMGBB_API_KEY, upload ke Cloud ImgBB
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => null, 'url' => null, 'filename' => null, 'error' => 'Gagal membaca file upload.', 'is_cloud' => false];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return ['success' => false, 'path' => null, 'url' => null, 'filename' => null, 'error' => 'Format file harus JPG, PNG, atau WEBP.', 'is_cloud' => false];
    }

    // Kompresi awal sebelum diunggah ke Cloud agar proses upload secepat kilat (<1 detik) & hemat kuota
    $tempCompressed = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'benang_opt_' . bin2hex(random_bytes(4)) . '.jpg';
    $isOptimized = compressAndResizeImage($file['tmp_name'], $tempCompressed, $mimeType, 1200, 1600, 82);
    $uploadPath = $isOptimized ? $tempCompressed : $file['tmp_name'];
    $uploadMime = $isOptimized ? 'image/jpeg' : $mimeType;

    $cFile = new CURLFile($uploadPath, $uploadMime, $file['name']);
    $postData = [
        'key'   => IMGBB_API_KEY,
        'image' => $cFile,
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => 'https://api.imgbb.com/1/upload',
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $postData,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($isOptimized && file_exists($tempCompressed)) {
        @unlink($tempCompressed);
    }

    if ($response && !$curlError) {
        $result = json_decode($response, true);
        if (!empty($result['success']) && !empty($result['data']['url'])) {
            return [
                'success'  => true,
                'path'     => $result['data']['url'], // Menyimpan direct link Cloud CDN
                'url'      => $result['data']['url'],
                'filename' => $result['data']['url'],
                'error'    => null,
                'is_cloud' => true
            ];
        }
    }

    // 3. Fallback: Jika koneksi API ImgBB gagal/offline, simpan ke lokal
    $local = uploadFile($file, $targetLocalDir);
    return [
        'success'  => $local['success'],
        'path'     => $local['filename'],
        'url'      => $local['filename'],
        'filename' => $local['filename'],
        'error'    => $local['error'],
        'is_cloud' => false
    ];
}

/**
 * Membuat tautan WhatsApp lengkap dengan nomor dan pesan yang di-encode
 */
function generateWhatsAppUrl(string $message, ?string $phone = null): string {
    $targetPhone = $phone ?: (defined('ADMIN_WHATSAPP') ? ADMIN_WHATSAPP : '6281234567890');
    // Normalisasi nomor telepon ke format internasional (misal 0812 -> 62812)
    $cleanPhone = preg_replace('/[^0-9]/', '', $targetPhone);
    if (str_starts_with($cleanPhone, '0')) {
        $cleanPhone = '62' . substr($cleanPhone, 1);
    }
    return 'https://api.whatsapp.com/send?phone=' . $cleanPhone . '&text=' . rawurlencode($message);
}

/**
 * Memeriksa apakah admin sedang login
 */
function isAdminLoggedIn(): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && !empty($_SESSION['admin_id']);
}

/**
 * Proteksi rute admin (wajib login & anti-browser-cache)
 */
function requireAdminAuth(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Cegah browser menyimpan cache halaman admin saat tombol Back ditekan setelah logout
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || empty($_SESSION['admin_id'])) {
        setFlash('warning', 'Akses dibatasi. Silakan login terlebih dahulu untuk masuk ke panel pengelola.');
        redirect('admin/login.php');
    }
}
