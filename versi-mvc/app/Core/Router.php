<?php
/**
 * Router (MVC Core)
 * Memetakan HTTP Method + Path URL (termasuk parameter dinamis {id}) ke Controller@method.
 */

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $pattern, string $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, string $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    private function addRoute(string $method, string $pattern, string $handler): void
    {
        $normalized = '/' . trim($pattern, '/');
        if ($normalized !== '/') {
            $normalized = rtrim($normalized, '/');
        }

        // Ubah pola {param} menjadi regex named capture group
        $regex = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $normalized);
        $regex = '#^' . $regex . '$#';

        $this->routes[] = [
            'method'  => strtoupper($method),
            'regex'   => $regex,
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $requestUri): void
    {
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';

        // Hapus BASE_PATH dari URI untuk mendapatkan rute relatif aplikasi
        if (BASE_PATH !== '' && str_starts_with($path, BASE_PATH)) {
            $path = substr($path, strlen(BASE_PATH));
        }

        $path = '/' . trim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['regex'], $path, $matches)) {
                [$controllerName, $action] = explode('@', $route['handler'], 2);
                $controllerClass = 'App\\Controllers\\' . $controllerName;

                if (!class_exists($controllerClass)) {
                    $this->renderNotFound();
                    return;
                }

                $controller = new $controllerClass();
                if (!method_exists($controller, $action)) {
                    $this->renderNotFound();
                    return;
                }

                // Ambil hanya named parameters dari regex match
                $params = array_filter(
                    $matches,
                    static fn($key) => !is_int($key),
                    ARRAY_FILTER_USE_KEY
                );

                call_user_func_array([$controller, $action], array_values($params));
                return;
            }
        }

        $this->renderNotFound();
    }

    private function renderNotFound(): void
    {
        http_response_code(404);
        $notFoundView = DIR_VIEWS . '/errors/404.php';
        $layoutFile   = DIR_VIEWS . '/layouts/main.php';

        if (file_exists($notFoundView) && file_exists($layoutFile)) {
            $pageTitle = 'Halaman Tidak Ditemukan';
            ob_start();
            require $notFoundView;
            $content = ob_get_clean();
            require $layoutFile;
            return;
        }

        echo '404 — Halaman tidak ditemukan.';
    }
}
