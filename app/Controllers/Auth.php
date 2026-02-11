<?php

namespace App\Controllers;

use App\Models\UserModel;

use App\Models\VendorModel;


class Auth extends BaseController
{
    public function register()
    {
        return view('auth/register');
    }

    public function registerPost()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $userModel = new UserModel();

        // Generate OTP (development simulation)
        $otp = rand(100000, 999999);

        $data = [
            'role_id' => 3, // default customer
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'mobile'   => $this->request->getPost('mobile'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'otp' => $otp,
            'is_mobile_verified' => 0,
        ];

        $userModel->save($data);

        // Redirect to OTP verification, show OTP in dev mode
        return redirect()->to('/verify-otp')->with('otp', $otp);
    }

    public function verifyOtpForm()
    {
        return view('auth/verify_otp');
    }

    public function verifyOtp()
    {
        $otp = $this->request->getPost('otp');

        $userModel = new UserModel();
        $user = $userModel->where('otp', $otp)->first();

        if ($user) {
            $userModel->update($user['id'], [
                'is_mobile_verified' => 1,
                'otp' => null
            ]);

            return redirect()->to('/login')->with('success', 'Mobile verified.');
        }

        return redirect()->back()->with('error', 'Invalid OTP');
    }

    public function login()
    {
        return view('auth/login');
    }

    public function loginPost()
{
    $session = session();
    $userModel = new UserModel();

    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $user = $userModel->where('email', $email)->first();

    if ($user && password_verify($password, $user['password'])) {

        // Block login if mobile not verified
        if (empty($user['is_mobile_verified'])) {
            return redirect()->to('/verify-otp')
                ->with('error', 'Please verify mobile first.');
        }

        // Now set session
        $session->set([
            'user_id' => $user['id'],
            'role_id' => $user['role_id'],
            'name'    => $user['name'],
            'isLoggedIn' => true
        ]);

        // Redirect based on role
        if ($user['role_id'] == 1) {
            return redirect()->to('/admin/dashboard');
        } elseif ($user['role_id'] == 2) {
            return redirect()->to('/vendor/dashboard');
        } else {
            return redirect()->to('/');
        }
    }

    return redirect()->back()->withInput()->with('error', 'Invalid credentials');
}


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function googleLogin()
    {
        $clientId = env('google.client_id');
        $clientSecret = env('google.client_secret');
        $redirectUri = env('google.redirect_uri', base_url('google/callback'));

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->to('/login')->with('error', 'Google OAuth not configured. Set google.client_id and google.client_secret in .env');
        }

        $client = new \Google\Client();
        $client->setClientId($clientId);
        $client->setClientSecret($clientSecret);
        $client->setRedirectUri($redirectUri);
        $client->addScope('email');
        $client->addScope('profile');

        return redirect()->to($client->createAuthUrl());
    }

    public function googleCallback()
    {
        $code = $this->request->getGet('code');
        if (!$code) {
            return redirect()->to('/login')->with('error', 'Google login cancelled or invalid.');
        }

        try {
            $clientId = env('google.client_id');
            $clientSecret = env('google.client_secret');
            $redirectUri = env('google.redirect_uri', base_url('google/callback'));

            if (empty($clientId) || empty($clientSecret)) {
                return redirect()->to('/login')->with('error', 'Google OAuth not configured.');
            }

            $client = new \Google\Client();
            $client->setClientId($clientId);
            $client->setClientSecret($clientSecret);
            $client->setRedirectUri($redirectUri);

            $token = $client->fetchAccessTokenWithAuthCode($code);
            if (isset($token['error'])) {
                return redirect()->to('/login')->with('error', 'Google auth failed: ' . esc($token['error']));
            }
            $client->setAccessToken($token);

            $oauth = new \Google\Service\Oauth2($client);
            $userData = $oauth->userinfo->get();

            $userModel = new UserModel();
            $existing = $userModel->where('email', $userData->email)->first();

            if (!$existing) {
                $userId = $userModel->insert([
                    'role_id' => 3,
                    'name' => $userData->name ?? ($userData->givenName ?? 'User'),
                    'email' => $userData->email,
                    'is_mobile_verified' => 1,
                    'status' => 'active'
                ]);
            } else {
                $userId = $existing['id'];
            }

            session()->set([
                'user_id' => $userId,
                'role_id' => 3,
                'name'    => $userData->name ?? ($userData->givenName ?? 'User'),
                'isLoggedIn' => true
            ]);

            return redirect()->to('/');
        } catch (\Throwable $e) {
            return redirect()->to('/login')->with('error', 'Google login error.');
        }
    }

    public function vendorRegister()
{
    return view('auth/vendor_register');
}
public function vendorRegisterPost()
{
    $userModel = new UserModel();
    $vendorModel = new VendorModel();

    $userId = $userModel->insert([
        'role_id' => 2, // vendor
        'name' => $this->request->getPost('name'),
        'email' => $this->request->getPost('email'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'status' => 'inactive'
    ]);

    $vendorModel->insert([
        'user_id' => $userId,
        'store_name' => $this->request->getPost('store_name'),
        'business_email' => $this->request->getPost('business_email'),
        'phone' => $this->request->getPost('phone'),
        'address' => $this->request->getPost('address'),
        'status' => 'pending'
    ]);

    return redirect()->to('/login')->with('success', 'Vendor registration submitted. Wait for approval.');
}


}
