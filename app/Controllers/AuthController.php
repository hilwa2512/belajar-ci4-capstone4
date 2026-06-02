<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel; 

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        helper('form');
        $this->userModel = new UserModel();
    }

    public function login()
    {
        // 1. Cek apakah ada data yang dikirim lewat form login (POST)
        if ($this->request->getPost()) {
            $rules = [
    'username' => 'required|min_length[6]',
    'password' => 'required|min_length[7]|numeric',
];
        if ($this->validate($rules)) {
	//code pengecekan data user

            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');

            // 2. Cari data user di database berdasarkan username
            $dataUser = $this->userModel->where(['username' => $username])->first();

            if ($dataUser) {
                // 3. Cek cocok tidaknya password (menggunakan enkripsi bcrypt standar CI4)
                if (password_verify($password, $dataUser['password'])) {
                    
                    // 4. Jika cocok, simpan data identitas ke dalam session aplikasi
                    session()->set([
                        'username'   => $dataUser['username'],
                        'role'       => $dataUser['role'],
                        'email'      => $dataUser['email'],
                        'login_time' => date('Y-m-d H:i:s'),
                        'isLoggedIn' => true
                    ]);

                    // 5. Lempar langsung ke halaman utama toko online
                    return redirect()->to(base_url('/'));
                } else {
                    // Jika password salah
                    session()->setFlashdata('failed', 'Username & Password Salah');
                    return redirect()->back();
                }
	
} else {
    session()->setFlashdata('failed', $this->validator->listErrors());
    return redirect()->back();
}
                
            } else {
                // Jika username tidak terdaftar di database
                session()->setFlashdata('failed', 'Username Tidak Ditemukan');
                return redirect()->back();
            }
        }

        // Jika tidak ada data POST (berarti baru buka halaman pertama kali), tampilkan form login
        return view('v_login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}