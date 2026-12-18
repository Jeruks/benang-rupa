<?php
/**
 * CheckoutController
 * Memproses formulir pemesanan produk siap pakai dan halaman konfirmasi sukses.
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ProductOrder;

class CheckoutController extends Controller
{
    private function getCartSummary(): array
    {
        $cartItems = $_SESSION['cart'] ?? [];
        if (empty($cartItems)) {
            setFlash('warning', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
            redirect('products');
        }

        $subtotal   = 0.0;
        $totalItems = 0;
        foreach ($cartItems as $item) {
            $subtotal   += ((float)$item['price'] * (int)$item['quantity']);
            $totalItems += (int)$item['quantity'];
        }

        return [$cartItems, $subtotal, $totalItems];
    }

    public function index(): void
    {
        [$cartItems, $subtotal, $totalItems] = $this->getCartSummary();

        $this->render('checkout/index', [
            'pageTitle'  => 'Checkout Pesanan Pakaian',
            'activeNav'  => 'products',
            'cartItems'  => $cartItems,
            'subtotal'   => $subtotal,
            'totalItems' => $totalItems,
            'errors'     => [],
            'formData'   => [
                'customer_name'    => '',
                'customer_phone'   => '',
                'customer_address' => '',
                'payment_method'   => 'bank_transfer',
                'notes'            => '',
            ],
        ]);
    }

    public function process(): void
    {
        $this->guardCsrf('checkout');
        [$cartItems, $subtotal, $totalItems] = $this->getCartSummary();

        $paymentMethod = trim($_POST['payment_method'] ?? 'bank_transfer');
        if (!in_array($paymentMethod, ['bank_transfer', 'cash'], true)) {
            $paymentMethod = 'bank_transfer';
        }

        $formData = [
            'customer_name'    => trim($_POST['customer_name'] ?? ''),
            'customer_phone'   => trim($_POST['customer_phone'] ?? ''),
            'customer_address' => trim($_POST['customer_address'] ?? ''),
            'payment_method'   => $paymentMethod,
            'notes'            => trim($_POST['notes'] ?? ''),
        ];

        $errors = [];
        if ($formData['customer_name'] === '') {
            $errors['customer_name'] = 'Nama lengkap wajib diisi.';
        }
        if ($formData['customer_phone'] === '') {
            $errors['customer_phone'] = 'Nomor WhatsApp aktif wajib diisi.';
        } elseif (strlen($formData['customer_phone']) < 8) {
            $errors['customer_phone'] = 'Format nomor WhatsApp tidak valid.';
        }
        if ($formData['customer_address'] === '') {
            $errors['customer_address'] = 'Alamat pengiriman lengkap wajib diisi.';
        }

        if (empty($errors)) {
            try {
                $orderModel  = new ProductOrder();
                $orderNumber = $orderModel->createWithItems($formData, $cartItems);

                unset($_SESSION['cart']);
                setFlash('success', "Pesanan {$orderNumber} berhasil dibuat!");
                redirect('order-success?order=' . urlencode($orderNumber));
            } catch (\Throwable $e) {
                $errors['general'] = 'Gagal memproses pesanan: ' . $e->getMessage();
            }
        }

        $this->render('checkout/index', [
            'pageTitle'  => 'Checkout Pesanan Pakaian',
            'activeNav'  => 'products',
            'cartItems'  => $cartItems,
            'subtotal'   => $subtotal,
            'totalItems' => $totalItems,
            'errors'     => $errors,
            'formData'   => $formData,
        ]);
    }

    public function success(): void
    {
        $orderNumber = trim($_GET['order'] ?? '');
        if ($orderNumber === '') {
            redirect('products');
        }

        $orderModel = new ProductOrder();
        $order      = $orderModel->findByOrderNumber($orderNumber);

        if (!$order) {
            setFlash('error', 'Pesanan tidak ditemukan.');
            redirect('products');
        }

        $items = $orderModel->getItems((int)$order['id']);

        $waText = "Halo Admin " . APP_NAME . ", saya telah membuat pesanan baru:\n\n"
            . "📋 *NO. PESANAN:* {$order['order_number']}\n"
            . "👤 *NAMA:* {$order['customer_name']}\n"
            . "📱 *NO. HP / WA:* {$order['customer_phone']}\n"
            . "📍 *ALAMAT KIRIM:* {$order['customer_address']}\n\n"
            . "📦 *DAFTAR PAKAIAN:*\n";

        foreach ($items as $it) {
            $waText .= "• {$it['product_name']} ({$it['quantity']}x) - " . formatRupiah($it['subtotal']) . "\n";
        }

        $waText .= "\n💰 *TOTAL BELANJA:* " . formatRupiah($order['total_amount']) . "\n";
        if (!empty($order['notes'])) {
            $waText .= "📝 *CATATAN:* {$order['notes']}\n";
        }
        $waText .= "\nMohon konfirmasi ketersediaan dan nomor rekening untuk pembayarannya. Terima kasih!";

        $this->render('checkout/success', [
            'pageTitle' => 'Pesanan Berhasil — ' . $order['order_number'],
            'activeNav' => 'products',
            'order'     => $order,
            'items'     => $items,
            'waUrl'     => generateWhatsAppUrl($waText),
        ]);
    }
}
