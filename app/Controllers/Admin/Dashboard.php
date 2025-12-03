<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class Dashboard extends BaseController {
    public function index() {
        // Check if user is logged in and is admin
        if(!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied');
        }
        
        $orderModel = new OrderModel();
        $productModel = new ProductModel();
        $userModel = new UserModel();
        
        $data = [
            'total_orders' => $orderModel->countAll(),
            'total_products' => $productModel->countAll(),
            'total_customers' => $userModel->where('role', 'customer')->countAllResults(),
            'recent_orders' => $orderModel->getAllOrdersWithUsers(),
            'low_stock_products' => $productModel->where('stock <', 5)->findAll()
        ];
        
        return view('admin/dashboard', $data);
    }
}