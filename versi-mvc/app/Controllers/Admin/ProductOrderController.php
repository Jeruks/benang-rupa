<?php
/**
 * Admin\ProductOrderController
 * Mengelola daftar dan detail pesanan pakaian siap pakai.
 */

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ProductOrder;

class ProductOrderController extends Controller
{
    private const ALLOWED_STATUSES         = ['pending', 'confirmed', 'processing', 'completed', 'cancelled'];
    private const ALLOWED_PAYMENT_STATUSES = ['unpaid', 'pending_verification', 'partially_paid', 'paid'];

    public function index(): void
    {
        $this->requireAdmin();

        $statusFilter      = trim($_GET['status'] ?? 'all');
        $productOrderModel = new ProductOrder();
        $orders            = $productOrderModel->getAll($statusFilter);

        $this->render('admin/product_orders/index', [
            'pageTitle'      => 'Pesanan Pakaian Masuk',
            'activeAdminNav' => 'product-orders',
            'statusFilter'   => $statusFilter,
            'orders'         => $orders,
        ], 'layouts/admin');
    }

    public function detail(string $id): void
    {
        $this->requireAdmin();

        $orderId           = (int)$id;
        $productOrderModel = new ProductOrder();
        $order             = $orderId > 0 ? $productOrderModel->findById($orderId) : null;

        if (!$order) {
            setFlash('error', 'Pesanan tidak ditemukan.');
            redirect('admin/product-orders');
        }

        $items = $productOrderModel->getItems($orderId);

        $this->render('admin/product_orders/detail', [
            'pageTitle'      => 'Detail Pesanan ' . $order['order_number'],
            'activeAdminNav' => 'product-orders',
            'order'          => $order,
            'items'          => $items,
        ], 'layouts/admin');
    }

    public function updateStatus(string $id): void
    {
        $this->requireAdmin();

        $orderId = (int)$id;
        $this->guardCsrf('admin/product-orders/' . $orderId);

        $newStatus  = trim($_POST['status'] ?? '');
        $newPayment = trim($_POST['payment_status'] ?? '');

        if (!in_array($newStatus, self::ALLOWED_STATUSES, true) || !in_array($newPayment, self::ALLOWED_PAYMENT_STATUSES, true)) {
            setFlash('error', 'Pilihan status pesanan atau pembayaran tidak valid.');
            redirect('admin/product-orders/' . $orderId);
        }

        $productOrderModel = new ProductOrder();
        $productOrderModel->updateStatus($orderId, $newStatus, $newPayment, $_SESSION['admin_id'] ?? null);

        setFlash('success', 'Status pesanan berhasil diperbarui!');
        redirect('admin/product-orders/' . $orderId);
    }
}
