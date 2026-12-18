<?php
/**
 * Admin\ServiceOrderController
 * Mengelola permintaan jasa jahit, input estimasi biaya (quoted_price), dan status pengerjaan.
 */

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ServiceOrder;

class ServiceOrderController extends Controller
{
    private const ALLOWED_STATUSES         = ['pending', 'quoted', 'approved', 'processing', 'completed', 'cancelled'];
    private const ALLOWED_PAYMENT_STATUSES = ['unpaid', 'pending_verification', 'partially_paid', 'paid'];

    public function index(): void
    {
        $this->requireAdmin();

        $statusFilter      = trim($_GET['status'] ?? 'all');
        $serviceOrderModel = new ServiceOrder();
        $orders            = $serviceOrderModel->getAllWithService($statusFilter);

        $this->render('admin/service_orders/index', [
            'pageTitle'      => 'Permintaan Jasa Jahit Masuk',
            'activeAdminNav' => 'service-orders',
            'statusFilter'   => $statusFilter,
            'orders'         => $orders,
        ], 'layouts/admin');
    }

    public function detail(string $id): void
    {
        $this->requireAdmin();

        $orderId           = (int)$id;
        $serviceOrderModel = new ServiceOrder();
        $order             = $orderId > 0 ? $serviceOrderModel->findByIdWithService($orderId) : null;

        if (!$order) {
            setFlash('error', 'Permintaan jasa jahit tidak ditemukan.');
            redirect('admin/service-orders');
        }

        $details = $serviceOrderModel->getDetails($orderId);

        $this->render('admin/service_orders/detail', [
            'pageTitle'      => 'Review Jasa Jahit ' . $order['order_number'],
            'activeAdminNav' => 'service-orders',
            'order'          => $order,
            'details'        => $details,
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $this->requireAdmin();

        $orderId = (int)$id;
        $this->guardCsrf('admin/service-orders/' . $orderId);

        $newStatus     = trim($_POST['status'] ?? '');
        $quotedPrice   = trim($_POST['quoted_price'] ?? '');
        $paymentStatus = trim($_POST['payment_status'] ?? '');

        if (!in_array($newStatus, self::ALLOWED_STATUSES, true) || !in_array($paymentStatus, self::ALLOWED_PAYMENT_STATUSES, true)) {
            setFlash('error', 'Pilihan status pengerjaan atau pembayaran tidak valid.');
            redirect('admin/service-orders/' . $orderId);
        }

        $qPrice = ($quotedPrice !== '' && is_numeric($quotedPrice)) ? max(0.0, (float)$quotedPrice) : null;

        $serviceOrderModel = new ServiceOrder();
        $serviceOrderModel->updateQuoteAndStatus($orderId, $newStatus, $qPrice, $paymentStatus, $_SESSION['admin_id'] ?? null);

        setFlash('success', 'Rincian permintaan jasa jahit berhasil diperbarui!');
        redirect('admin/service-orders/' . $orderId);
    }
}
