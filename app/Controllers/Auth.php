<?php

namespace App\Controllers;
use CodeIgniter\Controller;

class Auth extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function testDb()
    {
        try {
            $this->db->initialize();

            $this->db->query('SELECT 1');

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
        $data = [
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => "sfmio",
        ];

        $builder = $this->db->table('users');
        $builder->insert($data);

        return redirect()->route('sign_in')->with('message', 'User saved successfully.');
    }

    public function login()
    {
        $session = session();
        $request = \Config\Services::request();

        $email = $request->getPost('email');
        $password = $request->getPost('password');

        $builder = $this->db->table('users');
        $user = $builder->where('email', $email)->get()->getRowArray();

        if ($user && password_verify($password, $user['password'])) {
            $session->set([
                'user_id'      => $user['id'],
                'email'        => $user['email'],
                'logged_in'   => true,
                'last_activity' => time(),
                'role'          => $user['role'],
                'regional_id'   => $user['regional_id']
            ]);

            return redirect()->route('index_dashboard');
        } else {
            $session->setFlashdata('error', 'Invalid username or password');
            return redirect()->route('sign_in')->withInput();
        }
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->route('sign_in');
    }

}
