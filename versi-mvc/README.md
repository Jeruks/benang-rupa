# Benang Rupa — Versi MVC (PHP Native)

Implementasi arsitektur **Model–View–Controller (MVC)** dari sistem **Benang Rupa - Pakaian & Jahit** di dalam folder terpisah (`versi-mvc/`), tanpa mengubah versi asli di direktori root.

## Struktur Direktori

```text
versi-mvc/
├── .htaccess                        # Meneruskan request root versi-mvc/ ke public/
├── config/
│   ├── app.php                      # Base URL dinamis, konstanta aplikasi, path upload
│   └── database.php                 # Koneksi PDO Singleton (database: umkm_jahit)
├── app/
│   ├── Core/
│   │   ├── Router.php               # Pemetaan HTTP Method + URL ({id}) ke Controller@method
│   │   ├── Controller.php           # Base Controller (render layout/view, auth & CSRF guard)
│   │   ├── Model.php                # Base Model (akses koneksi PDO)
│   │   └── Helpers.php              # Sanitasi, format Rupiah, CSRF, GD image compression, WA URL
│   ├── Models/
│   │   ├── Admin.php                # Query tabel admins
│   │   ├── Category.php             # Query tabel categories
│   │   ├── Product.php              # Query & CRUD tabel products
│   │   ├── ProductOrder.php         # Transaksi atomik product_orders & product_order_items
│   │   ├── Service.php              # Query tabel services
│   │   └── ServiceOrder.php         # Transaksi service_orders & EAV service_order_details
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   ├── ServiceController.php
│   │   ├── TrackController.php
│   │   └── Admin/
│   │       ├── AuthController.php
│   │       ├── DashboardController.php
│   │       ├── ProductController.php
│   │       ├── ProductOrderController.php
│   │       └── ServiceOrderController.php
│   └── Views/
│       ├── layouts/                 # main.php (Publik) & admin.php (Admin)
│       ├── errors/                  # 404.php
│       ├── home/
│       ├── products/
│       ├── cart/
│       ├── checkout/
│       ├── services/
│       ├── track/
│       └── admin/
└── public/
    ├── .htaccess                    # Rewrite route non-file ke index.php
    ├── index.php                    # Front Controller & daftar seluruh route
    └── assets/                      # Gambar & direktori upload mandiri
```

## Cara Mengakses (XAMPP Lokal)

1. Pastikan Apache & MySQL aktif dan database `umkm_jahit` sudah terisi dari `../database.sql`.
2. Buka browser ke:
   - **Halaman Publik**: `http://localhost/benang-rupa/versi-mvc/`
   - **Panel Pengelola**: `http://localhost/benang-rupa/versi-mvc/admin/login` (`admin` / `admin123`)

## Daftar Route Utama

| Method | URL | Controller & Method |
| :--- | :--- | :--- |
| `GET` | `/` | `HomeController@index` |
| `GET` | `/products` | `ProductController@index` |
| `GET` | `/products/{id}` | `ProductController@detail` |
| `GET` | `/cart` | `CartController@index` |
| `POST` | `/cart/add`, `/cart/update`, `/cart/remove/{id}`, `/cart/clear` | `CartController` |
| `GET` / `POST` | `/checkout` | `CheckoutController@index` / `process` |
| `GET` | `/order-success` | `CheckoutController@success` |
| `GET` / `POST` | `/services` | `ServiceController@index` / `store` |
| `GET` | `/track` | `TrackController@index` |
| `GET` / `POST` | `/admin/login` | `Admin\AuthController@showLogin` / `login` |
| `GET` | `/admin/logout` | `Admin\AuthController@logout` |
| `GET` | `/admin` | `Admin\DashboardController@index` |
| `GET` / `POST` | `/admin/products`, `/create`, `/edit/{id}`, `/delete/{id}` | `Admin\ProductController` |
| `GET` / `POST` | `/admin/product-orders`, `/{id}` | `Admin\ProductOrderController` |
| `GET` / `POST` | `/admin/service-orders`, `/{id}` | `Admin\ServiceOrderController` |
