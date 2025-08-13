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

    public function dashboard_hje(): string
    {
        $db = \Config\Database::connect();

        $filter_brand = $this->request->getGet('filter_brand');
        $data['filter_brand'] = $filter_brand;

        if ($filter_brand) {
            $builder = $db->table('hje_price hp');
            $builder->join('hje_survey hs', 'hp.hje_survey_id = hs.id');
            $builder->select('COUNT(DISTINCT hs.outlet_id) as total_outlet');
            $builder->where('hp.brand', $filter_brand);
            $query1 = $builder->get();
        } else {
            $builder = $db->table('hje_survey');
            $builder->select('COUNT(DISTINCT outlet_id) as total_outlet');
            $query1 = $builder->get();
        }
        $data['total_outlet'] = $query1->getRow()->total_outlet;

        if ($filter_brand) {
            $data['total_brand'] = 1; 
        } else {
            $builder = $db->table('hje_price');
            $builder->select('COUNT(DISTINCT brand) as total_brand');
            $query2 = $builder->get();
            $data['total_brand'] = $query2->getRow()->total_brand;
        }

        if ($filter_brand) {
            $query2 = $db->query("
                SELECT harga, COUNT(*) AS jumlah
                FROM hje_price
                WHERE brand = ?
                GROUP BY harga
                ORDER BY jumlah DESC
                LIMIT 5
            ", [$filter_brand]);
        } else {
            $query2 = $db->query("
                SELECT harga, COUNT(*) AS jumlah
                FROM hje_price
                GROUP BY harga
                ORDER BY jumlah DESC
                LIMIT 5
            ");
        }
        $data['harga_terbanyak_nasional'] = $query2->getResultArray();

        if ($filter_brand) {
            $query3 = $db->query("
                SELECT harga, COUNT(*) AS jumlah
                FROM hje_price
                WHERE brand = ?
                GROUP BY harga
                ORDER BY jumlah DESC
                LIMIT 5
            ", [$filter_brand]);

            $data['harga_terbanyak_brand'] = [['brand' => $filter_brand, 'harga' => '-', 'jumlah' => '-']] + $query3->getResultArray();
        } else {
            // query original yang menampilkan semua brand
            $query3 = $db->query("
                SELECT hp1.brand, hp1.harga, hp1.jumlah FROM (
                    SELECT brand, harga, COUNT(*) AS jumlah
                    FROM hje_price
                    GROUP BY brand, harga
                ) AS hp1
                INNER JOIN (
                    SELECT brand, MAX(jumlah) AS max_jumlah
                    FROM (
                        SELECT brand, harga, COUNT(*) AS jumlah
                        FROM hje_price
                        GROUP BY brand, harga
                    ) AS sub
                    GROUP BY brand
                ) AS hp2
                ON hp1.brand = hp2.brand AND hp1.jumlah = hp2.max_jumlah
                ORDER BY hp1.brand ASC
            ");
            $data['harga_terbanyak_brand'] = $query3->getResultArray();
        }

        if ($filter_brand) {
            $query4 = $db->query("
                SELECT hp1.regional, hp1.harga, hp1.jumlah
                FROM (
                    SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                    FROM hje_price hp
                    JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                    WHERE hp.brand = ?
                    GROUP BY hs.regional, hp.harga
                ) AS hp1
                INNER JOIN (
                    SELECT regional, MAX(jumlah) AS max_jumlah
                    FROM (
                        SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                        FROM hje_price hp
                        JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                        WHERE hp.brand = ?
                        GROUP BY hs.regional, hp.harga
                    ) AS sub
                    GROUP BY regional
                ) AS hp2
                ON hp1.regional = hp2.regional AND hp1.jumlah = hp2.max_jumlah
                ORDER BY hp1.regional ASC
            ", [$filter_brand, $filter_brand]);
        } else {
            $query4 = $db->query("
                SELECT hp1.regional, hp1.harga, hp1.jumlah
                FROM (
                    SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                    FROM hje_price hp
                    JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                    GROUP BY hs.regional, hp.harga
                ) AS hp1
                INNER JOIN (
                    SELECT regional, MAX(jumlah) AS max_jumlah
                    FROM (
                        SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                        FROM hje_price hp
                        JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                        GROUP BY hs.regional, hp.harga
                    ) AS sub
                    GROUP BY regional
                ) AS hp2
                ON hp1.regional = hp2.regional AND hp1.jumlah = hp2.max_jumlah
                ORDER BY hp1.regional ASC
            ");
        }
        $data['harga_terbanyak_reg'] = $query4->getResultArray();

        $list_brand = $db->query("SELECT DISTINCT brand FROM hje_price ORDER BY brand ASC")->getResultArray();
        $data['list_brand'] = $list_brand;

        return view('dashboard_hje', $data);
    }

    public function hargaTerbanyakPerBrand()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT hp1.brand, hp1.harga, hp1.jumlah FROM (
                SELECT brand, harga, COUNT(*) AS jumlah
                FROM hje_price
                GROUP BY brand, harga
            ) AS hp1
            INNER JOIN (
                SELECT brand, MAX(jumlah) AS max_jumlah
                FROM (
                    SELECT brand, harga, COUNT(*) AS jumlah
                    FROM hje_price
                    GROUP BY brand, harga
                ) AS sub
                GROUP BY brand
            ) AS hp2
            ON hp1.brand = hp2.brand AND hp1.jumlah = hp2.max_jumlah
            ORDER BY hp1.brand ASC
        ");

        $data['harga_terbanyak_brand'] = $query->getResultArray();
    }

    public function hargaTerbanyakNasional()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT harga, COUNT(*) AS jumlah
            FROM hje_price
            GROUP BY harga
            ORDER BY jumlah DESC
            LIMIT 5
        ");

        $data['harga_terbanyak_nasional'] = $query->getResultArray();
    }

    public function hargaTerbanyakPerReg()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT hp1.regional, hp1.harga, hp1.jumlah
            FROM (
                SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                GROUP BY hs.regional, hp.harga
            ) AS hp1
            INNER JOIN (
                SELECT regional, MAX(jumlah) AS max_jumlah
                FROM (
                    SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                    FROM hje_price hp
                    JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                    GROUP BY hs.regional, hp.harga
                ) AS sub
                GROUP BY regional
            ) AS hp2
            ON hp1.regional = hp2.regional AND hp1.jumlah = hp2.max_jumlah
            ORDER BY hp1.regional ASC
        ");

        $data['harga_terbanyak_reg'] = $query->getResultArray();

        dd($data);
    }


    public function getCustomerByCustomerno(string $customerno): string
    {
        $token = $this->getToken();

        if (!$token) {
            return json_encode([
                'success' => false,
                'message' => 'Gagal mendapatkan token',
            ]);
        }

        $client = \Config\Services::curlrequest();

        try {
            if($customerno && substr($customerno, 0, 4) === "3000")
                $response = $client->get($this->apiBaseUrl . '/customer', [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Accept' => 'application/json',
                    ],
                    'query' => [
                        'customerno' => $customerno,
                    ],
                ]);
            else {
                $response = $client->get($this->apiBaseUrl . '/customermimos', [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Accept' => 'application/json',
                    ],
                    'query' => [
                        'customerno' => $customerno,
                    ],
                ]);
            }

            $data = json_decode($response->getBody(), true);

            return json_encode([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return json_encode([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function index_survey_hje(): string
    {
        $db = \Config\Database::connect();

        $search = $this->request->getGet('search');

        $hje_survey = $db->table('hje_survey')
            ->select('hje_survey.*, hje_price.brand, hje_price.jenis_produk, hje_price.harga, YEAR(hje_survey.created_at) AS tahun')
            ->join('hje_price', 'hje_price.hje_survey_id = hje_survey.id');

        if (!empty($search)) {
            $hje_survey->groupStart()
                ->like('hje_price.brand', $search)
                ->orLike('hje_price.jenis_produk', $search)
                ->orLike('hje_survey.outlet_id', $search)
                ->orLike('hje_survey.nama', $search)
                ->orLike('hje_survey.area', $search)
                ->orLike('hje_survey.rayon', $search)
                ->orLike('hje_survey.zona', $search)
                ->groupEnd();
        }

        $hje_survey->orderBy('hje_survey.id', 'DESC');

        $query = $hje_survey->get();
        $result = $query->getResultArray();

        $area = $db->table('area')->select('regional_id, nama')->get();
        $results = $area->getResultArray();

        $areaData = [];
        foreach ($results as $row) {
            $region = $row['regional_id'];
            $name = $row['nama'];
            $areaData[$region][] = $name;
        }

        return view('survey_hje', [
            'data' => $result,
            'error' => null,
            'search' => $search,
            'areaData' => $areaData 
        ]);
    }

    public function list_brand(): string
    {
        $token = $this->getToken();

        if (!$token) {
            return view('list_brand', [
                'error' => 'Gagal mendapatkan token',
                'data' => [],
                'search' => ''
            ]);
        }

        $client = \Config\Services::curlrequest();
        $search = $this->request->getGet('search');

        try {
            $response = $client->get($this->apiBaseUrl . '/materialgroup', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Accept'        => 'application/json',
                ],
            ]);

            $data = json_decode($response->getBody(), true);

            if (!is_array($data)) {
                $data = [];
            }

            if (!empty($search)) {
                $search = strtolower($search);

                $data = array_filter($data, function ($item) use ($search) {
                    $desc = strtolower($item['desc'] ?? '');
                    $kode = strtolower($item['kodematerial'] ?? '');
                    return strpos($desc, $search) !== false || strpos($kode, $search) !== false;
                });

                $data = array_values($data);
            }

            return view('list_brand', [
                'data' => $data,
                'error' => null,
                'search' => $search
            ]);

        } catch (\Exception $e) {
            if ($e instanceof \CodeIgniter\HTTP\Exceptions\HTTPException) {
                log_message('error', 'HTTPException: ' . $e->getMessage());
            } else {
                log_message('error', 'Exception: ' . $e->getMessage());
            }

            return view('list_brand', [
                'error' => $e->getMessage(),
                'data' => [],
                'search' => $search ?? ''
            ]);
        }
    }

    public function list_outlet(): string
    {
        return view('list_outlet');
    }
}
