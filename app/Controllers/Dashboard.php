<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard - Modernize Admin'
        ];
        return view('pages/dashboard', $data);
    }
}