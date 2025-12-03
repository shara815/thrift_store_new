<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model {
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'description', 'price', 'category', 'stock', 'image', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'name' => 'required|min_length[3]',
        'price' => 'required|decimal',
        'stock' => 'required|integer'
    ];
    
    public function getAvailableProducts() {
        return $this->where('status', 'available')
                    ->where('stock >', 0)
                    ->findAll();
    }
    
    public function getProductsByCategory($category) {
        return $this->where('category', $category)
                    ->where('status', 'available')
                    ->findAll();
    }
}