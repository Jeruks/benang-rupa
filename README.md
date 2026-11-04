# Benang Rupa - Pakaian & Jasa Jahit 🧵✨

> **Platform Web Terintegrasi UMKM Pakaian Siap Pakai & Layanan Jahit Custom**  
> Lokasi Usaha: Kajoran, Magelang, Jawa Tengah  
> Proyek Akademik: Pemrograman Web Lanjut (PWL)

---

## 📖 Tentang Proyek

**Benang Rupa** adalah aplikasi berbasis web yang dirancang khusus untuk mendigitalisasi operasional usaha mikro kecil dan menengah (UMKM) busana rumahan dan jasa jahit di Kajoran, Magelang. Aplikasi ini memadukan **katalog e-commerce pakaian siap pakai** bernuansa *earth-tone* dengan **sistem pemesanan jasa jahit custom** interaktif serta **live tracking** pesanan.

Sistem ini dibangun dengan arsitektur **PHP Native berorientasi objek (PDO Singleton)** yang aman, terstruktur, ringan, dan siap di-deploy ke layanan hosting (seperti InfinityFree, cPanel, atau VPS).

---

## 🌟 Fitur Utama

### 🛍️ Katalog Produk & Toko Online
- **Pencarian Instan (Live Filter)**: Mencari pakaian berdasarkan nama secara langsung tanpa reload halaman.
- **Filter Kategori Dinamis**: Mengambil kategori langsung dari database (Semua, Atasan & Kemeja, Bawahan & Celana, Outerwear, Dress).
- **Pengurutan Fleksibel**: Pilihan urutan produk Terbaru, Harga Terendah, dan Harga Tertinggi.
- **Detail Produk**: Foto resolusi tinggi, ketersediaan stok, deskripsi material, serta integrasi tombol *"Beli Cepat via WhatsApp"*.
- **Keranjang Belanja (Shopping Cart)**: Multi-item cart berbasis PHP Session dengan pengaturan kuantitas barang secara dinamis.
- **Checkout Otomatis**: Form pemesanan dengan pencatatan transaksi atomik ke database MySQL dan generate pesan WhatsApp terstruktur.

### ✂️ Layanan Jasa Jahit Custom & Permak
- **4 Pilihan Layanan Utama**:
  1. *Potong Pakaian* (pemendekan celana, gamis, rok dengan input centimeter)
  2. *Jahit Custom* (pembuatan baju baru dari nol dengan pilihan bahan, ukuran badan, model)
  3. *Perbaikan Pakaian* (ganti resleting, jahit sobek, pasang kancing)
  4. *Permak Ukuran* (mengecilkan/membesarkan pinggang, pundak, lengan)
- **Formulir Dinamis (Model EAV - Entity Attribute Value)**: Form berubah otomatis sesuai jenis jasa yang dipilih.
- **Unggah Referensi Foto**: Pelanggan dapat melampirkan foto model/baju yang ingin dijahit atau diperbaiki.

### 🔍 Pelacak Status Pesanan (Live Tracking)
- Cek progress pengerjaan kapan saja menggunakan kode unik pesanan (`ORD-...` untuk produk atau `SRV-...` untuk jasa).
- Visual stepper interaktif 4 tahap (Menunggu Konfirmasi ➔ Disetujui / Penawaran Biaya ➔ Proses Jahit / Kemas ➔ Selesai).

### 🔐 Panel Pengelola (Admin Dashboard)
- **Keamanan Berlapis**:
  - Autentikasi dengan enkripsi password `password_hash()` (Bcrypt).
  - Proteksi *Session Fixation* via `session_regenerate_id(true)`.
  - Proteksi *Anti-Browser-Cache* pada rute admin.
  - Modal konfirmasi interaktif untuk aksi sensitif (Hapus & Logout).
- **Statistik & Metrik**: Menampilkan ringkasan produk aktif, antrean pesanan produk, dan permintaan jasa jahit.
- **CRUD Produk**: Tambah, edit, dan hapus produk.
- **Auto-Kompresi Gambar (PHP GD)**: Foto kamera HP berukuran besar (hingga 12MB) otomatis di-resize (maks. 1200x1600px) dan dikompres ke kualitas visual optimal (~150-250KB) dengan perbaikan rotasi EXIF otomatis.
- **Manajemen Pesanan Produk & Jasa**: Verifikasi pembayaran, input penawaran harga jasa (*quote*), update status pengerjaan, dan tombol chat WhatsApp langsung ke pelanggan.

---

## 🛠️ Tech Stack & Desain

