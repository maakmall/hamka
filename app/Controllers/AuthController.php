<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Profile;
use App\Models\User;

class AuthController extends BaseController
{
    public function index()
    {
        $profile = new Profile();

        return view('auth/login', [
            'title' => 'Login',
            'profile'  => $profile->first(),
            'error' => session()->getFlashdata('error'),
        ]);
    }

    public function login()
    {
        $user = new User();
        $data = $this->request->getPost();
        $result = $user->where('username', $data['username'])->first();

        if ($result) {
            if (password_verify($data['password'], $result['password'])) {
                session()->set([
                    'id'        => $result['id'],
                    'username'  => $data['username'],
                    'logged_in' => true,
                ]);
                
                return redirect()->to('dashboard');
            }
        }

        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Username / Password tidak valid');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}
