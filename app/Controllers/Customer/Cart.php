<?php
namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class Cart extends BaseController {
    
    public function index() {
        // Check if user is logged in
        if(!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }
        
        $cartModel = new CartModel();
        $userId = session()->get('user_id');
        
        $data = [
            'cart_items' => $cartModel->getCartItems($userId),
            'total' => $cartModel->getCartTotal($userId)
        ];
        
        return view('customer/cart', $data);
    }
    
    public function add($productId) {
        // Check if user is logged in
        if(!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }
        
        $cartModel = new CartModel();
        $productModel = new ProductModel();
        $userId = session()->get('user_id');
        
        $product = $productModel->find($productId);
        
        if(!$product || $product['stock'] < 1) {
            return redirect()->back()->with('error', 'Product not available');
        }
        
        // Check if already in cart
        $existing = $cartModel->where('user_id', $userId)
                             ->where('product_id', $productId)
                             ->first();
        
        if($existing) {
            // Check if we can add more
            if($existing['quantity'] >= $product['stock']) {
                return redirect()->back()->with('error', 'Cannot add more items. Stock limit reached.');
            }
            
            $cartModel->update($existing['id'], [
                'quantity' => $existing['quantity'] + 1
            ]);
        } else {
            $cartModel->save([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => 1
            ]);
        }
        
        return redirect()->back()->with('success', 'Product added to cart');
    }
    
    public function remove($cartId) {
        // Check if user is logged in
        if(!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }
        
        $cartModel = new CartModel();
        $cartModel->delete($cartId);
        
        return redirect()->to('/customer/cart')->with('success', 'Item removed from cart');
    }
    
    public function checkout() {
        // Check if user is logged in
        if(!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }
        
        $cartModel = new CartModel();
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $productModel = new ProductModel();
        $userId = session()->get('user_id');
        
        $cartItems = $cartModel->getCartItems($userId);
        
        if(empty($cartItems)) {
            return redirect()->to('/customer/cart')->with('error', 'Cart is empty');
        }
        
        $total = $cartModel->getCartTotal($userId);
        $deliveryDate = $this->request->getPost('delivery_date');
        $deliveryAddress = $this->request->getPost('delivery_address');
        
        // Validate delivery details
        if(empty($deliveryDate) || empty($deliveryAddress)) {
            return redirect()->back()->with('error', 'Please provide delivery date and address');
        }
        
        // Create order
        $orderId = $orderModel->insert([
            'user_id' => $userId,
            'total_amount' => $total,
            'status' => 'pending',
            'delivery_date' => $deliveryDate,
            'delivery_address' => $deliveryAddress
        ]);
        
        // Add order items and update stock
        foreach($cartItems as $item) {
            $orderItemModel->insert([
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
            
            // Update product stock
            $product = $productModel->find($item['product_id']);
            $newStock = $product['stock'] - $item['quantity'];
            
            $productModel->update($item['product_id'], [
                'stock' => $newStock,
                'status' => $newStock > 0 ? 'available' : 'sold'
            ]);
        }
        
        // Clear cart
        $cartModel->clearCart($userId);
        
        return redirect()->to('/customer/dashboard')->with('success', 'Order placed successfully!');
    }
}