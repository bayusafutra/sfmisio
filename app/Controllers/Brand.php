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

    private $apiBaseUrl = 'https://api.wim-bms.com/wismilakapi/Sfms';

    private function getToken()
    {
        $client = \Config\Services::curlrequest();

        $response = $client->post($this->apiBaseUrl . '/getToken/', [
            'headers' => ['Content-Type' => 'application/json'],
            'json' => [
                'username' => 'user-sfm',  // Ganti dengan username
                'password' => 'Wismilak999',  // Ganti dengan password
            ]
        ]);

        $body = json_decode($response->getBody(), true);

        if (isset($body['data']['token'])) {
            return $body['data']['token'];
        } else {
            return null;
        }
    }

    public function index()
    {
        $token = $this->getToken();
        if (!$token) {
            return view('list_brand', ['error' => 'Gagal mendapatkan token']);
        }

        $client = \Config\Services::curlrequest();

        try {
            $response = $client->get($this->apiBaseUrl . '/materialgroup', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Accept'        => 'application/json',
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            return view('list_brand', ['data' => $data]);
        } catch (\Exception $e) {
            return view('list_brand', ['error' => $e->getMessage()]);
        }
    }
}