- **Backend**: PHP 8.x Native (PDO Singleton, Prepared Statements, Strict Data Sanitization)
- **Database**: MySQL 8.x (8 Tabel Relasional dengan Foreign Keys, Cascade, & Check Constraints)
- **Frontend / Styling**: Tailwind CSS, Font Awesome 6
- **Tipografi**: Google Fonts (*DM Sans* & *Libre Baskerville*)
- **Desain UI/UX**: Presisi mengikuti rancangan Figma Make App (*Natural Atelier Palette*: `#193b37`, `#faf9f5`, `#61736d`, `#e1ebe5`)

---

## 🚀 Panduan Instalasi Lokal (Laragon / XAMPP)

### 1. Clone Repository
Pastikan git sudah terinstall di komputer kamu, lalu jalankan di terminal:
```bash
cd C:/laragon/www/
# atau di XAMPP: cd C:/xampp/htdocs/

git clone https://github.com/<username-kamu>/benang-rupa.git
cd benang-rupa
```

### 2. Konfigurasi Database
1. Buka **Laragon** atau **XAMPP**, pastikan service **Apache** dan **MySQL** aktif.
2. Buka phpMyAdmin di browser: `http://localhost/phpmyadmin/`.
3. Buat database baru dengan nama:
   ```sql
   umkm_jahit
   ```
4. Pilih database `umkm_jahit`, lalu buka menu **Import**, pilih file **`database.sql`** yang ada di folder proyek, kemudian klik **Import**.

### 3. Penyesuaian Konfigurasi (Opsional)
- Jika port atau password database lokal kamu berbeda, sesuaikan di file `config/database.php`:
  ```php
  define('DB_HOST', '127.0.0.1');
  define('DB_PORT', '3306');
  define('DB_NAME', 'umkm_jahit');
  define('DB_USER', 'root');
  define('DB_PASS', '');
  ```
- Nomor WhatsApp admin dan URL dasar dapat diatur di `config/app.php`:
  ```php
  define('BASE_URL', 'http://localhost/benang-rupa');
  define('ADMIN_WHATSAPP', '628895639221');
  ```

### 4. Jalankan Aplikasi
Buka web browser favorit kamu dan akses:
- **Halaman Utama (Katalog & Pelanggan)**:  
  👉 `http://localhost/benang-rupa/`
- **Panel Admin**:  
  👉 `http://localhost/benang-rupa/admin/login.php`

---

## 🔑 Kredensial Akun Administrator

| Data | Nilai Default |
| :--- | :--- |
| **URL Login** | `http://localhost/benang-rupa/admin/login.php` |
| **Username** | `admin` |
| **Password** | `admin123` |

---

## 📁 Struktur Direktori

```text
benang-rupa/
├── admin/                  # Panel Admin (Auth, Dashboard, CRUD Produk, Pesanan)
│   ├── includes/           # Header, Footer, & Navbar Admin
│   ├── products/           # Manajemen CRUD Produk (List, Create, Edit, Delete)
│   ├── product-orders/     # Manajemen Pesanan Produk Siap Pakai
│   ├── service-orders/     # Manajemen Order Jasa Jahit & Custom
│   ├── index.php           # Dashboard Utama Admin
│   ├── login.php           # Halaman Login Admin
│   └── logout.php          # Proses Logout & Penghancuran Session
├── assets/                 # Berkas Statis
│   ├── images/             # Gambar Aset UI (Hero banner, logo)
│   └── uploads/            # Direktori Upload (Produk, Jasa, Referensi)
├── config/                 # Berkas Konfigurasi
│   ├── app.php             # Konfigurasi Aplikasi & Path URL
│   └── database.php        # Konfigurasi PDO Singleton MySQL
├── includes/               # Komponen Publik & Helper
│   ├── header.php          # Header & Navigasi Publik
│   ├── footer.php          # Footer & Info Kontak UMKM
│   └── helpers.php         # Fungsi Helper, GD Compression, Sanitasi, WhatsApp
├── database.sql            # Dump Database Lengkap (Skema + Data Awal)
├── database_seed.php       # Script Seeder PHP (Alternatif import SQL)
├── index.php               # Halaman Beranda (Hero, Cerita, Layanan, Highlight)
├── products.php            # Katalog Pakaian Lengkap (Filter & Pencarian)
├── product-detail.php      # Detail Produk Satuan
├── cart.php                # Keranjang Belanja Pelanggan
├── checkout.php            # Checkout & Konfirmasi Pemesanan
├── order-success.php       # Halaman Sukses & Tautan WhatsApp
├── services.php            # Formulir Pemesanan Jasa Jahit Custom (EAV)
├── track.php               # Pelacakan Status Pesanan Realtime
└── README.md               # Dokumentasi Proyek
```

---

## 👥 Pengembang

- **Nama**: Jeruks / Ahsan Adi
- **Mata Kuliah**: Pemrograman Web Lanjut (PWL)
- **Tahun**: 2026

