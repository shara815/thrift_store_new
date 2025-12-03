<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\OrderModel;

class Customers extends BaseController {
    public function index() {
        // Check if user is logged in and is admin
        if(!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied');
        }
        
        $userModel = new UserModel();
        $orderModel = new OrderModel();
        
        $customers = $userModel->where('role', 'customer')
                              ->orderBy('created_at', 'DESC')
                              ->findAll();
        
        // Add order count for each customer
        foreach($customers as &$customer) {
            $customer['order_count'] = $orderModel->where('user_id', $customer['id'])->countAllResults();
        }
        
        $data['customers'] = $customers;
        
        return view('admin/customers', $data);
    }
}