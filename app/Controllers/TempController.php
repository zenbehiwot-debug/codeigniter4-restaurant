<?php

namespace App\Controllers;

class TempController extends BaseController
{
    public function hashPassword()
    {
        $password = 'Admin@123';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        echo "Password: " . $password . "<br>";
        echo "Hash: " . $hash . "<br>";
        echo "<hr>";
        echo "Verify: " . (password_verify($password, $hash) ? '✅ Valid' : '❌ Invalid');
        
        // Update user with new hash
        $userModel = model('App\Models\UserModel');
        $user = $userModel->find(1); // Admin user
        if ($user) {
            $userModel->update(1, ['password_hash' => $hash]);
            echo "<br>✅ Admin password updated!";
        }
    }
}