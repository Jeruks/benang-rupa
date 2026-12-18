<?php
/**
 * Fungsi Bantuan Global (MVC Core Helpers)
 * Benang Rupa - Pakaian & Jahit
 */

/**
 * Membuat URL absolut ke route aplikasi.
 */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return BASE_URL . ($path !== '' ? '/' . $path : '');
}

/**
 * Membuat URL absolut ke aset statis di public/assets/.
 */
function asset(string $path = ''): string
{
    return ASSETS_URL . ltrim($path, '/');
}

/**
 * Format angka menjadi Rupiah Indonesia.
 */
function formatRupiah(float|int|string|null $amount): string
{
    if ($amount === null || $amount === '') {
        return '-';
    }
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}

/**
 * Sanitasi output HTML untuk mencegah XSS.
 */
function sanitize(?string $data): string
{
    if ($data === null) {
        return '';
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate nomor pesanan unik (ORD-YYYYMMDD-XXXX atau SRV-YYYYMMDD-XXXX).
 */
function generateOrderNumber(string $prefix = 'ORD'): string
{
    $datePart   = date('Ymd');
    $randomPart = strtoupper(substr(bin2hex(random_bytes(4)), 0, 4));
    return sprintf('%s-%s-%s', $prefix, $datePart, $randomPart);
}

/**
 * Redirect ke route internal atau URL eksternal.
 */
function redirect(string $path): void
{
    if (!str_starts_with($path, 'http://') && !str_starts_with($path, 'https://')) {
        $path = url($path);
    }
    header('Location: ' . $path);
    exit;
}

/**
 * Menyimpan pesan flash sementara di session.
 */
function setFlash(string $key, string $message, ?string $type = null): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type'    => $type ?? $key,
    ];
}

/**
 * Mengambil dan menghapus pesan flash dari session.
 */
function getFlash(string $key): ?array
{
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
 * Memeriksa ketersediaan pesan flash.
 */
function hasFlash(string $key): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['flash'][$key]);
}

/**
 * Menghasilkan token CSRF per sesi dan menyimpannya jika belum ada.
 */
function csrfToken(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Menghasilkan hidden input field CSRF untuk disematkan pada form HTML.
 */
function csrfField(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Memvalidasi token CSRF pada request POST.
 */
function verifyCsrfToken(): bool
{
    $submitted = $_POST['_csrf_token'] ?? '';
    $stored    = $_SESSION['_csrf_token'] ?? '';
    return is_string($submitted) && $stored !== '' && hash_equals($stored, $submitted);
}

/**
 * Generate slug bersih dari judul/nama.
 */
function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'item-' . time() : $text;
}

/**
 * Kompres dan ubah ukuran gambar otomatis menggunakan PHP GD Library.
 */
function compressAndResizeImage(
    string $sourcePath,
    string $destinationPath,
    string $mimeType,
    int $maxWidth = 1200,
    int $maxHeight = 1600,
    int $quality = 82
): bool {
    $sourceImage = match ($mimeType) {
        'image/jpeg' => @imagecreatefromjpeg($sourcePath),
        'image/png'  => @imagecreatefrompng($sourcePath),
        'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
        default      => false,
    };

    if (!$sourceImage) {
        return false;
    }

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

    $ratio     = min($maxWidth / $origWidth, $maxHeight / $origHeight, 1.0);
    $newWidth  = (int)round($origWidth * $ratio);
    $newHeight = (int)round($origHeight * $ratio);

    $targetImage = imagecreatetruecolor($newWidth, $newHeight);

    if ($mimeType === 'image/png' || $mimeType === 'image/webp') {
        imagealphablending($targetImage, false);
        imagesavealpha($targetImage, true);
        $transparent = imagecolorallocatealpha($targetImage, 255, 255, 255, 127);
        imagefilledrectangle($targetImage, 0, 0, $newWidth, $newHeight, $transparent);
    }

    imagecopyresampled(
        $targetImage,
        $sourceImage,
        0, 0, 0, 0,
        $newWidth,
        $newHeight,
        $origWidth,
        $origHeight
    );

    $saved = match ($mimeType) {
        'image/jpeg' => imagejpeg($targetImage, $destinationPath, $quality),
        'image/png'  => imagepng($targetImage, $destinationPath, (int)round(9 - ($quality * 9 / 100))),
        'image/webp' => function_exists('imagewebp') ? imagewebp($targetImage, $destinationPath, $quality) : false,
        default      => false,
    };

    imagedestroy($sourceImage);
    imagedestroy($targetImage);

    return (bool)$saved;
}

/**
 * Upload file gambar ke direktori lokal dengan validasi MIME dan kompresi GD.
 */
function uploadFile(
    array $file,
    string $targetDirectory,
    array $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'],
    int $maxSizeBytes = 12582912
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
        return ['success' => false, 'filename' => null, 'error' => 'Ukuran file melebihi batas maksimal (' . round($maxSizeBytes / 1048576, 1) . 'MB).'];
    }

    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    if (!in_array($mimeType, $allowedMimes, true)) {
        return ['success' => false, 'filename' => null, 'error' => 'Format file tidak diizinkan. Hanya menerima JPG, PNG, atau WEBP.'];
    }

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $extension   = $extensions[$mimeType] ?? 'jpg';
    $newFileName = sprintf('%s_%s.%s', date('Ymd_His'), bin2hex(random_bytes(6)), $extension);

    if (!is_dir($targetDirectory)) {
        mkdir($targetDirectory, 0755, true);
    }

    $destination = rtrim($targetDirectory, '/\\') . DIRECTORY_SEPARATOR . $newFileName;
    $compressed  = compressAndResizeImage($file['tmp_name'], $destination, $mimeType);

    if (!$compressed && !move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'filename' => null, 'error' => 'Gagal memindahkan file yang diunggah.'];
    }

    return [
        'success'  => true,
        'filename' => $newFileName,
        'path'     => $newFileName,
        'url'      => $newFileName,
        'error'    => null,
    ];
}

