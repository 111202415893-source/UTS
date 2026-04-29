<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
        $data = [
            'title'      => 'Profil Pengguna',
            'username'   => session()->get('username'),
            'role'       => session()->get('role'),
            'email'      => session()->get('email'),
            'loginTime'  => session()->get('loginTime'),
            'statusLogin'=> 'Aktif'
        ];

        echo view('profile', $data);
    }
}