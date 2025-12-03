<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model {
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name', 'email', 'password', 'role', 'address', 'phone'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    
    protected $validationRules = [
        'full_name' => 'required|min_length[3]',
        'email' => 'required|valid_email|is_unique[users.email]',
        'password' => 'required|min_length[6]'
    ];
    
    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email is already registered'
        ]
    ];
}