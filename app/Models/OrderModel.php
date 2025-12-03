<?php
namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model {
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'total_amount', 'status', 'delivery_date', 'delivery_address'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function getUserOrders($userId) {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
    
    public function getOrderWithItems($orderId) {
        $orderItemModel = new \App\Models\OrderItemModel();
        $order = $this->find($orderId);
        
        if($order) {
            $order['items'] = $orderItemModel->select('order_items.*, products.name, products.image')
                                            ->join('products', 'products.id = order_items.product_id')
                                            ->where('order_id', $orderId)
                                            ->findAll();
        }
        
        return $order;
    }
    
    public function getAllOrdersWithUsers() {
        return $this->select('orders.*, users.full_name, users.email')
                    ->join('users', 'users.id = orders.user_id')
                    ->orderBy('orders.created_at', 'DESC')
                    ->findAll();
    }
}