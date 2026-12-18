<?php
/**
 * TrackController
 * Melacak status pesanan produk (ORD-...) maupun permintaan jasa jahit (SRV-...).
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ProductOrder;
use App\Models\ServiceOrder;

class TrackController extends Controller
{
    public function index(): void
    {
        $searchQuery  = trim($_GET['q'] ?? '');
        $orderData    = null;
        $orderType    = null;
        $orderDetails = [];

        if ($searchQuery !== '') {
            $productOrderModel = new ProductOrder();
            $prodOrder         = $productOrderModel->findByOrderNumber($searchQuery);

            if ($prodOrder) {
                $orderData    = $prodOrder;
                $orderType    = 'product';
                $orderDetails = $productOrderModel->getItems((int)$prodOrder['id']);
            } else {
                $serviceOrderModel = new ServiceOrder();
                $srvOrder          = $serviceOrderModel->findByOrderNumberWithService($searchQuery);

                if ($srvOrder) {
                    $orderData    = $srvOrder;
                    $orderType    = 'service';
                    $orderDetails = $serviceOrderModel->getDetails((int)$srvOrder['id']);
                }
            }
        }

        $this->render('track/index', [
            'pageTitle'    => 'Lacak Status Pesanan',
            'activeNav'    => 'track',
            'searchQuery'  => $searchQuery,
            'orderData'    => $orderData,
            'orderType'    => $orderType,
            'orderDetails' => $orderDetails,
        ]);
    }
}
