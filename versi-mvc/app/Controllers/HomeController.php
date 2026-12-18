<?php
/**
 * HomeController
 * Menampilkan beranda Benang Rupa beserta produk unggulan.
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(): void
    {
        $productModel     = new Product();
        $featuredProducts = $productModel->getFeatured(3);

        $this->render('home/index', [
            'pageTitle'        => 'Pakaian sehari-hari, dibuat lebih berarti',
            'activeNav'        => 'home',
            'featuredProducts' => $featuredProducts,
        ]);
    }
}
