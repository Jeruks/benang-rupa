<?php
/**
 * Base Controller (MVC Core)
 * Menyediakan helper render view (dengan layout), proteksi auth/CSRF, dan redirect.
 */

namespace App\Core;

abstract class Controller
{
    /**
     * Render file view dengan membungkusnya ke dalam layout (jika $layout diisi).
     */
    protected function render(string $viewPath, array $data = [], ?string $layout = 'layouts/main'): void
    {
        $viewFile = DIR_VIEWS . '/' . ltrim($viewPath, '/') . '.php';
        if (!file_exists($viewFile)) {
            throw new \RuntimeException("View tidak ditemukan: {$viewPath}");
        }

        // Ekstrak data agar langsung dapat diakses sebagai variabel di view & layout
        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout !== null) {
            $layoutFile = DIR_VIEWS . '/' . ltrim($layout, '/') . '.php';
            if (!file_exists($layoutFile)) {
                throw new \RuntimeException("Layout tidak ditemukan: {$layout}");
            }
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Pastikan request berasal dari admin yang terautentikasi.
     */
    protected function requireAdmin(): void
    {
        requireAdminAuth();
    }

    /**
     * Validasi token CSRF pada request POST; hentikan eksekusi jika tidak valid.
     */
    protected function guardCsrf(string $fallbackRoute = ''): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verifyCsrfToken()) {
            setFlash('error', 'Sesi formulir tidak valid atau kedaluwarsa. Silakan ulangi kembali.');
            redirect($fallbackRoute);
        }
    }
}
