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
        $hje_selector     = $this->request->getGet('hje_selector');
        $regional_selector = $this->request->getGet('regional_selector');
        $area_selector    = $this->request->getGet('area_selector');

        $data['filter_brand']     = $filter_brand;
        $data['filter_kategori']  = $filter_kategori;
        $data['hje_selector']     = $hje_selector;
        $data['area_selector']    = $area_selector;

        // Atur filter regional sesuai hje_selector
        $filter_regional = null;
        if ($hje_selector === 'regional') {
            if (!empty($regional_selector) && strtolower($regional_selector) !== 'all') {
                $filter_regional = $regional_selector;
            }
        }
        $data['filter_regional'] = $filter_regional;

        // Normalize brand dan kategori filter jika 'All'
        if ($filter_brand === 'All') {
            $filter_brand = null;
        }
        if ($filter_kategori === 'All') {
            $filter_kategori = null;
        }

        // Total outlet dan brand counts (sudah ada sebelumnya)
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
        // Ambil current cycle secara manual
        $currentCycleRow = $db->table('data_cycle')
            ->select('cycle')
            ->where('from_date <=', date('Y-m-d'))
            ->where('to_date >=', date('Y-m-d'))
            ->limit(1)
            ->get()
            ->getRow();

        $currentCycle = $currentCycleRow ? $currentCycleRow->cycle : null;

        if (!$currentCycle) {
            $currentCycle = 0; // default / fallback
        }

        // Ambil week1 untuk current cycle
        $weeksResult = $db->table('data_cycle')
            ->select('week1')
            ->where('cycle', $currentCycle)
            ->get()
            ->getResultArray();

        $weeks = array_column($weeksResult, 'week1');

        if (empty($weeks)) {
            $weeks = ['-1']; // placeholder agar query tidak error
        }

        $weekPlaceholders = implode(',', array_fill(0, count($weeks), '?'));

        // Tentukan filter mana yang aktif
        $filterBrandActive = !empty($filter_brand) && $filter_brand !== 'All';
        $filterKategoriActive = !empty($filter_kategori) && $filter_kategori !== 'All';
        $filterRegionalActive = !empty($filter_regional) && $filter_regional !== 'All';

        if ($filterBrandActive || $filterKategoriActive || $filterRegionalActive) {
            if ($filterRegionalActive) {
                // Filter regional aktif
                $params = [$jenis, $filter_regional];
                $where = "hs.jenis = ? AND hs.regional = ?";

                if ($filterBrandActive) {
                    $where .= " AND hp.brand = ?";
                    $params[] = $filter_brand;
                }
                if ($filterKategoriActive) {
                    $where .= " AND hp.jenis_produk = ?";
                    $params[] = $filter_kategori;
                }

                $sqlTopHargaPerArea = "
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
                    AND hs.week IN ($weekPlaceholders)
                    GROUP BY hp.harga
                ";

                $queryParams = array_merge($params, $weeks);

                $sqlFinal = "SELECT area, harga, jumlah FROM ($sqlTopHargaPerArea) AS ranked WHERE rn = 1 ORDER BY area ASC limit 5";

                $query = $db->query($sqlFinal, $queryParams);
                $hargaTerbanyak = $query->getResultArray();

                // Ambil total outlet per area dengan filter sama
                $builder = $db->table('hje_survey hs')
                    ->select('hs.area, COUNT(DISTINCT hs.outlet_id) AS total_outlet')
                    ->join('hje_price hp', 'hp.hje_survey_id = hs.id')
                    ->where('hs.jenis', $jenis)
                    ->where('hs.regional', $filter_regional)
                    ->whereIn('hs.week', $weeks);

                if ($filterBrandActive) {
                    $builder->where('hp.brand', $filter_brand);
                }
                if ($filterKategoriActive) {
                    $builder->where('hp.jenis_produk', $filter_kategori);
                }
                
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
                // Regional kosong atau 'All' => nasional dengan filter brand & kategori

                $params = [$jenis];
                $where = "hs.jenis = ?";

                if ($filterBrandActive) {
                    $where .= " AND hp.brand = ?";
                    $params[] = $filter_brand;
                }
                if ($filterKategoriActive) {
                    $where .= " AND hp.jenis_produk = ?";
                    $params[] = $filter_kategori;
                }

                $sqlTopHargaNasional = "
                    WITH harga_terbanyak AS (
                        SELECT hp.harga, COUNT(DISTINCT hs.outlet_id) AS jumlah
                        FROM hje_price hp
                        JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                        WHERE $where
                        AND hs.week IN ($weekPlaceholders)
                        GROUP BY hp.harga
                        ORDER BY jumlah DESC, hp.harga ASC
                        LIMIT 5
                    ),
                    total_outlet AS (
                        SELECT COUNT(DISTINCT hs.outlet_id) AS total
                        FROM hje_survey hs
                        WHERE hs.jenis = ?
                        AND hs.week IN ($weekPlaceholders)
                    )
                    SELECT h.harga, h.jumlah, t.total AS total_outlet
                    FROM harga_terbanyak h
                    CROSS JOIN total_outlet t
                ";

                $paramsForQuery = array_merge($params, $weeks, [$jenis], $weeks);

                $query = $db->query($sqlTopHargaNasional, $paramsForQuery);
                $hargaTerbanyakNasional = $query->getResultArray();

                foreach ($hargaTerbanyakNasional as &$row) {
                    $row['persentase'] = $row['total_outlet'] > 0 ? round(($row['jumlah'] / $row['total_outlet']) * 100, 2) : 0;
                }
                unset($row);

                $data['harga_terbanyak_nasional'] = $hargaTerbanyakNasional;
            }
        } else {
            // Tidak ada filter sama sekali, default nasional tanpa filter brand/kategori/regional

            $sql = "
                SELECT hp.harga, COUNT(DISTINCT hs.outlet_id) AS jumlah
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                WHERE hs.jenis = ?
                AND hs.week IN ($weekPlaceholders)
                GROUP BY hp.harga
                ORDER BY jumlah DESC
                LIMIT 5
            ";

            $query = $db->query($sql, array_merge([$jenis], $weeks));
            $hargaTerbanyak = $query->getResultArray();

            $queryTotal = $db->table('hje_survey')
                ->select('COUNT(DISTINCT outlet_id) AS total')
                ->where('jenis', $jenis)
                ->whereIn('week', $weeks)
                ->get();

            $totalOutlet = $queryTotal->getRow()->total ?? 0;

            foreach ($hargaTerbanyak as &$row) {
                $row['total_outlet'] = (int)$totalOutlet;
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
        $sql = "
            WITH current_cycle_id AS (
                SELECT cycle
                FROM data_cycle
                WHERE CURRENT_DATE BETWEEN from_date AND to_date
                LIMIT 1
            ),
            cycle_weeks AS (
                SELECT week1 AS week
                FROM data_cycle
                WHERE cycle = (SELECT cycle FROM current_cycle_id)
            )
            SELECT regional, harga, jumlah FROM (
                SELECT
                    hs.regional,
                    hp.harga,
                    COUNT(DISTINCT hs.outlet_id) AS jumlah,
                    ROW_NUMBER() OVER (
                        PARTITION BY hs.regional 
                        ORDER BY COUNT(DISTINCT hs.outlet_id) DESC, hp.harga ASC
                    ) AS rn
                FROM hje_price hp
                JOIN hje_survey hs ON hp.hje_survey_id = hs.id
                WHERE $where
                AND hs.week IN (SELECT week FROM cycle_weeks)
                GROUP BY hs.regional, hp.harga
            ) sub
            WHERE rn = 1
            ORDER BY regional ASC
        ";

        $query = $db->query($sql, $params);
        $data['harga_terbanyak_reg'] = $query->getResultArray();

        $today = date('Y-m-d');

        $nowCycleRow = $db->query("
            SELECT cycle FROM data_cycle 
            WHERE ? BETWEEN from_date AND to_date 
            LIMIT 1
        ", [$today])->getRow();
        $currentCycle = $nowCycleRow->cycle ?? null;

        $weeks = $db->table('data_cycle')
            ->select('week1')
            ->where('cycle', $currentCycle)
            ->get()
            ->getResultArray();

        $weekList = array_column($weeks, 'week1');

        foreach ($data['harga_terbanyak_reg'] as &$row) {
            $builder = $db->table('hje_survey hs');
            $builder->select('COUNT(DISTINCT hs.outlet_id) AS total');
            $builder->where('hs.regional', $row['regional']);
            $builder->where('hs.jenis', $jenis);
            $builder->whereIn('hs.week', $weekList);

            if (!empty($filter_brand) || !empty($filter_kategori)) {
                $builder->join('hje_price hp', 'hp.hje_survey_id = hs.id');

                if (!empty($filter_brand)) {
                    $builder->where('hp.brand', $filter_brand);
                }

                if (!empty($filter_kategori)) {
                    $builder->where('hp.jenis_produk', $filter_kategori);
                }
            }

            $result = $builder->get()->getRow();
            $row['total_outlet'] = $result ? (int) $result->total : 0;

            $row['persentase'] = $row['total_outlet'] > 0
                ? round(($row['jumlah'] / $row['total_outlet']) * 100, 2)
                : 0;
        }
        unset($row);

        // CHART AREA
        // 1. Ambil cycle saat ini
        // Query TOP 1 harga per area
        $query = $db->query("
            SELECT area, harga, jumlah 
            FROM (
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
            ORDER BY area ASC
        ", $params);

        $chartArea = $query->getResultArray();

        // Hitung total outlet & persentase per area
        foreach ($chartArea as &$row) {
            $builder = $db->table('hje_survey hs')
                ->select('COUNT(DISTINCT hs.outlet_id) AS total')
                ->where('hs.jenis', $jenis)
                ->where('hs.area', $row['area'])
                ->whereIn('hs.week', $weekList);

            if (!empty($filter_brand) || !empty($filter_kategori)) {
                $builder->join('hje_price hp', 'hp.hje_survey_id = hs.id');
                if (!empty($filter_brand)) {
                    $builder->where('hp.brand', $filter_brand);
                }
                if (!empty($filter_kategori)) {
                    $builder->where('hp.jenis_produk', $filter_kategori);
                }
            }

            $result = $builder->get()->getRow();
            $row['total_outlet'] = $result ? (int) $result->total : 0;
            $row['persentase'] = $row['total_outlet'] > 0 
                ? round(($row['jumlah'] / $row['total_outlet']) * 100, 2) 
                : 0;
        }
        unset($row);

        $data['harga_terbanyak_area'] = $chartArea;


        // CHART RAYON (jika area_selector dipilih)
        // 1. Ambil cycle saat ini
        if (!empty($area_selector) && $area_selector !== 'All') {
            $today = date('Y-m-d');
            
            // 1. Ambil cycle saat ini
            $cycleRow = $db->query("
                SELECT cycle FROM data_cycle 
                WHERE ? BETWEEN from_date AND to_date 
                LIMIT 1
            ", [$today])->getRow();
            $currentCycle = $cycleRow->cycle ?? null;

            // 2. Ambil daftar week untuk cycle tersebut
            $weekRows = $db->table('data_cycle')
                ->select('week1')
                ->where('cycle', $currentCycle)
                ->get()
                ->getResultArray();
            $weekList = array_column($weekRows, 'week1');

            // 3. Parameter filter
            $params = [$jenis];
            $where = "hs.jenis = ? AND hs.week IN (" . implode(',', array_fill(0, count($weekList), '?')) . ")";
            $params = array_merge($params, $weekList);

            if (!empty($filter_brand)) {
                $where .= " AND hp.brand = ?";
                $params[] = $filter_brand;
            }
            if (!empty($filter_kategori)) {
                $where .= " AND hp.jenis_produk = ?";
                $params[] = $filter_kategori;
            }

            // 4. Query TOP 1 harga per rayon
            $query = $db->query("
                SELECT r.nama AS rayon,
                    COALESCE(hp_data.harga, 0) AS harga,
                    COALESCE(hp_data.jumlah, 0) AS jumlah
                FROM rayon r
                LEFT JOIN (
                    SELECT hs_rayon.id AS rayon_id,
                        hp.harga,
                        COUNT(DISTINCT hs.outlet_id) AS jumlah,
                        ROW_NUMBER() OVER (
                            PARTITION BY hs_rayon.id 
                            ORDER BY COUNT(DISTINCT hs.outlet_id) DESC, hp.harga ASC
                        ) AS rn
                    FROM hje_survey hs
                    JOIN hje_price hp ON hp.hje_survey_id = hs.id
                    JOIN area a ON hs.area = a.nama
                    JOIN rayon hs_rayon ON a.id = hs_rayon.area_id
                    WHERE a.id = ? AND $where
                    GROUP BY hs_rayon.id, hp.harga
                ) AS hp_data ON r.id = hp_data.rayon_id AND hp_data.rn = 1
                WHERE r.area_id = ?
                ORDER BY r.nama ASC
            ", array_merge([$area_selector], $params, [$area_selector]));

            $chartRayon = $query->getResultArray();

            // 5. Hitung total outlet & persentase per rayon
            foreach ($chartRayon as &$row) {
                $builder = $db->table('hje_survey hs')
                    ->select('COUNT(DISTINCT hs.outlet_id) AS total')
                    ->join('area a', 'hs.area = a.nama')
                    ->join('rayon r', 'a.id = r.area_id')
                    ->join('hje_price hp', 'hp.hje_survey_id = hs.id')
                    ->where('r.nama', $row['rayon'])
                    ->where('a.id', $area_selector)
                    ->where('hs.jenis', $jenis)
                    ->whereIn('hs.week', $weekList);

                if (!empty($filter_brand)) $builder->where('hp.brand', $filter_brand);
                if (!empty($filter_kategori)) $builder->where('hp.jenis_produk', $filter_kategori);

                $result = $builder->get()->getRow();
                $row['total_outlet'] = $result ? (int) $result->total : 0;
                $row['persentase'] = $row['total_outlet'] > 0 
                    ? round(($row['jumlah'] / $row['total_outlet']) * 100, 2) 
                    : 0;
            }
            unset($row);

            $data['chart_area_filtered'] = $chartRayon;
        }

        // Jika ada filter kategori dan bukan 'All'
        if (!empty($filter_kategori) && $filter_kategori !== 'All') {
            $list_brand = $db->query("
                SELECT nama AS brand, jenis
                FROM brand
                WHERE kategori = ?
                ORDER BY 
                    (jenis <> 'wismilak') ASC, 
                    nama ASC
            ", [$filter_kategori])->getResultArray();
        } else {
            $list_brand = $db->query("
                SELECT nama AS brand, jenis
                FROM brand
                ORDER BY 
                    (jenis <> 'wismilak') ASC, 
                    nama ASC
            ")->getResultArray();
        }

        $data['list_brand'] =$list_brand;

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

        $data['jenis'] = $jenis;

        // =====================
        // 1. Data Regional Grosir
        // =====================
        $sqlRegional = "
        WITH top_harga AS (
            SELECT hs.regional,
                hp.brand,
                hp.harga,
                COUNT(DISTINCT hs.outlet_id) AS jumlah,
                ROW_NUMBER() OVER (
                    PARTITION BY hs.regional
                    ORDER BY COUNT(DISTINCT hs.outlet_id) DESC, hp.harga ASC
                ) AS rn
            FROM hje_price hp
            JOIN hje_survey hs ON hp.hje_survey_id = hs.id
            WHERE hs.jenis = 'grosir'
            GROUP BY hs.regional, hp.brand, hp.harga
        )
        SELECT t.regional, 
            t.brand, 
            t.harga, 
            t.jumlah,
            (
                SELECT hb.harga 
                FROM hje_harga_bagi hb 
                WHERE hb.regional = t.regional 
                ORDER BY hb.id DESC 
                LIMIT 1
            ) AS harga_bagi
        FROM top_harga t
        WHERE t.rn = 1
        ORDER BY t.regional ASC
        ";
        $data['data_regional_grosir'] = $db->query($sqlRegional)->getResultArray();


        // =====================
        // 2. Data Area Grosir (regional dipakai sebagai kunci)
        // =====================
        $sqlArea = "
        WITH top_harga_area AS (
            SELECT hs.area,
                hp.brand,
                hp.harga,
                COUNT(DISTINCT hs.outlet_id) AS jumlah,
                ROW_NUMBER() OVER (
                    PARTITION BY hs.area
                    ORDER BY COUNT(DISTINCT hs.outlet_id) DESC, hp.harga ASC
                ) AS rn
            FROM hje_price hp
            JOIN hje_survey hs ON hp.hje_survey_id = hs.id
            WHERE hs.jenis = 'grosir'
            GROUP BY hs.area, hp.brand, hp.harga
        )
        SELECT t.area, 
            t.brand, 
            t.harga, 
            t.jumlah,
            (
                SELECT hb.harga 
                FROM hje_harga_bagi hb
                WHERE hb.regional = (
                    SELECT hs2.regional 
                    FROM hje_survey hs2 
                    WHERE hs2.area = t.area 
                    LIMIT 1
                )
                ORDER BY hb.id DESC 
                LIMIT 1
            ) AS harga_bagi
        FROM top_harga_area t
        WHERE t.rn = 1
        ORDER BY t.area ASC
        ";
        $data['data_area_grosir'] = $db->query($sqlArea)->getResultArray();

        // =====================
        // 3. Data Rayon Grosir (regional dipakai sebagai kunci)
        // =====================
        $data['data_rayon_grosir'] = [];
        if (!empty($area_selector) && $area_selector !== 'All') {

            $sqlRayon = "
            SELECT r.nama AS rayon,
                t.brand, 
                t.harga, 
                t.jumlah,
                (
                    SELECT hb.harga 
                    FROM hje_harga_bagi hb
                    WHERE hb.regional = (
                        SELECT hs2.regional
                        FROM hje_survey hs2
                        JOIN area a2 ON hs2.area = a2.nama
                        WHERE a2.id = r.area_id
                        LIMIT 1
                    )
                    ORDER BY hb.id DESC
                    LIMIT 1
                ) AS harga_bagi
            FROM rayon r
            LEFT JOIN (
                SELECT hs_rayon.id AS rayon_id,
                    hp.brand,
                    hp.harga,
                    COUNT(DISTINCT hs.outlet_id) AS jumlah,
                    ROW_NUMBER() OVER (
                        PARTITION BY hs_rayon.id
                        ORDER BY COUNT(DISTINCT hs.outlet_id) DESC, hp.harga ASC
                    ) AS rn
                FROM hje_survey hs
                JOIN hje_price hp ON hp.hje_survey_id = hs.id
                JOIN area a ON hs.area = a.nama
                JOIN rayon hs_rayon ON a.id = hs_rayon.area_id
                WHERE a.id = ? AND hs.jenis = 'grosir'
                GROUP BY hs_rayon.id, hp.brand, hp.harga
            ) AS t ON r.id = t.rayon_id AND t.rn = 1
            WHERE r.area_id = ?  -- filter rayon sesuai area_selector
            ORDER BY r.nama ASC
            ";

            $data['data_rayon_grosir'] = $db->query($sqlRayon, [$area_selector, $area_selector])->getResultArray();
        }

        return view('dashboard_hje', $data);
    }

    public function getBrandByKategori()
    {
        $kategori = $this->request->getVar('kategori');
        $db = \Config\Database::connect();

        if ($kategori && $kategori !== 'All') {
            // Ambil brand dari tabel 'brand' dengan kategori tertentu
            $brands = $db->query("
                SELECT nama AS brand, jenis
                FROM brand
                WHERE kategori = ?
                ORDER BY (jenis <> 'wismilak') ASC, nama ASC
            ", [$kategori])->getResultArray();
        } else {
            // Ambil semua brand
            $brands = $db->query("
                SELECT nama AS brand, jenis
                FROM brand
                ORDER BY (jenis <> 'wismilak') ASC, nama ASC
            ")->getResultArray();
        }

        // Hanya ambil nama brand
        $brands = array_map(fn($b) => ['brand' => $b['brand']], $brands);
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

        $session = session();
        $user_role = $session->get('role');
        $user_regional = $session->get('regional_id');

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

        if($user_role == "REG")
        {
            $builder->where('hje_survey.regional', $user_regional);
        }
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

    public function dashboard_marketsize()
    {
        $db = \Config\Database::connect();

        // Ambil semua filter dari GET
        $filter_brand     = $this->request->getGet('filter_brand');
        $filter_kategori  = $this->request->getGet('filter_kategori');
        $regionalFilter   = $this->request->getGet('regional_selector');
        $areaFilter       = $this->request->getGet('area_selector');

        $data['filter_brand']    = $filter_brand;
        $data['filter_kategori'] = $filter_kategori;

        // --- Ambil list kategori dan brand untuk dropdown ---
        $list_kategori = $db->query("SELECT DISTINCT jenis_produk FROM hje_price ORDER BY jenis_produk ASC")->getResultArray();
        $data['list_kategori'] = $list_kategori;

        if (!empty($filter_kategori) && $filter_kategori !== 'All') {
            $list_brand = $db->query("
                SELECT nama AS brand, jenis
                FROM brand
                WHERE kategori = ?
                ORDER BY (jenis <> 'wismilak') ASC, nama ASC
            ", [$filter_kategori])->getResultArray();
        } else {
            $list_brand = $db->query("
                SELECT nama AS brand, jenis
                FROM brand
                ORDER BY (jenis <> 'wismilak') ASC, nama ASC
            ")->getResultArray();
        }
        $data['list_brand'] = $list_brand;

        // --- Ambil data area jika ada filter regional ---
        $areas = [];
        if (!empty($regionalFilter) && $regionalFilter !== 'All') {
            $areas = $db->table('area')->where('regional_id', $regionalFilter)->get()->getResult();
        }
        $data['areas'] = $areas;

        // --- TOTAL OUTLET & BRAND ---
        $builder = $db->table('marketsize_survey ms')
                    ->join('marketsize_data md', 'ms.id = md.marketsize_survey_id')
                    ->select('COUNT(DISTINCT ms.kode_cust) AS total_outlet, COUNT(DISTINCT md.brand) AS total_brand');

        // Terapkan semua filter aktif
        if (!empty($regionalFilter) && $regionalFilter !== 'All') $builder->where('ms.regional', $regionalFilter);
        if (!empty($areaFilter) && $areaFilter !== 'All')       $builder->where('ms.area', $areaFilter);
        if (!empty($filter_kategori) && $filter_kategori !== 'All') $builder->where('md.kategori', $filter_kategori);
        if (!empty($filter_brand) && $filter_brand !== 'All')       $builder->where('md.brand', $filter_brand);

        $result = $builder->get()->getRow();
        $data['total_outlet'] = $result->total_outlet ?? 0;
        $data['total_brand']  = $result->total_brand ?? 0;

        // --- DATA PER KATEGORI / LEVEL DINAMIS ---
        $builder = $db->table('marketsize_survey ms')
                    ->join('marketsize_data md', 'ms.id = md.marketsize_survey_id');

        // Terapkan semua filter aktif
        if (!empty($regionalFilter) && $regionalFilter !== 'All') $builder->where('ms.regional', $regionalFilter);
        if (!empty($areaFilter) && $areaFilter !== 'All')       $builder->where('ms.area', $areaFilter);
        if (!empty($filter_kategori) && $filter_kategori !== 'All') $builder->where('md.kategori', $filter_kategori);
        if (!empty($filter_brand) && $filter_brand !== 'All')       $builder->where('md.brand', $filter_brand);

        // Pilih groupBy sesuai level terakhir: area > rayon > brand > kategori > nasional
        $select = 'md.kategori, SUM(md.jumlah) AS total_per_kategori';
        $groupBy = ['md.kategori'];

        if (!empty($areaFilter) && $areaFilter !== 'All') {
            $select = 'ms.rayon, md.kategori, SUM(md.jumlah) AS total_per_kategori';
            $groupBy = ['ms.rayon', 'md.kategori'];
        } elseif (!empty($filter_brand) && $filter_brand !== 'All') {
            $select = 'md.brand, md.kategori, SUM(md.jumlah) AS total_per_kategori';
            $groupBy = ['md.brand', 'md.kategori'];
        } elseif (!empty($filter_kategori) && $filter_kategori !== 'All') {
            $select = 'md.kategori, SUM(md.jumlah) AS total_per_kategori';
            $groupBy = ['md.kategori'];
        } elseif (!empty($regionalFilter) && $regionalFilter !== 'All') {
            $select = 'ms.area, md.kategori, SUM(md.jumlah) AS total_per_kategori';
            $groupBy = ['ms.area', 'md.kategori'];
        }

        $builder->select($select)->groupBy($groupBy);
        $data['dataTable'] = $builder->get()->getResult();

        // --- TOTAL GLOBAL ---
        $builder2 = $db->table('marketsize_survey ms')
                    ->join('marketsize_data md', 'ms.id = md.marketsize_survey_id')
                    ->select('SUM(md.jumlah) AS total_global');

        if (!empty($regionalFilter) && $regionalFilter !== 'All') $builder2->where('ms.regional', $regionalFilter);
        if (!empty($areaFilter) && $areaFilter !== 'All')       $builder2->where('ms.area', $areaFilter);
        if (!empty($filter_kategori) && $filter_kategori !== 'All') $builder2->where('md.kategori', $filter_kategori);
        if (!empty($filter_brand) && $filter_brand !== 'All')       $builder2->where('md.brand', $filter_brand);

        $data['totalGlobal'] = $builder2->get()->getRow()->total_global ?? 0;

        $tableMode = 'nasional'; // default
        if (!empty($areaFilter) && $areaFilter !== 'All') {
            $tableMode = 'area';
        } elseif (!empty($regionalFilter) && $regionalFilter !== 'All') {
            $tableMode = 'regional';
        }

        // --- Kirim ke view ---
        $data['regionalFilter'] = $regionalFilter;
        $data['areaFilter']     = $areaFilter;
        $data['tableMode'] = $tableMode;
        

        return view('dashboard_marketsize', $data);
    }

    

    public function index_survey_marketsize()
    {
        $db = \Config\Database::connect();

        $session = session();
        $user_role = $session->get('role');
        $user_regional = $session->get('regional_id');

        $search = $this->request->getGet('search');
        $date_from = $this->request->getGet('date_from');
        $date_to = $this->request->getGet('date_to');
        $page = max(1, (int) $this->request->getGet('page'));
        $perPage = 50;
        $offset = ($page - 1) * $perPage;

        // Data market size
        $builder = $db->table('marketsize_survey ms');
        $builder->select('
            ms.kode_cust,
            ms.nama_outlet,
            ms.week,
            ms.regional,
            ms.area,
            ms.rayon,
            ms.kecamatan,
            md.jumlah,
            md.satuan,
            md.brand,
            md.kategori,
            YEAR(ms.created_at) as tahun
        ');
        $builder->join('marketsize_data md', 'md.marketsize_survey_id = ms.id', 'left');

        if (!empty($search)) {
            $builder->groupStart()
                ->like('md.brand', $search)
                ->orLike('md.kategori', $search)
                ->orLike('ms.kode_cust', $search)
                ->orLike('ms.nama_outlet', $search)
                ->orLike('ms.area', $search)
                ->orLike('ms.rayon', $search)
                ->orLike('ms.kecamatan', $search)
                ->groupEnd();
        }

        if (!empty($date_from) && !empty($date_to)) {
            try {
                $start = (new \DateTime($date_from))->setTime(0, 0, 0)->format('Y-m-d H:i:s');
                $end = (new \DateTime($date_to))->setTime(23, 59, 59)->format('Y-m-d H:i:s');
                $builder->where('ms.created_at >=', $start)
                        ->where('ms.created_at <=', $end);
            } catch (\Exception $e) {
                // skip
            }
        }

        // Hitung total data
        $total = $builder->countAllResults(false); // false = biar query-nya gak direset

        // Ambil data sesuai page
        $builder->orderBy('ms.id', 'DESC')
                ->limit($perPage, $offset);

        if($user_role == "REG")
        {
            $builder->where('ms.regional', $user_regional);
        }
        $result = $builder->get()->getResultArray();

        $totalPages = ceil($total / $perPage);

        // Data area
        $area = $db->table('area')->select('regional_id, nama')->get()->getResultArray();
        $areaData = [];
        foreach ($area as $row) {
            $areaData[$row['regional_id']][] = $row['nama'];
        }

        // Data rayon
        $rayon = $db->table('rayon')->select('area.nama as nama_area, rayon.nama')
        ->join('area', 'area.id = rayon.area_id')->get()->getResultArray();
        $rayonData = [];
        foreach ($rayon as $row) {
            $rayonData[$row['nama_area']][] = $row['nama'];
        }

        return view('survey_marketsize', [
            'areaData' => $areaData,
            'rayonData' => $rayonData,
            'isEmpty' => count($result) === 0,
            'data' => $result,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function getAreaByRegional()
    {
        $regionalId = $this->request->getGet('regional_id');

        if (empty($regionalId) || $regionalId === 'All') {
            return $this->response->setJSON([]);
        }

        $db = \config\Database::connect();
        $builder = $db->table('area');
        $builder->select('id, nama');
        $builder->where('regional_id', $regionalId);
        $areas = $builder->get()->getResult();

        return $this->response->setJSON($areas);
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

    public function segmentasi_harga()
    {
        $db = \Config\Database::connect();

        $kategori_brand = $this->request->getGet('kategori_brand');
        $search = $this->request->getGet('search');
        $date_from = $this->request->getGet('date_from');
        $date_to = $this->request->getGet('date_to');

        $sql = "
        WITH current_cycle AS (
            SELECT `tahun`, cycle
            FROM data_cycle
            WHERE CURDATE() BETWEEN from_date AND to_date
        ),
        cycle_weeks AS (
            SELECT d.`tahun`, d.week1, d.week2
            FROM data_cycle d
            JOIN current_cycle cc 
            ON d.`tahun` = cc.`tahun` 
            AND d.cycle = cc.cycle
        ),
        data_harga AS (
            SELECT 
                hp.brand,
                hp.jenis_produk,
                hp.harga,
                hs.week,
                YEAR(hs.created_at) AS tahun,
                hs.created_at,
                COUNT(*) AS jumlah,
                CASE
                    WHEN hp.harga BETWEEN 0 AND 14999 THEN 10
                    WHEN hp.harga BETWEEN 15000 AND 19999 THEN 15
                    WHEN hp.harga BETWEEN 20000 AND 24999 THEN 20
                    WHEN hp.harga BETWEEN 25000 AND 29999 THEN 25
                    WHEN hp.harga BETWEEN 30000 AND 34999 THEN 30
                    WHEN hp.harga BETWEEN 35000 AND 39999 THEN 35
                    WHEN hp.harga BETWEEN 40000 AND 44999 THEN 40
                    WHEN hp.harga BETWEEN 45000 AND 49999 THEN 45
                    ELSE 50
                END AS kategori_range,
                RANK() OVER (
                    PARTITION BY hp.brand 
                    ORDER BY COUNT(*) DESC, hp.harga ASC
                ) AS rk
            FROM hje_price hp
            JOIN hje_survey hs ON hs.id = hp.hje_survey_id
            JOIN cycle_weeks cw 
            ON hs.week IN (cw.week1, cw.week2)
            AND YEAR(hs.created_at) = cw.`tahun`
            GROUP BY hp.brand, hp.jenis_produk, hp.harga, hs.week, YEAR(hs.created_at), kategori_range
        )
        SELECT kategori_range, brand, jenis_produk, harga, tahun, week, jumlah, created_at
        FROM data_harga
        WHERE rk = 1
        ";

        // filter kategori_brand
        if(!empty($kategori_brand) && $kategori_brand !== 'All'){
            $sql .= " AND jenis_produk = " . $db->escape($kategori_brand);
        }

        // filter search
        if(!empty($search)){
            $sql .= " AND (brand LIKE " . $db->escape("%{$search}%") . " OR jenis_produk LIKE " . $db->escape("%{$search}%") . ")";
        }

        // filter date optional
        if(!empty($date_from) && !empty($date_to)){
            $sql .= " AND DATE(created_at) BETWEEN " . $db->escape($date_from) . " AND " . $db->escape($date_to);
        }

        $sql .= " ORDER BY kategori_range, harga ASC";

        $query = $db->query($sql);
        $results = $query->getResultArray();

        $groupedData = [];
        foreach ($results as $row) {
            $kategori = $row['kategori_range'];
            if (!isset($groupedData[$kategori])) {
                $groupedData[$kategori] = [];
            }

            $groupedData[$kategori][] = [
                'brand'        => $row['brand'],
                'jenis_produk' => $row['jenis_produk'],
                'harga'        => $row['harga'],
                'tahun'        => $row['tahun'],
                'week'         => $row['week'],
                'jumlah'       => $row['jumlah']
            ];
        }

        $data['harga_per_kategori'] = $groupedData;
        $data['kategori_brand'] = $kategori_brand;
        $data['search'] = $search;
        $data['date_from'] = $date_from;
        $data['date_to'] = $date_to;

        return view('segmentasi_harga', $data);
    }

    public function list_outlet(): string
    {
        return view('list_outlet');
    }
}
