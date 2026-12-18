<?php
/**
 * Admin\ProductController
 * Mengelola CRUD koleksi produk pakaian di panel pengelola.
 */

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    private function extractAndValidateForm(array $post): array
    {
        $formData = [
            'category_id' => trim($post['category_id'] ?? ''),
            'name'        => trim($post['name'] ?? ''),
            'description' => trim($post['description'] ?? ''),
            'price'       => trim($post['price'] ?? ''),
            'stock'       => trim($post['stock'] ?? '0'),
            'is_active'   => isset($post['is_active']) ? 1 : 0,
        ];

        $errors = [];
        if ($formData['name'] === '') {
            $errors['name'] = 'Nama produk wajib diisi.';
        }
        if ($formData['price'] === '' || !is_numeric($formData['price']) || (float)$formData['price'] < 0) {
            $errors['price'] = 'Harga harus berupa angka valid.';
        }
        if (!is_numeric($formData['stock']) || (int)$formData['stock'] < 0) {
            $errors['stock'] = 'Stok harus berupa angka valid.';
        }

        return [$formData, $errors];
    }

    private function handleProductImage(?string $fallbackImage = null): array
    {
        $imageUrl = $fallbackImage;
        $error    = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadRes = uploadImageSmart($_FILES['image'], UPLOAD_DIR_PRODUCTS);
            if ($uploadRes['success']) {
                $imageUrl = $uploadRes['url'] ?? $uploadRes['path'] ?? $uploadRes['filename'] ?? $fallbackImage;
            } else {
                $error = $uploadRes['error'];
            }
        }

        return [$imageUrl, $error];
    }

    public function index(): void
    {
        $this->requireAdmin();

        $productModel = new Product();
        $products     = $productModel->getAllWithCategory();

        $this->render('admin/products/index', [
            'pageTitle'      => 'Kelola Koleksi Pakaian',
            'activeAdminNav' => 'products',
            'products'       => $products,
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $this->requireAdmin();

        $categoryModel = new Category();
        $categories    = $categoryModel->getAll('name ASC');

        $this->render('admin/products/create', [
            'pageTitle'      => 'Tambah Pakaian Baru',
            'activeAdminNav' => 'products',
            'categories'     => $categories,
            'errors'         => [],
            'formData'       => [
                'category_id' => '',
                'name'        => '',
                'description' => '',
                'price'       => '',
                'stock'       => '10',
                'is_active'   => 1,
            ],
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $this->guardCsrf('admin/products/create');

        $categoryModel = new Category();
        $productModel  = new Product();
        $categories    = $categoryModel->getAll('name ASC');

        [$formData, $errors]  = $this->extractAndValidateForm($_POST);
        [$imageUrl, $imgErr] = $this->handleProductImage(null);
        if ($imgErr !== null) {
            $errors['image'] = $imgErr;
        }

        if (empty($errors)) {
            try {
                $slug = $productModel->generateUniqueSlug($formData['name']);
                $productModel->create([
                    'category_id' => $formData['category_id'] !== '' ? (int)$formData['category_id'] : null,
                    'name'        => $formData['name'],
                    'slug'        => $slug,
                    'description' => $formData['description'],
                    'price'       => (float)$formData['price'],
                    'stock'       => (int)$formData['stock'],
                    'image'       => $imageUrl,
                    'is_active'   => $formData['is_active'],
                ]);

                setFlash('success', "Pakaian {$formData['name']} berhasil ditambahkan ke katalog!");
                redirect('admin/products');
            } catch (\Throwable $e) {
                $errors['general'] = 'Gagal menyimpan produk: ' . $e->getMessage();
            }
        }

        $this->render('admin/products/create', [
            'pageTitle'      => 'Tambah Pakaian Baru',
            'activeAdminNav' => 'products',
            'categories'     => $categories,
            'errors'         => $errors,
            'formData'       => $formData,
        ], 'layouts/admin');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();

        $productId    = (int)$id;
        $productModel = new Product();
        $product      = $productId > 0 ? $productModel->findById($productId) : null;

        if (!$product) {
            setFlash('error', 'Produk tidak ditemukan.');
            redirect('admin/products');
        }

        $categoryModel = new Category();
        $categories    = $categoryModel->getAll('name ASC');

        $this->render('admin/products/edit', [
            'pageTitle'      => 'Ubah Produk — ' . $product['name'],
            'activeAdminNav' => 'products',
            'product'        => $product,
            'categories'     => $categories,
            'errors'         => [],
            'formData'       => [
                'category_id' => $product['category_id'] ?? '',
                'name'        => $product['name'],
                'description' => $product['description'] ?? '',
                'price'       => $product['price'],
                'stock'       => $product['stock'],
                'is_active'   => $product['is_active'],
            ],
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $this->requireAdmin();

        $productId = (int)$id;
        $this->guardCsrf('admin/products/edit/' . $productId);

        $productModel = new Product();
        $product      = $productId > 0 ? $productModel->findById($productId) : null;

        if (!$product) {
            setFlash('error', 'Produk tidak ditemukan.');
            redirect('admin/products');
        }

        $categoryModel = new Category();
        $categories    = $categoryModel->getAll('name ASC');

        [$formData, $errors]  = $this->extractAndValidateForm($_POST);
        [$imageUrl, $imgErr] = $this->handleProductImage($product['image']);
        if ($imgErr !== null) {
            $errors['image'] = $imgErr;
        }

        if (empty($errors)) {
            try {
                $productModel->update($productId, [
                    'category_id' => $formData['category_id'] !== '' ? (int)$formData['category_id'] : null,
                    'name'        => $formData['name'],
                    'description' => $formData['description'],
                    'price'       => (float)$formData['price'],
                    'stock'       => (int)$formData['stock'],
                    'image'       => $imageUrl,
                    'is_active'   => $formData['is_active'],
                ]);

                setFlash('success', "Produk {$formData['name']} berhasil diperbarui!");
                redirect('admin/products');
            } catch (\Throwable $e) {
                $errors['general'] = 'Gagal memperbarui produk: ' . $e->getMessage();
            }
        }

        $this->render('admin/products/edit', [
            'pageTitle'      => 'Ubah Produk — ' . $product['name'],
            'activeAdminNav' => 'products',
            'product'        => $product,
            'categories'     => $categories,
            'errors'         => $errors,
            'formData'       => $formData,
        ], 'layouts/admin');
    }

    public function delete(string $id): void
    {
        $this->requireAdmin();
        $this->guardCsrf('admin/products');

        $productId = (int)$id;
        if ($productId > 0) {
            $productModel = new Product();
            $result       = $productModel->deleteOrDeactivate($productId);

            if ($result['status'] === 'deleted') {
                setFlash('info', "Produk {$result['name']} berhasil dihapus dari sistem.");
            } else {
                setFlash('warning', "Produk telah dipesan sebelumnya, status diubah menjadi Nonaktif.");
            }
        }

        redirect('admin/products');
    }
}
