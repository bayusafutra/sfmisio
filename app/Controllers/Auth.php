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

    public function sign_up()
    {
        return view('sign_up');
    }

    public function register()
    {
        $db = \Config\Database::connect();

        $data = [
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => "sfmio",
        ];

        $builder = $db->table('users');
        $builder->insert($data);

        return redirect()->route('sign_in')->with('message', 'User saved successfully.');
    }

}
