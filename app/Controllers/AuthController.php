<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url', 'cookie']);
    }
    
    // ============================================
    // MAIN LOGIN
    // ============================================
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            $role = session()->get('role');
            
            if ($role == 'client') {
                return redirect()->to('/client');
            }
            
            // Force Waiters and Cashiers straight to Orders
            if (in_array($role, ['waiter', 'cashier'])) {
                return redirect()->to('/orders');
            }
            
            return redirect()->to('/dashboard');
        }
        
        $data = [
            'title' => 'Login - Restaurant Management'
        ];
        
        return view('auth/login', $data);
    }
    
    public function authenticate()
    {
        $session = session();
        
        $rules = [
            'login' => 'required',
            'password' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Please enter username and password');
        }
        
        $login = $this->request->getPost('login');
        $password = $this->request->getPost('password');
        
        $user = $this->userModel->where('username', $login)
                                ->orWhere('email', $login)
                                ->first();
        
        if (!$user) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Invalid username/email or password');
        }
        
        // ============================================
        // Password verification
        // ============================================
        $isPasswordValid = false;
        
        if (password_verify($password, $user->password)) {
            $isPasswordValid = true;
        }
        
        if (!$isPasswordValid && ($user->password === $password)) {
            $isPasswordValid = true;
            $this->userModel->update($user->id, ['password' => password_hash($password, PASSWORD_DEFAULT)]);
        }
        
        if (!$isPasswordValid) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Invalid username/email or password');
        }
        // ============================================
        
        if (!$user->is_active) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Your account is deactivated. Please contact administrator.');
        }
        
        $this->userModel->updateLastLogin($user->id);
        
        $session->set([
            'user_id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'full_name' => $user->full_name,
            'role' => $user->role,
            'isLoggedIn' => true
        ]);
        
        log_message('info', 'User logged in: ' . $user->username);
        
        // ============================================
        // ROLE-BASED REDIRECTS
        // ============================================
        if ($user->role == 'client') {
            return redirect()->to('/client')->with('success', 'Welcome back, ' . $user->full_name . '!');
        }

        // Send Cashier and Waiter directly to Orders
        if (in_array($user->role, ['waiter', 'cashier'])) {
            return redirect()->to('/orders')->with('success', 'Welcome back, ' . $user->full_name . '!');
        }

        if ($user->role == 'kitchen') {
            return redirect()->to('/orders')->with('success', 'Welcome back, Kitchen Staff!');
        }
        
        // Admin goes to Dashboard
        return redirect()->to('/dashboard')->with('success', 'Welcome back, ' . $user->full_name . '!');
    }
    
    // ============================================
    // CLIENT SIGNUP
    // ============================================
    public function clientSignup()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        
        $data = [
            'title' => 'Create Client Account - Restaurant',
            'validation' => \Config\Services::validation()
        ];
        
        return view('auth/client_signup', $data);
    }
    
    public function clientRegister()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email' => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password' => 'required|min_length[4]',
            'confirm_password' => 'required|matches[password]',
            'full_name' => 'required|max_length[100]',
            'phone' => 'permit_empty|max_length[20]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                            ->withInput()
                            ->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'full_name' => $this->request->getPost('full_name'),
            'role' => 'client',
            'is_active' => true
        ];
        
        if ($this->userModel->insert($data)) {
            return redirect()->to('/login')->with('success', 'Account created successfully! Please login.');
        } else {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Registration failed. Please try again.');
        }
    }
    
    // ============================================
    // LOGOUT
    // ============================================
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'You have been logged out successfully.');
    }
    
    // ============================================
    // USER MANAGEMENT (Admin Only)
    // ============================================
    public function userManagement()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied. Admin only.');
        }
        
        $data = [
            'title' => 'User Management',
            'active' => 'users', // <--- THIS HIGHLIGHTS THE SIDEBAR
            'users' => $this->userModel->findAll()
        ];
        
        return view('admin/users', $data);
    }
    
    public function userCreate()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied. Admin only.');
        }
        
        $data = [
            'title' => 'Add User',
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/user_create', $data);
    }
    
    public function userStore()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied. Admin only.');
        }
        
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email' => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password' => 'required|min_length[4]',
            'full_name' => 'required|max_length[100]',
            'role' => 'required|in_list[admin,cashier,client,manager,waiter,kitchen,delivery]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                            ->withInput()
                            ->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'full_name' => $this->request->getPost('full_name'),
            'role' => $this->request->getPost('role'),
            'is_active' => $this->request->getPost('is_active') ?? true
        ];
        
        if ($this->userModel->insert($data)) {
            return redirect()->to('/admin/users')->with('success', 'User added successfully!');
        } else {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to add user');
        }
    }
    
    public function userEdit($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied. Admin only.');
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'User not found');
        }
        
        $data = [
            'title' => 'Edit User',
            'user' => $user,
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/user_edit', $data);
    }
    
    public function userUpdate($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied. Admin only.');
        }
        
        $rules = [
            'email' => 'required|valid_email|max_length[100]|is_unique[users.email,id,' . $id . ']',
            'full_name' => 'required|max_length[100]',
            'role' => 'required|in_list[admin,cashier,client,manager,waiter,kitchen,delivery]'
        ];
        
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[4]';
        }
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                            ->withInput()
                            ->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'email' => $this->request->getPost('email'),
            'full_name' => $this->request->getPost('full_name'),
            'role' => $this->request->getPost('role'),
            'is_active' => $this->request->getPost('is_active') ?? false
        ];
        
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        
        if ($this->userModel->update($id, $data)) {
            return redirect()->to('/admin/users')->with('success', 'User updated successfully!');
        } else {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to update user');
        }
    }
    
    public function userDelete($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied. Admin only.');
        }
        
        if ($id == session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'You cannot delete your own account');
        }
        
        if ($this->userModel->delete($id)) {
            return redirect()->to('/admin/users')->with('success', 'User deleted successfully!');
        } else {
            return redirect()->to('/admin/users')->with('error', 'Failed to delete user');
        }
    }
    
    public function userToggle($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied. Admin only.');
        }
        
        if ($id == session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'You cannot change your own status');
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'User not found');
        }
        
        $newStatus = !$user->is_active;
        if ($this->userModel->update($id, ['is_active' => $newStatus])) {
            $status = $newStatus ? 'activated' : 'deactivated';
            return redirect()->to('/admin/users')->with('success', "User {$status} successfully!");
        } else {
            return redirect()->to('/admin/users')->with('error', 'Failed to toggle user status');
        }
    }
}