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

    public function dashboard_hje(string $jenis = 'retail'): string
    {
        $db = \Config\Database::connect();

        $filter_brand    = $this->request->getGet('filter_brand');
        $filter_kategori = $this->request->getGet('filter_kategori');

        $data['filter_brand']    = $filter_brand;
        $data['filter_kategori'] = $filter_kategori;
        $data['jenis']           = $jenis;

        // Total Outlet
        if ($filter_brand || $filter_kategori) {
            $builder = $db->table('hje_price hp');
            $builder->join('hje_survey hs', 'hp.hje_survey_id = hs.id');
            $builder->select('COUNT(DISTINCT hs.outlet_id) as total_outlet');
            $builder->where('hs.jenis', $jenis);
            if ($filter_brand) {
                $builder->where('hp.brand', $filter_brand);
            }
            if ($filter_kategori) {
                $builder->where('hp.jenis_produk', $filter_kategori);
            }
            $query = $builder->get();
        } else {
            $builder = $db->table('hje_survey');
            $builder->select('COUNT(DISTINCT outlet_id) as total_outlet');
            $builder->where('jenis', $jenis);
            $query = $builder->get();
        }
        $data['total_outlet'] = $query->getRow()->total_outlet;

        // Total Brand
        if ($filter_brand) {
            $data['total_brand'] = 1;
        } else {
            $builder = $db->table('hje_price hp');
            $builder->join('hje_survey hs', 'hp.hje_survey_id = hs.id');
            $builder->select('COUNT(DISTINCT hp.brand) as total_brand');
            $builder->where('hs.jenis', $jenis);
            if ($filter_kategori) {
                $builder->where('hp.jenis_produk', $filter_kategori);
            }
            $query = $builder->get();
            $data['total_brand'] = $query->getRow()->total_brand;
        }

        // Harga Terbanyak Nasional
        if ($filter_brand || $filter_kategori) {
            $sql = "
                SELECT hp.harga, COUNT(*) AS jumlah
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                WHERE hs.jenis = ?
            ";
            $params = [$jenis];

            if ($filter_brand) {
                $sql .= " AND hp.brand = ?";
                $params[] = $filter_brand;
            }
            if ($filter_kategori) {
                $sql .= " AND hp.jenis_produk = ?";
                $params[] = $filter_kategori;
            }

            $sql .= " GROUP BY hp.harga ORDER BY jumlah DESC LIMIT 5";
            $query = $db->query($sql, $params);
        } else {
            $query = $db->query("
                SELECT hp.harga, COUNT(*) AS jumlah
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                WHERE hs.jenis = ?
                GROUP BY hp.harga
                ORDER BY jumlah DESC
                LIMIT 5
            ", [$jenis]);
        }
        $data['harga_terbanyak_nasional'] = $query->getResultArray();

        // Harga Terbanyak by Brand
        if ($filter_brand) {
            $sql = "
                SELECT hp.harga, COUNT(*) AS jumlah
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                WHERE hs.jenis = ? AND hp.brand = ?
            ";
            $params = [$jenis, $filter_brand];

            if ($filter_kategori) {
                $sql .= " AND hp.jenis_produk = ?";
                $params[] = $filter_kategori;
            }

            $sql .= " GROUP BY hp.harga ORDER BY jumlah DESC LIMIT 5";
            $query = $db->query($sql, $params);
            $data['harga_terbanyak_brand'] = $query->getResultArray();
        } else {
            $sql_kategori_filter = $filter_kategori ? "AND hp.jenis_produk = ?" : "";
            $params = $filter_kategori ? [$jenis, $filter_kategori, $jenis, $filter_kategori] : [$jenis, $jenis];

            $query = $db->query("
                SELECT hp1.brand, hp1.harga, hp1.jumlah FROM (
                    SELECT hp.brand, hp.harga, COUNT(*) AS jumlah
                    FROM hje_price hp
                    JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                    WHERE hs.jenis = ? $sql_kategori_filter
                    GROUP BY hp.brand, hp.harga
                ) AS hp1
                INNER JOIN (
                    SELECT brand, MAX(jumlah) AS max_jumlah
                    FROM (
                        SELECT hp.brand, hp.harga, COUNT(*) AS jumlah
                        FROM hje_price hp
                        JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                        WHERE hs.jenis = ? $sql_kategori_filter
                        GROUP BY hp.brand, hp.harga
                    ) AS sub
                    GROUP BY brand
                ) AS hp2
                ON hp1.brand = hp2.brand AND hp1.jumlah = hp2.max_jumlah
                ORDER BY hp1.brand ASC
            ", $params);
            $data['harga_terbanyak_brand'] = $query->getResultArray();
        }

        // Harga Terbanyak by Regional
        $where = "hs.jenis = ?";
        $params = [$jenis];

        if ($filter_brand) {
            $where .= " AND hp.brand = ?";
            $params[] = $filter_brand;
        }
        if ($filter_kategori) {
            $where .= " AND hp.jenis_produk = ?";
            $params[] = $filter_kategori;
        }

        $query = $db->query("
            SELECT hp1.regional, hp1.harga, hp1.jumlah
            FROM (
                SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                WHERE $where
                GROUP BY hs.regional, hp.harga
            ) AS hp1
            INNER JOIN (
                SELECT regional, MAX(jumlah) AS max_jumlah
                FROM (
                    SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                    FROM hje_price hp
                    JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                    WHERE $where
                    GROUP BY hs.regional, hp.harga
                ) AS sub
                GROUP BY regional
            ) AS hp2
            ON hp1.regional = hp2.regional AND hp1.jumlah = hp2.max_jumlah
            ORDER BY hp1.regional ASC
        ", array_merge($params, $params));
        $data['harga_terbanyak_reg'] = $query->getResultArray();

        // List Brand (dari hje_price saja)
        if ($filter_kategori) {
            $list_brand = $db->query("SELECT DISTINCT brand FROM hje_price WHERE jenis_produk = ? ORDER BY brand ASC", [$filter_kategori])->getResultArray();
        } else {
            $list_brand = $db->query("SELECT DISTINCT brand FROM hje_price ORDER BY brand ASC")->getResultArray();
        }
        $data['list_brand'] = $list_brand;

        // List Kategori
        $list_kategori = $db->query("SELECT DISTINCT jenis_produk FROM hje_price ORDER BY jenis_produk ASC")->getResultArray();
        $data['list_kategori'] = $list_kategori;

        return view('dashboard_hje', $data);
    }

    public function dashboard_hje_grosir(): string
    {
        $db = \Config\Database::connect();

        $filter_brand = $this->request->getGet('filter_brand');
        $filter_kategori = $this->request->getGet('filter_kategori');

        $data['filter_brand'] = $filter_brand;
        $data['filter_kategori'] = $filter_kategori;

        $jenis = 'grosir';

        if ($filter_brand || $filter_kategori) {
            $builder = $db->table('hje_price hp');
            $builder->join('hje_survey hs', 'hp.hje_survey_id = hs.id');
            $builder->select('COUNT(DISTINCT hs.outlet_id) as total_outlet');
            $builder->where('hs.jenis', $jenis);
            if ($filter_brand) {
                $builder->where('hp.brand', $filter_brand);
            }
            if ($filter_kategori) {
                $builder->where('hp.jenis_produk', $filter_kategori);
            }
            $query1 = $builder->get();
        } else {
            $builder = $db->table('hje_survey');
            $builder->select('COUNT(DISTINCT outlet_id) as total_outlet');
            $builder->where('jenis', $jenis);
            $query1 = $builder->get();
        }
        $data['total_outlet'] = $query1->getRow()->total_outlet;

        if ($filter_brand) {
            $data['total_brand'] = 1;
        } else {
            $builder = $db->table('hje_price hp');
            $builder->select('COUNT(DISTINCT hp.brand) as total_brand');
            if ($filter_kategori) {
                $builder->where('hp.jenis_produk', $filter_kategori);
            }
            $query2 = $builder->get();
            $data['total_brand'] = $query2->getRow()->total_brand;
        }

        if ($filter_brand || $filter_kategori) {
            $sql = "
                SELECT harga, COUNT(*) AS jumlah
                FROM hje_price
                WHERE 1=1
            ";
            $params = [];
            if ($filter_brand) {
                $sql .= " AND brand = ?";
                $params[] = $filter_brand;
            }
            if ($filter_kategori) {
                $sql .= " AND jenis_produk = ?";
                $params[] = $filter_kategori;
            }
            $sql .= " GROUP BY harga ORDER BY jumlah DESC LIMIT 5";
            $query2 = $db->query($sql, $params);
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
            $sql = "
                SELECT harga, COUNT(*) AS jumlah
                FROM hje_price
                WHERE brand = ?
            ";
            $params = [$filter_brand];
            if ($filter_kategori) {
                $sql .= " AND jenis_produk = ?";
                $params[] = $filter_kategori;
            }
            $sql .= " GROUP BY harga ORDER BY jumlah DESC LIMIT 5";
            $query3 = $db->query($sql, $params);
            $data['harga_terbanyak_brand'] = $query3->getResultArray();
        } else {
            $query3 = $db->query("
                SELECT hp1.brand, hp1.harga, hp1.jumlah FROM (
                    SELECT brand, harga, COUNT(*) AS jumlah
                    FROM hje_price
                    " . ($filter_kategori ? "WHERE jenis_produk = ?" : "") . "
                    GROUP BY brand, harga
                ) AS hp1
                INNER JOIN (
                    SELECT brand, MAX(jumlah) AS max_jumlah
                    FROM (
                        SELECT brand, harga, COUNT(*) AS jumlah
                        FROM hje_price
                        " . ($filter_kategori ? "WHERE jenis_produk = ?" : "") . "
                        GROUP BY brand, harga
                    ) AS sub
                    GROUP BY brand
                ) AS hp2
                ON hp1.brand = hp2.brand AND hp1.jumlah = hp2.max_jumlah
                ORDER BY hp1.brand ASC
            ", $filter_kategori ? [$filter_kategori, $filter_kategori] : []);
            $data['harga_terbanyak_brand'] = $query3->getResultArray();
        }

        if ($filter_brand || $filter_kategori) {
            $where = " AND hs.jenis = 'grosir'";
            $params = [];

            if ($filter_brand) {
                $where .= " AND hp.brand = ?";
                $params[] = $filter_brand;
            }
            if ($filter_kategori) {
                $where .= " AND hp.jenis_produk = ?";
                $params[] = $filter_kategori;
            }

            $query4 = $db->query("
                SELECT hp1.regional, hp1.harga, hp1.jumlah
                FROM (
                    SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                    FROM hje_price hp
                    JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                    WHERE 1=1 $where
                    GROUP BY hs.regional, hp.harga
                ) AS hp1
                INNER JOIN (
                    SELECT regional, MAX(jumlah) AS max_jumlah
                    FROM (
                        SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                        FROM hje_price hp
                        JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                        WHERE 1=1 $where
                        GROUP BY hs.regional, hp.harga
                    ) AS sub
                    GROUP BY regional
                ) AS hp2
                ON hp1.regional = hp2.regional AND hp1.jumlah = hp2.max_jumlah
                ORDER BY hp1.regional ASC
            ", array_merge($params, $params));
        } else {
            $query4 = $db->query("
                SELECT hp1.regional, hp1.harga, hp1.jumlah
                FROM (
                    SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                    FROM hje_price hp
                    JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                    WHERE hs.jenis = 'grosir'
                    GROUP BY hs.regional, hp.harga
                ) AS hp1
                INNER JOIN (
                    SELECT regional, MAX(jumlah) AS max_jumlah
                    FROM (
                        SELECT hs.regional, hp.harga, COUNT(*) AS jumlah
                        FROM hje_price hp
                        JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                        WHERE hs.jenis = 'grosir'
                        GROUP BY hs.regional, hp.harga
                    ) AS sub
                    GROUP BY regional
                ) AS hp2
                ON hp1.regional = hp2.regional AND hp1.jumlah = hp2.max_jumlah
                ORDER BY hp1.regional ASC
            ");
        }
        $data['harga_terbanyak_reg'] = $query4->getResultArray();

        if ($filter_kategori) {
            $list_brand = $db->query("SELECT DISTINCT brand FROM hje_price WHERE jenis_produk = ? ORDER BY brand ASC", [$filter_kategori])->getResultArray();
        } else {
            $list_brand = $db->query("SELECT DISTINCT brand FROM hje_price ORDER BY brand ASC")->getResultArray();
        }
        $data['list_brand'] = $list_brand;

        $list_kategori = $db->query("SELECT DISTINCT jenis_produk FROM hje_price ORDER BY jenis_produk ASC")->getResultArray();
        $data['list_kategori'] = $list_kategori;

        return view('dashboard_hje_grosir', $data);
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
        $jenis_survey = $this->request->getGet('jenis_survey');
        $date_from = $this->request->getGet('date_from');
        $date_to = $this->request->getGet('date_to');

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

        if (!empty($date_from) && !empty($date_to)) {
            try {
                $start = (new \DateTime($date_from))->setTime(0, 0, 0)->format('Y-m-d H:i:s');
                $end = (new \DateTime($date_to))->setTime(23, 59, 59)->format('Y-m-d H:i:s');

                $hje_survey->where('hje_survey.created_at >=', $start)
                        ->where('hje_survey.created_at <=', $end);
            } catch (\Exception $e) {
                // Jika date tidak valid, skip filter
            }
        }

        if (!empty($jenis_survey) && $jenis_survey !== 'All') {
            $hje_survey->where('hje_survey.jenis', $jenis_survey);
        }

        $hje_survey->orderBy('hje_survey.id', 'DESC');
        $result = $hje_survey->get()->getResultArray();

        $area = $db->table('area')->select('regional_id, nama')->get();
        $results = $area->getResultArray();

        $isEmpty = count($result) === 0;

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
            'jenis_survey' => $jenis_survey,
            'date_from' => $date_from,
            'date_to' => $date_to,
            'areaData' => $areaData,
            'isEmpty'   => $isEmpty,
            'message' => session()->getFlashdata('error_message'),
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
