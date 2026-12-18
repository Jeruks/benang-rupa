<?php
/**
 * Admin\DashboardController
 * Menampilkan ringkasan metrik dan antrean order terbaru di panel pengelola.
 */

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ServiceOrder;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $productModel      = new Product();
        $productOrderModel = new ProductOrder();
        $serviceOrderModel = new ServiceOrder();

        $this->render('admin/dashboard/index', [
            'pageTitle'            => 'Dashboard Pengelola',
            'activeAdminNav'       => 'dashboard',
            'totalProducts'        => $productModel->countActive(),
            'pendingProductOrders' => $productOrderModel->countByStatus('pending'),
            'pendingServiceOrders' => $serviceOrderModel->countByStatus('pending'),
            'totalRevenue'         => $productOrderModel->getTotalPaidRevenue(),
            'recentProdOrders'     => $productOrderModel->getRecent(5),
            'recentSrvOrders'      => $serviceOrderModel->getRecentWithService(5),
        ], 'layouts/admin');
    }
}