/**
 * Upload gambar cerdas (ImgBB Cloud jika API Key tersedia, fallback otomatis ke lokal).
 */
function uploadImageSmart(array $file, string $targetLocalDir = UPLOAD_DIR_PRODUCTS): array
{
    if (!defined('IMGBB_API_KEY') || empty(IMGBB_API_KEY)) {
        $local = uploadFile($file, $targetLocalDir);
        return [
            'success'  => $local['success'],
            'path'     => $local['filename'],
            'url'      => $local['filename'],
            'filename' => $local['filename'],
            'error'    => $local['error'],
            'is_cloud' => false,
        ];
    }

    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => null, 'url' => null, 'filename' => null, 'error' => 'Gagal membaca file upload.', 'is_cloud' => false];
    }

    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return ['success' => false, 'path' => null, 'url' => null, 'filename' => null, 'error' => 'Format file harus JPG, PNG, atau WEBP.', 'is_cloud' => false];
    }

    $tempCompressed = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'benang_opt_' . bin2hex(random_bytes(4)) . '.jpg';
    $isOptimized    = compressAndResizeImage($file['tmp_name'], $tempCompressed, $mimeType, 1200, 1600, 82);
    $uploadPath     = $isOptimized ? $tempCompressed : $file['tmp_name'];
    $uploadMime     = $isOptimized ? 'image/jpeg' : $mimeType;

    $cFile = new CURLFile($uploadPath, $uploadMime, $file['name']);
    $ch    = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => 'https://api.imgbb.com/1/upload',
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => ['key' => IMGBB_API_KEY, 'image' => $cFile],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);

    $response  = curl_exec($ch);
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
                'path'     => $result['data']['url'],
                'url'      => $result['data']['url'],
                'filename' => $result['data']['url'],
                'error'    => null,
                'is_cloud' => true,
            ];
        }
    }

    $local = uploadFile($file, $targetLocalDir);
    return [
        'success'  => $local['success'],
        'path'     => $local['filename'],
        'url'      => $local['filename'],
        'filename' => $local['filename'],
        'error'    => $local['error'],
        'is_cloud' => false,
    ];
}

/**
 * Resolusi URL gambar (mendukung URL eksternal CDN maupun file lokal).
 */
function getImageUrl(?string $image, string $type = 'products'): string
{
    if (empty($image)) {
        return 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=400&q=80';
    }
    if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
        return $image;
    }
    return match ($type) {
        'services'   => UPLOAD_URL_SERVICES . $image,
        'references' => UPLOAD_URL_REFERENCES . $image,
        default      => UPLOAD_URL_PRODUCTS . $image,
    };
}

/**
 * Normalisasi nomor telepon ke format internasional (misal 0812 -> 62812).
 */
function normalizePhoneNumber(string $phone): string
{
    $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
    if (str_starts_with($cleanPhone, '0')) {
        $cleanPhone = '62' . substr($cleanPhone, 1);
    }
    return $cleanPhone;
}

/**
 * Membuat tautan WhatsApp lengkap dengan pesan yang di-encode.
 */
function generateWhatsAppUrl(string $message, ?string $phone = null): string
{
    $targetPhone = $phone ?: (defined('ADMIN_WHATSAPP') ? ADMIN_WHATSAPP : '6281234567890');
    $cleanPhone  = normalizePhoneNumber($targetPhone);
    return 'https://api.whatsapp.com/send?phone=' . $cleanPhone . '&text=' . rawurlencode($message);
}

/**
 * Memeriksa apakah admin sedang login.
 */
function isAdminLoggedIn(): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && !empty($_SESSION['admin_id']);
}

/**
 * Memaksa autentikasi admin & menonaktifkan cache browser pada rute admin.
 */
function requireAdminAuth(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Cache-Control: post-check=0, pre-check=0', false);
    header('Pragma: no-cache');

    if (!isAdminLoggedIn()) {
        setFlash('warning', 'Akses dibatasi. Silakan login terlebih dahulu untuk masuk ke panel pengelola.');
        redirect('admin/login');
    }
}
