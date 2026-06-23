<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel; 

class AuthController extends BaseController
{
    protected $userModel;

    function __construct()
    {
        helper('form');
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if ($this->request->getPost()) {
            // Validasi input: username minimal 6 karakter, password minimal 7 karakter & angka
            $rules = [
                'username' => 'required|min_length[6]',
                'password' => 'required|min_length[7]|numeric',
            ];

            if ($this->validate($rules)) {
                $username = $this->request->getVar('username');
                $password = $this->request->getVar('password');

                // DATA TETAP SAMA SEPERTI REKUESMU:
                // Username yang harus diketik di form: Rahma
                // Password yang harus diketik di form: 123 (jika di-md5 menjadi 202cb962ac59075b964b07152d234b70)
                $dataUser = [
                    'username' => 'HilwaAma', 
                    'password' => '25d55ad283aa400af464c76d713c07ad', 
                    'role'     => 'admin', 
                    'email'    => '111202415861@mhs.dinus.ac.id' 
                ]; 

                // Jalur pengecekan langsung ke data statis kamu
                if ($username === $dataUser['username'] && md5($password) === $dataUser['password']) {
                    
                    // Set Session
                    session()->set([
                        'username'   => $dataUser['username'],
                        'role'       => $dataUser['role'],
                        'email'      => $dataUser['email'],
                        'login_time' => date('Y-m-d H:i:s'),
                        'isLoggedIn' => TRUE
                    ]);

                    return redirect()->to(base_url('/'));
                } else {
                    session()->setFlashdata('failed', 'Username & Password Salah');
                    return redirect()->back()->withInput();
                }

            } else {
                // Jika input form tidak sesuai rules (misal password kurang dari 7 angka)
                session()->setFlashdata('failed', $this->validator->listErrors());
                return redirect()->back()->withInput();
            }
        } else {
            return view('v_login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}