<?php

namespace App\Controllers;

class Ui extends BaseController
{
    public function buttons()
    {
        $data = ['title' => 'Buttons - UI Components'];
        return view('pages/ui/buttons', $data);
    }

    public function alerts()
    {
        $data = ['title' => 'Alerts - UI Components'];
        return view('pages/ui/alerts', $data);
    }

    public function cards()
    {
        $data = ['title' => 'Cards - UI Components'];
        return view('pages/ui/cards', $data);
    }

    public function forms()
    {
        $data = ['title' => 'Forms - UI Components'];
        return view('pages/ui/forms', $data);
    }

    public function typography()
    {
        $data = ['title' => 'Typography - UI Components'];
        return view('pages/ui/typography', $data);
    }
}