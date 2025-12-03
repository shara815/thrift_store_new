<?php
namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model {
    protected $table = 'Order_Items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['order_id', 'product_id', 'quantity', 'price'];
    protected $useTimestamps = false;
}