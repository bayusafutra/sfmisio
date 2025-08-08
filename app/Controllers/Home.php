<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function sign_in(): string
    {
        return view('sign_in');
    }

    public function sign_up(): string
    {
        return view('sign_up');
    }

    public function index_dashboard(): string
    {
        return view('dashboard');
    }

    public function index_survey_hje(): string
    {
        $db = \Config\Database::connect();

        $query = $db->table('hje_survey')
            ->select('hje_survey.*, hje_price.brand, hje_price.jenis_produk, hje_price.harga, YEAR(hje_survey.created_at) AS tahun')
            ->join('hje_price', 'hje_price.hje_survey_id = hje_survey.id')
            ->orderBy('hje_survey.id', 'DESC')
            ->orderBy('id', 'desc')
            ->get();

        $result = $query->getResultArray();

        return view('survey_hje', ['data' => $result]);
    }

    private $apiBaseUrl = 'https://api.wim-bms.com/wismilakapi/Sfms';

    private function getToken()
    {
        $session = session();
        $cachedToken = $session->get('sfm_token');

        if ($cachedToken) {
            return $cachedToken;
        }

        $client = \Config\Services::curlrequest();

        try {
            $response = $client->get($this->apiBaseUrl . '/getToken', [
                'query' => [
                    'u' => 'sfms',
                    'p' => 'sfmswismilak999',
                ],
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);

            $body = json_decode($response->getBody(), true);

            if (isset($body['data']['token'])) {
                $token = $body['data']['token'];
                $session->set('sfm_token', $token);
                return $token;
            } else {
                return null;
            }
        } catch (\Exception $e) {
            return null;
        }
    }

    public function list_brand(): string
    {
        $token = $this->getToken();

        if (!$token) {
            return view('list_brand', [
                'error' => 'Gagal mendapatkan token',
                'data' => []
            ]);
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
            return view('list_brand', ['data' => $data, 'error' => null]);
        } catch (\Exception $e) {
            if ($e instanceof \CodeIgniter\HTTP\Exceptions\HTTPException) {
                log_message('error', 'HTTPException: ' . $e->getMessage());
            } else {
                log_message('error', 'Exception: ' . $e->getMessage());
            }

            return view('list_brand', [
                'error' => $e->getMessage(),
                'data' => []
            ]);
        }
    }

    public function list_outlet(): string
    {
        return view('list_outlet');
    }
}
