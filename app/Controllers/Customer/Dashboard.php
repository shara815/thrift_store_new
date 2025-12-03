<?php
namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;

class Dashboard extends BaseController {
    public function index() {
        // Check if user is logged in
        if(!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }
        
        $orderModel = new OrderModel();
        $productModel = new ProductModel();
        
        $data = [
            'orders' => $orderModel->getUserOrders(session()->get('user_id')),
            'featured_products' => $productModel->getAvailableProducts()
        ];
        
        return view('customer/dashboard', $data);
    }
}