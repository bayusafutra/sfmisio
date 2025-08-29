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

        $filter_brand     = $this->request->getGet('filter_brand');
        $filter_kategori  = $this->request->getGet('filter_kategori');
        $filter_regional  = $this->request->getGet('regional_selector');
        $hje_selector     = $this->request->getGet('hje_selector');   
        $area_selector     = $this->request->getGet('area_selector');   

        $data['filter_brand']     = $filter_brand;
        $data['filter_kategori']  = $filter_kategori;
        $data['filter_regional']  = $filter_regional;
        $data['hje_selector']     = $hje_selector;
        $data['area_selector']     = $area_selector;

        if ($filter_brand === 'All') {
            $filter_brand = null;
        }
        if ($filter_kategori === 'All') {
            $filter_kategori = null;
        }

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

        // CHART NASIONAL
         if (!empty($filter_brand) || !empty($filter_kategori) || (!empty($filter_regional) && $filter_regional !== 'All')) {

            if (!empty($filter_regional) && $filter_regional !== 'All') {
                $params = [$jenis, $filter_regional];
                $where = "hs.jenis = ? AND hs.regional = ?";

                if (!empty($filter_brand)) {
                    $where .= " AND hp.brand = ?";
                    $params[] = $filter_brand;
                }
                if (!empty($filter_kategori)) {
                    $where .= " AND hp.jenis_produk = ?";
                    $params[] = $filter_kategori;
                }

                $sqlTopHargaPerArea = "
                    SELECT area, harga, jumlah FROM (
                        SELECT 
                            hs.area,
                            hp.harga,
                            COUNT(DISTINCT hs.outlet_id) AS jumlah,
                            ROW_NUMBER() OVER (
                                PARTITION BY hs.area
                                ORDER BY COUNT(DISTINCT hs.outlet_id) DESC, hp.harga ASC
                            ) AS rn
                        FROM hje_price hp
                        JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                        WHERE $where
                        GROUP BY hs.area, hp.harga
                    ) AS ranked
                    WHERE rn = 1
                ";

                $query = $db->query($sqlTopHargaPerArea, $params);
                $hargaTerbanyak = $query->getResultArray();

                $builder = $db->table('hje_survey hs')
                    ->join('hje_price hp', 'hp.hje_survey_id = hs.id')
                    ->select('hs.area, COUNT(DISTINCT hs.outlet_id) AS total_outlet')
                    ->where('hs.jenis', $jenis)
                    ->where('hs.regional', $filter_regional);

                if (!empty($filter_brand)) {
                    $builder->where('hp.brand', $filter_brand);
                }
                if (!empty($filter_kategori)) {
                    $builder->where('hp.jenis_produk', $filter_kategori);
                }

                $builder->groupBy('hs.area');
                $areaTotals = $builder->get()->getResultArray();

                $areaTotalMap = [];
                foreach ($areaTotals as $row) {
                    $areaTotalMap[$row['area']] = (int) $row['total_outlet'];
                }

                foreach ($hargaTerbanyak as &$row) {
                    $totalOutletArea = $areaTotalMap[$row['area']] ?? 0;
                    $row['total_outlet'] = $totalOutletArea;
                    $row['persentase'] = $totalOutletArea > 0 ? round(($row['jumlah'] / $totalOutletArea) * 100, 2) : 0;
                }
                unset($row);

                $data['harga_terbanyak_nasional'] = $hargaTerbanyak;

            } else {
                $sql = "
                    SELECT hp.harga, COUNT(DISTINCT hs.outlet_id) AS jumlah
                    FROM hje_price hp
                    JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                    WHERE hs.jenis = ?
                ";
                $params = [$jenis];

                if (!empty($filter_brand)) {
                    $sql .= " AND hp.brand = ?";
                    $params[] = $filter_brand;
                }
                if (!empty($filter_kategori)) {
                    $sql .= " AND hp.jenis_produk = ?";
                    $params[] = $filter_kategori;
                }

                $sql .= " GROUP BY hp.harga ORDER BY jumlah DESC LIMIT 5";
                $query = $db->query($sql, $params);
                $hargaTerbanyak = $query->getResultArray();

                // Total outlet
                $builder = $db->table('hje_survey hs');
                $builder->join('hje_price hp', 'hp.hje_survey_id = hs.id');
                $builder->select('COUNT(DISTINCT hs.outlet_id) AS total');
                $builder->where('hs.jenis', $jenis);

                if (!empty($filter_brand)) {
                    $builder->where('hp.brand', $filter_brand);
                }
                if (!empty($filter_kategori)) {
                    $builder->where('hp.jenis_produk', $filter_kategori);
                }

                $totalOutlet = $builder->get()->getRow()->total ?? 0;

                foreach ($hargaTerbanyak as &$row) {
                    $row['total_outlet'] = (int) $totalOutlet;
                    $row['persentase'] = $totalOutlet > 0 ? round(($row['jumlah'] / $totalOutlet) * 100, 2) : 0;
                }
                unset($row);

                $data['harga_terbanyak_nasional'] = $hargaTerbanyak;
            }

        } else {
            $query = $db->query("
                SELECT hp.harga, COUNT(DISTINCT hs.outlet_id) AS jumlah
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                WHERE hs.jenis = ?
                GROUP BY hp.harga
                ORDER BY jumlah DESC
                LIMIT 5
            ", [$jenis]);

            $hargaTerbanyak = $query->getResultArray();

            $query = $db->query("SELECT COUNT(DISTINCT outlet_id) AS total FROM hje_survey WHERE jenis = ?", [$jenis]);
            $totalOutlet = $query->getRow()->total ?? 0;

            foreach ($hargaTerbanyak as &$row) {
                $row['total_outlet'] = (int) $totalOutlet;
                $row['persentase'] = $totalOutlet > 0 ? round(($row['jumlah'] / $totalOutlet) * 100, 2) : 0;
            }
            unset($row);

            $data['harga_terbanyak_nasional'] = $hargaTerbanyak;
        }

        if ($filter_brand) {

            // CHART BRAND
            $sql = "
                SELECT hp.harga, hs.week, COUNT(*) AS jumlah
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                WHERE hs.jenis = ? AND hp.brand = ?
            ";
            $params = [$jenis, $filter_brand];

            if ($filter_kategori) {
                $sql .= " AND hp.jenis_produk = ?";
                $params[] = $filter_kategori;
            }
            if ($filter_regional && $filter_regional !== 'All') {
                $sql .= " AND hs.regional = ?";
                $params[] = $filter_regional;
            }

            $sql .= " GROUP BY hs.week, hp.harga
                    ORDER BY hs.week ASC, jumlah DESC
                    LIMIT 10";

            $query = $db->query($sql, $params);
            $data['harga_terbanyak_brand'] = $query->getResultArray();
        } else {
            $sql_kategori_filter = $filter_kategori ? "AND hp.jenis_produk = ?" : "";
            $sql_regional_filter = ($filter_regional && $filter_regional !== 'All') ? "AND hs.regional = ?" : "";

            $params = [$jenis];
            if ($filter_kategori) $params[] = $filter_kategori;
            if ($filter_regional && $filter_regional !== 'All') $params[] = $filter_regional;

            $params = array_merge($params, [$jenis]);
            if ($filter_kategori) $params[] = $filter_kategori;
            if ($filter_regional && $filter_regional !== 'All') $params[] = $filter_regional;

            $query = $db->query("
                SELECT hp1.brand, hp1.harga, hp1.jumlah FROM (
                    SELECT hp.brand, hp.harga, COUNT(*) AS jumlah
                    FROM hje_price hp
                    JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                    WHERE hs.jenis = ? $sql_kategori_filter $sql_regional_filter
                    GROUP BY hp.brand, hp.harga
                ) AS hp1
                INNER JOIN (
                    SELECT brand, MAX(jumlah) AS max_jumlah
                    FROM (
                        SELECT hp.brand, hp.harga, COUNT(*) AS jumlah
                        FROM hje_price hp
                        JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                        WHERE hs.jenis = ? $sql_kategori_filter $sql_regional_filter
                        GROUP BY hp.brand, hp.harga
                    ) AS sub
                    GROUP BY brand
                ) AS hp2
                ON hp1.brand = hp2.brand AND hp1.jumlah = hp2.max_jumlah
                ORDER BY hp1.brand ASC
            ", $params);

            $data['harga_terbanyak_brand'] = $query->getResultArray();
        }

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
        if ($filter_regional && $filter_regional !== 'All') {
                $where .= " AND hs.regional = ?";
                $params[] = $filter_regional;
            }

        // CHART REGIONAL
        $query = $db->query("
            SELECT regional, harga, jumlah FROM (
                SELECT
                    hs.regional,
                    hp.harga,
                    COUNT(DISTINCT hs.outlet_id) AS jumlah,
                    ROW_NUMBER() OVER (PARTITION BY hs.regional ORDER BY COUNT(DISTINCT hs.outlet_id) DESC, hp.harga ASC) AS rn
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                WHERE $where
                GROUP BY hs.regional, hp.harga
            ) sub
            WHERE rn = 1
            ORDER BY regional ASC
        ", $params);

        $data['harga_terbanyak_reg'] = $query->getResultArray();

        foreach ($data['harga_terbanyak_reg'] as &$row) {
            $builder = $db->table('hje_survey hs');
            $builder->select('COUNT(DISTINCT hs.outlet_id) AS total');
            $builder->where('hs.regional', $row['regional']);
            $builder->where('hs.jenis', $jenis); // pastikan $jenis valid

            $result = $builder->get()->getRow();
            $row['total_outlet'] = $result ? (int) $result->total : 0;

            $row['persentase'] = $row['total_outlet'] > 0
                ? round(($row['jumlah'] / $row['total_outlet']) * 100, 2)
                : 0;
        }
        unset($row);

        // CHART AREA
        $query = $db->query("
            SELECT area, harga, jumlah FROM (
                SELECT 
                    hs.area,
                    hp.harga,
                    COUNT(DISTINCT hs.outlet_id) AS jumlah,
                    ROW_NUMBER() OVER (PARTITION BY hs.area ORDER BY COUNT(DISTINCT hs.outlet_id) DESC, hp.harga ASC) AS rn
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                WHERE $where
                GROUP BY hs.area, hp.harga
            ) AS ranked
            WHERE rn = 1
            ORDER BY area ASC
        ", $params);

        $data['harga_terbanyak_area'] = $query->getResultArray();

        foreach ($data['harga_terbanyak_area'] as &$row) {
            $builder = $db->table('hje_survey hs');
            $builder->select('COUNT(DISTINCT hs.outlet_id) AS total');
            $builder->where('hs.area', $row['area']);
            $builder->where('hs.jenis', $jenis);

            $result = $builder->get()->getRow();
            $row['total_outlet'] = $result ? (int) $result->total : 0;

            $row['persentase'] = $row['total_outlet'] > 0
                ? round(($row['jumlah'] / $row['total_outlet']) * 100, 2)
                : 0;
        }
        unset($row);

        // CHART RAYON (jika area_selector dipilih)
        if (!empty($area_selector) && $area_selector !== 'All') {
            // Tambahkan kondisi area_id ke $where
            $where .= " AND a.id = ?";
            $params[] = $area_selector;

            $query = $db->query("
                SELECT rayon, harga, jumlah FROM (
                    SELECT 
                        r.nama AS rayon,
                        hp.harga,
                        COUNT(DISTINCT hs.outlet_id) AS jumlah,
                        ROW_NUMBER() OVER (
                            PARTITION BY r.nama 
                            ORDER BY COUNT(DISTINCT hs.outlet_id) DESC, hp.harga ASC
                        ) AS rn
                    FROM hje_price hp
                    JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                    JOIN area a ON hs.area = a.nama
                    JOIN rayon r ON a.id = r.area_id
                    WHERE $where
                    GROUP BY r.nama, hp.harga
                ) AS ranked
                WHERE rn = 1
                ORDER BY rayon ASC
            ", $params);

            $data['chart_area_filtered'] = $query->getResultArray();

            // Hitung total outlet & persentase untuk masing-masing rayon
            foreach ($data['chart_area_filtered'] as &$row) {
                $builder = $db->table('hje_survey hs');
                $builder->select('COUNT(DISTINCT hs.outlet_id) AS total');
                $builder->join('area a', 'hs.area = a.nama');
                $builder->join('rayon r', 'a.id = r.area_id');
                $builder->where('r.nama', $row['rayon']);
                $builder->where('a.id', $area_selector);
                $builder->where('hs.jenis', $jenis);

                $result = $builder->get()->getRow();
                $row['total_outlet'] = $result ? (int) $result->total : 0;

                $row['persentase'] = $row['total_outlet'] > 0
                    ? round(($row['jumlah'] / $row['total_outlet']) * 100, 2)
                    : 0;
            }
            unset($row);
        }

        if ($filter_kategori || $filter_kategori !== 'All') {
            $list_brand = $db->query("SELECT DISTINCT brand FROM hje_price WHERE jenis_produk = ? ORDER BY brand ASC", [$filter_kategori])->getResultArray();
        } else {
            $list_brand = $db->query("SELECT DISTINCT brand FROM hje_price ORDER BY brand ASC")->getResultArray();
        }
        $data['list_brand'] = $list_brand;

        $list_kategori = $db->query("SELECT DISTINCT jenis_produk FROM hje_price ORDER BY jenis_produk ASC")->getResultArray();
        $data['list_kategori'] = $list_kategori;

        if ($filter_regional && $filter_regional !== 'All') {
            $list_area = $db->query("
                SELECT DISTINCT area.nama AS nama, area.id
                FROM area
                JOIN regional ON regional.id = area.regional_id
                WHERE regional.id = ?
                ORDER BY area.nama ASC
            ", [$filter_regional])->getResultArray();
        } else {
            $list_area = $db->query("SELECT DISTINCT nama, id FROM area ORDER BY nama ASC")->getResultArray();
        }
        $data['list_area'] = $list_area;

        //CHART REGIONAL DAN AREA
        if ($hje_selector === 'regional') {
            $data['chart_area'] = $data['harga_terbanyak_area'];
        } else {
            $data['chart_regional'] = $data['harga_terbanyak_reg'];
        }

        return view('dashboard_hje', $data);
    }

    public function getBrandByKategori()
    {
        $kategori = $this->request->getVar('kategori');

        $db = \Config\Database::connect();

        if ($kategori && $kategori !== 'All') {
            $brands = $db->query("SELECT DISTINCT brand FROM hje_price WHERE jenis_produk = ? ORDER BY brand ASC", [$kategori])->getResultArray();
        } else {
            $brands = $db->query("SELECT DISTINCT brand FROM hje_price ORDER BY brand ASC")->getResultArray();
        }

        return $this->response->setJSON($brands);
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
        $page = max(1, (int) $this->request->getGet('page'));
        $perPage = 50;
        $offset = ($page - 1) * $perPage;


        $builder = $db->table('hje_survey')
            ->select('hje_survey.*, hje_price.brand, hje_price.jenis_produk, hje_price.harga, YEAR(hje_survey.created_at) AS tahun')
            ->join('hje_price', 'hje_price.hje_survey_id = hje_survey.id');

        if (!empty($search)) {
            $builder->groupStart()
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
                $builder->where('hje_survey.created_at >=', $start)
                        ->where('hje_survey.created_at <=', $end);
            } catch (\Exception $e) {
                // skip
            }
        }

        if (!empty($jenis_survey) && $jenis_survey !== 'All') {
            $builder->where('hje_survey.jenis', $jenis_survey);
        }

        // Hitung total data
        $total = $builder->countAllResults(false); // false = biar query-nya gak direset

        // Ambil data sesuai page
        $builder->orderBy('hje_survey.id', 'DESC')
                ->limit($perPage, $offset);
        $result = $builder->get()->getResultArray();

        $totalPages = ceil($total / $perPage);

        // Data area
        $area = $db->table('area')->select('regional_id, nama')->get()->getResultArray();
        $areaData = [];
        foreach ($area as $row) {
            $areaData[$row['regional_id']][] = $row['nama'];
        }

        return view('survey_hje', [
            'data' => $result,
            'page' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'jenis_survey' => $jenis_survey,
            'date_from' => $date_from,
            'date_to' => $date_to,
            'areaData' => $areaData,
            'isEmpty' => count($result) === 0,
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

    public function add_brand()
    {
        $kode_brand     = $this->request->getPost('kode_brand');
        $nama_brand     = $this->request->getPost('nama_brand');
        $kategori_brand = $this->request->getPost('kategori_brand');
        $jenis_brand    = $this->request->getPost('jenis_brand');

        $db = \Config\Database::connect();
        $builder = $db->table('brand');

        $builder->insert([
            'kode'     => $kode_brand,
            'nama_sap'     => $nama_brand,
            'nama'     => $nama_brand,
            'kategori' => $kategori_brand,
            'jenis'    => $jenis_brand,
        ]);

        return redirect()->back()->with('success', 'Brand berhasil ditambahkan.');
    }

    public function list_outlet(): string
    {
        return view('list_outlet');
    }
}
