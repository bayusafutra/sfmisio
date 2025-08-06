<?php

namespace App\Controllers;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function testDb()
    {
        try {
            $db = \Config\Database::connect();
            $db->initialize();

            $db->query('SELECT 1');

            echo "✅ Connected to database!";
        } catch (\Exception $e) {
            echo "❌ Database connection failed: " . $e->getMessage();
        }
    }

    public function register()
    {
        helper(['form', 'url']);
        $session = session();

        if ($this->request->getMethod() === 'post') {
            dd('POST masuk');
        } else {
            echo "INI GET";
            return view('sign_up');
        }
    //     helper(['form', 'url']);
    //     $session = session();

    //     if ($this->request->getMethod() === 'post') {
    //         $email = $this->request->getPost('email');
    //         $password = $this->request->getPost('password');

    //         if (empty($email) || empty($password)) {
    //             $session->setFlashdata('error', 'Email dan password wajib diisi.');
    //             return redirect()->back();
    //         }

    //         $db = \Config\Database::connect();
    //         $builder = $db->table('users');

    //         if ($builder->getWhere(['email' => $email])->getRow()) {
    //             $session->setFlashdata('error', 'Email sudah digunakan.');
    //             return redirect()->back();
    //         }

    //         $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    //         $inserted = $builder->insert([
    //             'email' => $email,
    //             'password' => $hashedPassword,
    //             'role' => 'sfmio'
    //         ]);

    //         if ($inserted) {
    //             $session->setFlashdata('success', 'Pendaftaran berhasil. Silakan login.');
    //             return redirect()->to('/sign_in');
    //         } else {
    //             $error = $db->error();
    //             $session->setFlashdata('error', 'Gagal daftar: ' . $error['message']);
    //             return redirect()->back();
    //         }
    //     }

    //     return view('sign_up');
    }

}
