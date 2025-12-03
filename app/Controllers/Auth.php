<?php
namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController {
    public function login() {
        return view('auth/login');
    }
    
    public function processLogin() {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();
        
        if($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
                'logged_in' => true
            ]);
            
            if($user['role'] == 'admin') {
                return redirect()->to('/admin/dashboard');
            }
            return redirect()->to('/customer/dashboard');
        }
        
        return redirect()->back()->with('error', 'Invalid credentials');
    }
    
    public function register() {
        return view('auth/register');
    }
    
    public function processRegister() {
        $userModel = new UserModel();
        
        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'customer'
        ];
        
        if($userModel->save($data)) {
            return redirect()->to('/login')->with('success', 'Registration successful');
        }
        
        return redirect()->back()->with('error', 'Registration failed');
    }
    
    public function logout() {
        session()->destroy();
        return redirect()->to('/');
    }
}