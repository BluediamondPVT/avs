<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // If already logged in, redirect to dashboard
        if(session()->get('logged_in')) {
            return redirect()->to('/admin/blogs');
        }
        return view('admin/login');
    }

    public function doLogin()
    {
        $session = session();
        $userModel = new UserModel();
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $user = $userModel->where('email', $email)->first();
        
        if($user && password_verify($password, $user['password'])) {
            // Login successful
            $session->set([
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_email' => $user['email'],
                'logged_in' => true
            ]);
            return redirect()->to('/admin/blogs');
        } else {
            // Login failed
            $session->setFlashdata('error', 'Invalid email or password');
            return redirect()->back();
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
