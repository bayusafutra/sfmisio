<?php

namespace App\Controllers;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function testDb()
    {
        $db = \Config\Database::connect();
        if ($db->connID) {
            echo "Connected to database!";
        } else {
            echo "Failed to connect!";
        }
    }
    
    public function register()
    {
        helper(['form', 'url']);
        $session = session(); // pastikan session diinisialisasi

        if ($this->request->getMethod() === 'post') {
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            if (empty($email) || empty($password)) {
                $session->setFlashdata('error', 'Email dan password wajib diisi.');
                return redirect()->back();
            }

            $db = \Config\Database::connect();
            $builder = $db->table('users');

            if ($builder->getWhere(['email' => $email])->getRow()) {
                $session->setFlashdata('error', 'Email sudah digunakan.');
                return redirect()->back();
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            if ($builder->insert(['email' => $email, 'password' => $hashedPassword])) {
                $session->setFlashdata('success', 'Pendaftaran berhasil. Silakan login.');
                return redirect()->to('/sign_in');
            } else {
                $error = $db->error();
                $session->setFlashdata('error', 'Gagal daftar: ' . $error['message']);
                return redirect()->back();
            }
        }

        return view('sign_up');
    }

}
