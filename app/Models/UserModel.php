<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'username', 
        'email', 
        'password', 
        'full_name', 
        'role', 
        'is_active', 
        'last_login'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $dateFormat = 'datetime';
    
    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
        'email' => 'required|valid_email|max_length[100]|is_unique[users.email]',
        'password' => 'required|min_length[4]',
        'full_name' => 'required|max_length[100]',
        'role' => 'required|in_list[admin,cashier,client,manager,kitchen,delivery]',
    ];
    
    protected $validationMessages = [
        'username' => [
            'is_unique' => 'This username is already taken.'
        ],
        'email' => [
            'is_unique' => 'This email is already registered.'
        ]
    ];
    
    public function insert($data = null, bool $returnID = true)
    {
        return parent::insert($data, $returnID);
    }
    
    public function update($id = null, $data = null): bool
    {
        return parent::update($id, $data);
    }
    
    public function findByUsernameOrEmail($login)
    {
        return $this->where('username', $login)
                    ->orWhere('email', $login)
                    ->where('is_active', true)
                    ->first();
    }
    
    public function updateLastLogin($userId)
    {
        return $this->update($userId, ['last_login' => date('Y-m-d H:i:s')]);
    }
    
    public function getUsersByRole($role)
    {
        return $this->where('role', $role)
                    ->where('is_active', true)
                    ->findAll();
    }
    
    public function getActiveUsers()
    {
        return $this->where('is_active', true)
                    ->findAll();
    }
    
    public function deactivate($id)
    {
        return $this->update($id, ['is_active' => false]);
    }
    
    public function activate($id)
    {
        return $this->update($id, ['is_active' => true]);
    }
}