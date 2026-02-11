<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $userId = session()->get('user_id');
        
        $user = $userModel->find($userId);
        
        return view('customer/profile', [
            'user' => $user
        ]);
    }

    public function update()
    {
        $userId = session()->get('user_id');
        $userModel = new UserModel();

        // Update User Table
        $userData = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'mobile' => $this->request->getPost('mobile'),
        ];
        
        // If password is provided, hash and update it
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $userData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($userId, $userData);
        
        // Update Session Name if changed
        session()->set('name', $userData['name']);

        return redirect()->to('/customer/profile')->with('success', 'Profile updated successfully.');
    }
}
