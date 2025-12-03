<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Products extends BaseController {
    
    public function index() {
        // Check if user is logged in and is admin
        if(!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied');
        }
        
        $productModel = new ProductModel();
        $data['products'] = $productModel->orderBy('created_at', 'DESC')->findAll();
        
        return view('admin/products', $data);
    }
    
    public function add() {
        // Check if user is logged in and is admin
        if(!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied');
        }
        
        return view('admin/product_form');
    }
    
    public function save() {
        // Check if user is logged in and is admin
        if(!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied');
        }
        
        $productModel = new ProductModel();
        
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'category' => $this->request->getPost('category'),
            'stock' => $this->request->getPost('stock'),
            'status' => $this->request->getPost('status') ?? 'available'
        ];
        
        // Handle image upload
        $image = $this->request->getFile('image');
        if($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads', $newName);
            $data['image'] = $newName;
        }
        
        if($productModel->save($data)) {
            return redirect()->to('/admin/products')->with('success', 'Product added successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to add product')->withInput();
    }
    
    public function edit($id) {
        // Check if user is logged in and is admin
        if(!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied');
        }
        
        $productModel = new ProductModel();
        $data['product'] = $productModel->find($id);
        
        if(!$data['product']) {
            return redirect()->to('/admin/products')->with('error', 'Product not found');
        }
        
        return view('admin/product_form', $data);
    }
    
    public function update($id) {
        // Check if user is logged in and is admin
        if(!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied');
        }
        
        $productModel = new ProductModel();
        
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'category' => $this->request->getPost('category'),
            'stock' => $this->request->getPost('stock'),
            'status' => $this->request->getPost('status')
        ];
        
        // Handle image upload
        $image = $this->request->getFile('image');
        if($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads', $newName);
            $data['image'] = $newName;
            
            // Delete old image if exists
            $product = $productModel->find($id);
            if($product && $product['image']) {
                $oldImagePath = ROOTPATH . 'public/uploads/' . $product['image'];
                if(file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
        }
        
        if($productModel->update($id, $data)) {
            return redirect()->to('/admin/products')->with('success', 'Product updated successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to update product')->withInput();
    }
    
    public function delete($id) {
        // Check if user is logged in and is admin
        if(!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied');
        }
        
        $productModel = new ProductModel();
        
        // Get product to delete image
        $product = $productModel->find($id);
        
        if($productModel->delete($id)) {
            // Delete image file if exists
            if($product && $product['image']) {
                $imagePath = ROOTPATH . 'public/uploads/' . $product['image'];
                if(file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            
            return redirect()->to('/admin/products')->with('success', 'Product deleted successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to delete product');
    }
}