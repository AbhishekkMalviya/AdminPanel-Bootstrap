<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function attemptLogin()
    {
        // Handle login logic
    }

    public function attemptRegister()
    {
        // Handle registration logic
    }

    public function logout()
    {
        // Handle logout logic
        return redirect()->to('/auth/login');
    }
}