<?php
namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Products extends BaseController {
    public function index() {
        // Check if user is logged in
        if(!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }
        
        $productModel = new ProductModel();
        $category = $this->request->getGet('category');
        
        if($category) {
            $products = $productModel->getProductsByCategory($category);
        } else {
            $products = $productModel->getAvailableProducts();
        }
        
        $data = [
            'products' => $products,
            'current_category' => $category
        ];
        
        return view('customer/products', $data);
    }
}