<?php
/**
 * Database Seeder
 * Benang Rupa - Pakaian & Jahit
 * 
 * Script ini digunakan untuk mengisi data awal ke database umkm_jahit:
 * 1. Akun Admin default
 * 2. Kategori produk awal
 * 3. Layanan jasa jahit awal
 * 4. Contoh produk pakaian awal
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = getDbConnection();

echo "=== Memulai Inisialisasi Data Benang Rupa ===\n\n";

try {
    $pdo->beginTransaction();

    // 1. Seed Akun Admin
    $checkAdmin = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    if ($checkAdmin == 0) {
        $stmt = $pdo->prepare("INSERT INTO admins (username, password, full_name) VALUES (:username, :password, :full_name)");
        $stmt->execute([
            ':username'  => 'admin',
            ':password'  => password_hash('admin123', PASSWORD_DEFAULT),
            ':full_name' => 'Administrator Benang Rupa',
        ]);
        echo "[OK] Akun Admin dibuat: username = 'admin' | password = 'admin123'\n";
    } else {
        echo "[SKIP] Akun Admin sudah ada di database.\n";
    }

    // 2. Seed Kategori Produk
    $categories = [
        [
            'name'        => 'Atasan & Kemeja',
            'slug'        => 'atasan-kemeja',
            'description' => 'Koleksi kemeja katun rami, linen sejuk, dan atasan santai harian.'
        ],
        [
            'name'        => 'Bawahan & Celana',
            'slug'        => 'bawahan-celana',
            'description' => 'Celana kulot santai, celana panjang berpinggang karet, dan rok midi.'
        ],
        [
            'name'        => 'Outerwear & Rompi',
            'slug'        => 'outerwear-rompi',
            'description' => 'Rompi vest kanvas, luaran kimono ringan, dan jaket santai earth-tone.'
        ],
        [
            'name'        => 'Dress & Terusan',
            'slug'        => 'dress-terusan',
            'description' => 'Gaun terusan katun midi siluet A-line yang nyaman untuk bergerak.'
        ],
    ];

    $categoryMap = [];
    foreach ($categories as $cat) {
        $check = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
        $check->execute([$cat['slug']]);
        $existingId = $check->fetchColumn();

        if (!$existingId) {
            $ins = $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
            $ins->execute([$cat['name'], $cat['slug'], $cat['description']]);
            $categoryMap[$cat['slug']] = (int)$pdo->lastInsertId();
            echo "[OK] Kategori ditambahkan: {$cat['name']}\n";
        } else {
            $categoryMap[$cat['slug']] = (int)$existingId;
            echo "[SKIP] Kategori sudah ada: {$cat['name']}\n";
        }
    }

    // 3. Seed Layanan Jasa Jahit
    $services = [
        [
            'name'        => 'Potong Pakaian',
            'slug'        => 'potong-pakaian',
            'description' => 'Layanan pemotongan dan kelim rapi untuk panjang celana, rok, gamis, maupun lengan baju agar pas dengan postur tubuh Anda.',
            'image'       => null,
        ],
        [
            'name'        => 'Jahit Custom',
            'slug'        => 'jahit-custom',
            'description' => 'Pembuatan pakaian baru dari awal sesuai dengan model referensi, bahan kesukaan, dan ukuran badan pribadi Anda.',
            'image'       => null,
        ],
        [
            'name'        => 'Perbaikan Pakaian',
            'slug'        => 'perbaikan-pakaian',
            'description' => 'Perbaikan resleting macet atau rusak, sambungan jahitan lepas, kancing tanggal, maupun tambal sobekan kain.',
            'image'       => null,
        ],
        [
            'name'        => 'Permak Ukuran',
            'slug'        => 'permak-ukuran',
            'description' => 'Penyesuaian lingkar pinggang, lingkar dada, lebar bahu, atau siluet baju agar kembali proporsional saat dikenakan.',
            'image'       => null,
        ],
    ];

    foreach ($services as $srv) {
        $check = $pdo->prepare("SELECT id FROM services WHERE slug = ?");
        $check->execute([$srv['slug']]);
        if (!$check->fetchColumn()) {
            $ins = $pdo->prepare("INSERT INTO services (name, slug, description, image, is_active) VALUES (?, ?, ?, ?, 1)");
            $ins->execute([$srv['name'], $srv['slug'], $srv['description'], $srv['image']]);
            echo "[OK] Jasa ditambahkan: {$srv['name']}\n";
        } else {
            echo "[SKIP] Jasa sudah ada: {$srv['name']}\n";
        }
    }

    // 4. Seed Produk Pakaian Terkurasi (Exact Figma Design System)
    $products = [
        [
            'category_slug' => 'atasan-kemeja',
            'name'          => 'Kemeja Linen Aruna',
            'slug'          => 'kemeja-linen-aruna',
            'description'   => 'Kemeja berpotongan santai dengan bahan 100% serat linen sejuk, cocok dipadupadankan untuk aktivitas kasual maupun semi-formal sehari-hari.',
            'price'         => 189000,
            'stock'         => 15,
            'image'         => 'https://images.unsplash.com/photo-1596755389378-c31d21fd1273?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'category_slug' => 'outerwear-rompi',
            'name'          => 'Outer Katun Senja',
            'slug'          => 'outer-katun-senja',
            'description'   => 'Outer katun tenun ringan berpotongan rileks yang memberi kenyamanan ekstra saat berkegiatan di dalam maupun luar ruangan.',
            'price'         => 225000,
            'stock'         => 8,
            'image'         => 'https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'category_slug' => 'bawahan-celana',
            'name'          => 'Celana Pleats Sora',
            'slug'          => 'celana-pleats-sora',
            'description'   => 'Celana panjang berpinggang elastis dengan detail lipit halus (pleats) yang fleksibel mengikuti setiap gerak langkah Anda.',
            'price'         => 209000,
            'stock'         => 12,
            'image'         => 'https://images.unsplash.com/photo-1509551388413-e18d0ac5d495?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'category_slug' => 'atasan-kemeja',
            'name'          => 'Blus Viscose Lembayung',
            'slug'          => 'blus-viscose-lembayung',
            'description'   => 'Blus santai dari kain viscose rayon bertekstur jatuh lembut dengan siluet anggun dan bernapas nyaman di iklim tropis.',
            'price'         => 175000,
            'stock'         => 14,
            'image'         => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'category_slug' => 'bawahan-celana',
            'name'          => 'Rok Midi Nara',
            'slug'          => 'rok-midi-nara',
            'description'   => 'Rok midi siluet A-line berpinggang karet fleksibel dengan saku samping fungsional untuk menyimpan barang-barang penting harian.',
            'price'         => 195000,
            'stock'         => 10,
            'image'         => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'category_slug' => 'dress-terusan',
            'name'          => 'Dress Katun Pagi',
            'slug'          => 'dress-katun-pagi',
            'description'   => 'Gaun terusan katun midi dengan potongan leluasa dan garis leher sederhana yang siap menemani awal hari dengan kesegaran alami.',
            'price'         => 249000,
            'stock'         => 7,
            'image'         => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=900&q=85',
        ],
    ];

    foreach ($products as $prod) {
        $check = $pdo->prepare("SELECT id FROM products WHERE slug = ?");
        $check->execute([$prod['slug']]);
        if (!$check->fetchColumn()) {
            $catId = $categoryMap[$prod['category_slug']] ?? null;
            $ins = $pdo->prepare("INSERT INTO products (category_id, name, slug, description, price, stock, image, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
            $ins->execute([
                $catId,
                $prod['name'],
                $prod['slug'],
                $prod['description'],
                $prod['price'],
                $prod['stock'],
                $prod['image']
            ]);
            echo "[OK] Produk ditambahkan: {$prod['name']}\n";
        } else {
            echo "[SKIP] Produk sudah ada: {$prod['name']}\n";
        }
    }

    $pdo->commit();
    echo "\n=== Inisialisasi Data Selesai dengan Sukses! ===\n";

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "[ERROR] Terjadi kesalahan: " . $e->getMessage() . "\n";
}
