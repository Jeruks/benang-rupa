<?php
/**
 * CartController
 * Mengelola keranjang belanja pelanggan berbasis PHP Session.
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class CartController extends Controller
{
    private function ensureCartSession(): void
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function index(): void
    {
        $this->ensureCartSession();

        $cartItems  = $_SESSION['cart'];
        $subtotal   = 0.0;
        $totalItems = 0;

        foreach ($cartItems as $item) {
            $subtotal   += ((float)$item['price'] * (int)$item['quantity']);
            $totalItems += (int)$item['quantity'];
        }

        $this->render('cart/index', [
            'pageTitle'  => 'Keranjang Belanja',
            'activeNav'  => 'products',
            'cartItems'  => $cartItems,
            'subtotal'   => $subtotal,
            'totalItems' => $totalItems,
        ]);
    }

    public function add(): void
    {
        $this->guardCsrf('products');
        $this->ensureCartSession();

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity  = max(1, (int)($_POST['quantity'] ?? 1));

        $productModel = new Product();
        $prod         = $productModel->getActiveById($productId);

        if ($prod) {
            $currentInCart = $_SESSION['cart'][$productId]['quantity'] ?? 0;
            $newQuantity   = $currentInCart + $quantity;

            if ($newQuantity > (int)$prod['stock']) {
                $newQuantity = (int)$prod['stock'];
                setFlash('warning', "Jumlah disesuaikan dengan sisa stok maksimal yang tersedia ({$prod['stock']} item).");
            } else {
                setFlash('success', "{$prod['name']} berhasil ditambahkan ke keranjang belanja!");
            }

            if ($newQuantity > 0) {
                $_SESSION['cart'][$productId] = [
                    'id'       => (int)$prod['id'],
                    'name'     => $prod['name'],
                    'price'    => (float)$prod['price'],
                    'stock'    => (int)$prod['stock'],
                    'image'    => $prod['image'],
                    'quantity' => $newQuantity,
                ];
            }
        } else {
            setFlash('error', 'Produk tidak ditemukan atau sudah tidak aktif.');
        }

        redirect('cart');
    }

    public function update(): void
    {
        $this->guardCsrf('cart');
        $this->ensureCartSession();

        $quantities = $_POST['quantities'] ?? [];
        if (is_array($quantities)) {
            foreach ($quantities as $id => $qty) {
                $id  = (int)$id;
                $qty = (int)$qty;

                if (isset($_SESSION['cart'][$id])) {
                    if ($qty <= 0) {
                        unset($_SESSION['cart'][$id]);
                    } else {
                        $stock = (int)($_SESSION['cart'][$id]['stock'] ?? 99);
                        $_SESSION['cart'][$id]['quantity'] = min($qty, $stock);
                    }
                }
            }
            setFlash('success', 'Keranjang belanja berhasil diperbarui.');
        }

        redirect('cart');
    }

    public function remove(string $id): void
    {
        $this->guardCsrf('cart');
        $this->ensureCartSession();

        $removeId = (int)$id;
        if (isset($_SESSION['cart'][$removeId])) {
            $removedName = $_SESSION['cart'][$removeId]['name'] ?? 'Item';
            unset($_SESSION['cart'][$removeId]);
            setFlash('info', "{$removedName} telah dihapus dari keranjang.");
        }

        redirect('cart');
    }

    public function clear(): void
    {
        $this->guardCsrf('cart');
        $_SESSION['cart'] = [];
        setFlash('info', 'Keranjang belanja telah dikosongkan.');
        redirect('cart');
    }
}
