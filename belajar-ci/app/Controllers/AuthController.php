<?php

namespace App\Controllers;

use App\Controllers\BaseController;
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
        // Jika form disubmit
        if ($this->request->getPost()) {

            // VALIDATION RULES
            $rules = [
                'username' => 'required|min_length[6]',
                'password' => 'required|min_length[7]|numeric',
            ];

                        // JALANKAN VALIDATION
                        if (!$this->validate($rules)) {

                            return view('v_login', [
                                'validation' => $this->validator
                            ]);
                        }

            // AMBIL INPUT DARI FORM
            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');

            // CARI USER BERDASARKAN USERNAME
            $dataUser = $this->userModel
                ->where(['username' => $username])
                ->first();

            // JIKA USER DITEMUKAN
            if ($dataUser) {

                // CEK PASSWORD
                if (password_verify($password, $dataUser['password'])) {

                    // BUAT SESSION
                    session()->set([
                        'username'   => $dataUser['username'],
                        'email'      => $dataUser['email'],
                        'role'       => $dataUser['role'],
                        'logged_in'  => true,
                        'login_time' => date('Y-m-d H:i:s')
                    ]);

                    // REDIRECT KE HOME
                    return redirect()->to(base_url('/'));

                } else {

                    // PASSWORD SALAH
                    session()->setFlashdata(
                        'failed',
                        'Username & Password Salah'
                    );

                    return redirect()->back();
                }

            } else {

                // USERNAME TIDAK DITEMUKAN
                session()->setFlashdata(
                    'failed',
                    'Username Tidak Ditemukan'
                );

                return redirect()->back();
            }

        } else {

            // TAMPILKAN HALAMAN LOGIN
            return view('v_login');
        }
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('login');
    }
}