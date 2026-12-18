<?php
/**
 * ProductController
 * Mengelola katalog pakaian siap pakai dan halaman detail produk.
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(): void
    {
        $searchQuery      = trim($_GET['q'] ?? '');
        $selectedCategory = trim($_GET['category'] ?? 'semua');
        $sort             = trim($_GET['sort'] ?? 'terbaru');

        $categoryModel = new Category();
        $productModel  = new Product();

        $categories = $categoryModel->getAll('id ASC');
        $products   = $productModel->getFiltered($selectedCategory, $searchQuery, $sort);

        $this->render('products/index', [
            'pageTitle'        => 'Koleksi Pakaian Siap Pakai',
            'activeNav'        => 'products',
            'categories'       => $categories,
            'products'         => $products,
            'searchQuery'      => $searchQuery,
            'selectedCategory' => $selectedCategory,
            'sort'             => $sort,
        ]);
    }

    public function detail(string $id): void
    {
        $productId = (int)$id;
        if ($productId <= 0) {
            setFlash('error', 'Produk tidak ditemukan.');
            redirect('products');
        }

        $productModel = new Product();
        $product      = $productModel->getActiveById($productId);

        if (!$product) {
            setFlash('error', 'Produk yang Anda cari tidak tersedia atau telah dinonaktifkan.');
            redirect('products');
        }

        $relatedProducts = $productModel->getRelated(
            $productId,
            (int)($product['category_id'] ?? 0),
            4
        );

        $waMessage = "Halo Admin " . APP_NAME . ", saya tertarik untuk memesan produk:\n\n"
            . "• Nama: {$product['name']}\n"
            . "• Harga: " . formatRupiah($product['price']) . "\n"
            . "• Link: " . url('products/' . $product['id']) . "\n\n"
            . "Apakah produk ini masih tersedia?";

        $this->render('products/detail', [
            'pageTitle'       => $product['name'],
            'activeNav'       => 'products',
            'product'         => $product,
            'relatedProducts' => $relatedProducts,
            'waDirectUrl'     => generateWhatsAppUrl($waMessage),
        ]);
    }
}
