<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Style;
use Config\Database;
use \DateTime;
use \DateInterval;
use \DatePeriod;

class File extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function export_template_hje()
    {
        $request = \Config\Services::request();
        $db = db_connect();

        $jenis_survey = $request->getGet('jenis_survey');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $regional = $request->getGet('regional');
        $area = $request->getGet('area');
        $rayonQuery = $db->query("
            SELECT r.nama 
            FROM rayon r
            JOIN area a ON r.area_id = a.id
            WHERE a.nama = ?
        ", [$area]);
        $rayons = $rayonQuery->getResultArray();
        $rayons = $rayonQuery->getResultArray();
        $week = $request->getGet('week');

        if ($jenis_survey == 'Retail') {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'SURVEY HJE RETAIL BY AREA');
            $sheet->setCellValue('A2', 'Regional :');
            $sheet->mergeCells('A2:B2');
            $sheet->setCellValue('C2', $regional);
            $sheet->setCellValue('A3', 'Area :');
            $sheet->mergeCells('A3:B3');
            $sheet->setCellValue('C3', $area);
            $sheet->setCellValue('A4', 'Periode Survey :');
            $sheet->mergeCells('A4:B4');
            $sheet->setCellValue('C4', $week);

            $sheet->setCellValue('A6', 'NO');
            $sheet->mergeCells('A6:A7');
            $sheet->setCellValue('B6', 'NAMA RAYON');
            $sheet->mergeCells('B6:B7');
            $sheet->setCellValue('C6', 'KODE CUSTOMER');
            $sheet->mergeCells('C6:C7');
            $sheet->setCellValue('D6', 'NAMA OUTLET');
            $sheet->mergeCells('D6:D7');
            $sheet->setCellValue('E6', 'ZONA');
            $sheet->mergeCells('E6:E7');

            $db = db_connect();

            $query = $db->query("
                SELECT nama, kategori, jenis 
                FROM brand
                ORDER BY 
                    FIELD(kategori, 'SKM HT', 'SKM LT', 'SKT'),
                    FIELD(jenis, 'wismilak', 'kompetitor'),
                    nama ASC
            ");
            $brands = $query->getResultArray();

            $startColIndex = Coordinate::columnIndexFromString('F');
            $currentCol = $startColIndex;
            $prevKategori = '';
            $kategoriStartCol = $currentCol;

            foreach ($brands as $brand) {
                $colLetter = Coordinate::stringFromColumnIndex($currentCol);
                $sheet->setCellValue($colLetter . '7', $brand['nama']);

                if ($brand['kategori'] !== $prevKategori && $prevKategori !== '') {
                    $startLetter = Coordinate::stringFromColumnIndex($kategoriStartCol);
                    $endLetter = Coordinate::stringFromColumnIndex($currentCol - 1);
                    $sheet->setCellValue($startLetter . '6', $prevKategori);
                    $sheet->mergeCells("$startLetter" . "6:$endLetter" . "6");
                    $kategoriStartCol = $currentCol;
                }

                $prevKategori = $brand['kategori'];
                $currentCol++;
            }

            if ($prevKategori !== '') {
                $startLetter = Coordinate::stringFromColumnIndex($kategoriStartCol);
                $endLetter = Coordinate::stringFromColumnIndex($currentCol - 1);
                $sheet->setCellValue($startLetter . '6', $prevKategori);
                $sheet->mergeCells("$startLetter" . "6:$endLetter" . "6");
            }

            $endColLetter = Coordinate::stringFromColumnIndex($currentCol - 1);

            $styleArray = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000'],
                    ],
                ],
            ];

            $sheet->getStyle('A8:DF128')->applyFromArray($styleArray);

            $rowNumber = 8;
            $no = 1;

            foreach ($rayons as $rayon) {
                for ($i = 0; $i < 20; $i++) {
                    $sheet->setCellValue('A' . $rowNumber, $no);
                    $sheet->setCellValue('B' . $rowNumber, $rayon['nama']);
                    $rowNumber++;
                    $no++;
                }
            }

            $sheet->getStyle("A6:$endColLetter" . "7")->applyFromArray($styleArray);
            $sheet->getStyle("A6:$endColLetter" . "7")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER)
                ->setWrapText(true);
            $sheet->getStyle("A1:$endColLetter" . "7")->getFont()->setBold(true);

            $sheet->getStyle('A2:A4')->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFE0FFE0');

            $sheet->getStyle('A6:E7')->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF0E4C92');
            $sheet->getStyle('A6:E7')->getFont()->setColor(new Color('FFFFFFFF'));

            $sheet->getStyle("F6:$endColLetter" . "6")->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF000000');
            $sheet->getStyle("F6:$endColLetter" . "6")->getFont()->setColor(new Color('FFFFFFFF'));

            $sheet->getColumnDimension('A')->setWidth(5);
            $sheet->getColumnDimension('B')->setWidth(15);
            $sheet->getColumnDimension('C')->setWidth(15);
            $sheet->getColumnDimension('D')->setWidth(30);
            $sheet->getColumnDimension('E')->setWidth(15);

            for ($col = $startColIndex; $col < $currentCol; $col++) {
                $colLetter = Coordinate::stringFromColumnIndex($col);
                $sheet->getColumnDimension($colLetter)->setWidth(15);
            }

            $writer = new Xlsx($spreadsheet);
            $filename = 'Survey_HJE_Retail_R' . $regional . '_' . $area . '_W' . $week . '.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header("Content-Disposition: attachment; filename=\"$filename\"");
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        }
        else if($jenis_survey == "Grosir") {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'SURVEY HJE GROSIR BY RAYON');
            $sheet->setCellValue('A2', 'Regional :');
            $sheet->mergeCells('A2:B2');
            $sheet->setCellValue('C2', $regional);
            $sheet->setCellValue('A3', 'Area :');
            $sheet->mergeCells('A3:B3');
            $sheet->setCellValue('C3', $area);
            $sheet->setCellValue('A4', 'Periode Survey :');
            $sheet->mergeCells('A4:B4');
            $sheet->setCellValue('C4', $week);

            $sheet->setCellValue('A6', 'NO');
            $sheet->mergeCells('A6:A7');
            $sheet->setCellValue('B6', 'NAMA RAYON');
            $sheet->mergeCells('B6:B7');
            $sheet->setCellValue('C6', 'KODE CUSTOMER');
            $sheet->mergeCells('C6:C7');
            $sheet->setCellValue('D6', 'NAMA OUTLET');
            $sheet->mergeCells('D6:D7');
            $sheet->setCellValue('E6', 'ZONA');
            $sheet->mergeCells('E6:E7');

            $db = db_connect();

            $query = $db->query("
                SELECT nama, kategori, jenis 
                FROM brand
                ORDER BY 
                    FIELD(kategori, 'SKM HT', 'SKM LT', 'SKT'),
                    FIELD(jenis, 'wismilak', 'kompetitor'),
                    nama ASC
            ");
            $brands = $query->getResultArray();

            $startColIndex = Coordinate::columnIndexFromString('F');
            $currentCol = $startColIndex;
            $prevKategori = '';
            $kategoriStartCol = $currentCol;

            foreach ($brands as $brand) {
                $colLetter = Coordinate::stringFromColumnIndex($currentCol);
                $sheet->setCellValue($colLetter . '7', $brand['nama']);

                if ($brand['kategori'] !== $prevKategori && $prevKategori !== '') {
                    $startLetter = Coordinate::stringFromColumnIndex($kategoriStartCol);
                    $endLetter = Coordinate::stringFromColumnIndex($currentCol - 1);
                    $sheet->setCellValue($startLetter . '6', $prevKategori);
                    $sheet->mergeCells("$startLetter" . "6:$endLetter" . "6");
                    $kategoriStartCol = $currentCol;
                }

                $prevKategori = $brand['kategori'];
                $currentCol++;
            }

            if ($prevKategori !== '') {
                $startLetter = Coordinate::stringFromColumnIndex($kategoriStartCol);
                $endLetter = Coordinate::stringFromColumnIndex($currentCol - 1);
                $sheet->setCellValue($startLetter . '6', $prevKategori);
                $sheet->mergeCells("$startLetter" . "6:$endLetter" . "6");
            }

            $endColLetter = Coordinate::stringFromColumnIndex($currentCol - 1);

            $styleArray = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000'],
                    ],
                ],
            ];

            $sheet->getStyle('A8:DF128')->applyFromArray($styleArray);

            $rowNumber = 8;
            $no = 1;

            foreach ($rayons as $rayon) {
                for ($i = 0; $i < 20; $i++) {
                    $sheet->setCellValue('A' . $rowNumber, $no); // No
                    $sheet->setCellValue('B' . $rowNumber, $rayon['nama']); // Nama Rayon
                    $rowNumber++;
                    $no++;
                }
            }

            $sheet->getStyle("A6:$endColLetter" . "7")->applyFromArray($styleArray);
            $sheet->getStyle("A6:$endColLetter" . "7")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER)
                ->setWrapText(true);
            $sheet->getStyle("A1:$endColLetter" . "7")->getFont()->setBold(true);

            $sheet->getStyle('A2:A4')->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFE0FFE0');

            $sheet->getStyle('A6:E7')->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF0E4C92');
            $sheet->getStyle('A6:E7')->getFont()->setColor(new Color('FFFFFFFF'));

            $sheet->getStyle("F6:$endColLetter" . "6")->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF000000');
            $sheet->getStyle("F6:$endColLetter" . "6")->getFont()->setColor(new Color('FFFFFFFF'));

            $sheet->getColumnDimension('A')->setWidth(5);
            $sheet->getColumnDimension('B')->setWidth(15);
            $sheet->getColumnDimension('C')->setWidth(15);
            $sheet->getColumnDimension('D')->setWidth(30);
            $sheet->getColumnDimension('E')->setWidth(15);

            for ($col = $startColIndex; $col < $currentCol; $col++) {
                $colLetter = Coordinate::stringFromColumnIndex($col);
                $sheet->getColumnDimension($colLetter)->setWidth(15);
            }

            $writer = new Xlsx($spreadsheet);
            $filename = 'Survey_HJE_Grosir_R' . $regional . '_' . $area . '_W' . $week . '.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header("Content-Disposition: attachment; filename=\"$filename\"");
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        }   
        else if($jenis_survey == "HargaBagi")
        {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'HARGA BAGI BY BRAND');
            $sheet->setCellValue('A2', 'Regional :');
            $sheet->mergeCells('A2:B2');
            $sheet->setCellValue('C2', $regional);
            $sheet->setCellValue('A3', 'Periode Survey :');
            $sheet->mergeCells('A3:B3');
            $sheet->setCellValue('C3', $week);

            $db = db_connect();

            $query = $db->query("
                SELECT nama, kategori, jenis 
                FROM brand
                ORDER BY 
                    FIELD(kategori, 'SKM HT', 'SKM LT', 'SKT'),
                    FIELD(jenis, 'wismilak', 'kompetitor'),
                    nama ASC
            ");
            $brands = $query->getResultArray();

            $startColIndex = Coordinate::columnIndexFromString('A');
            $currentCol = $startColIndex;
            $prevKategori = '';
            $kategoriStartCol = $currentCol;

            foreach ($brands as $brand) {
                $colLetter = Coordinate::stringFromColumnIndex($currentCol);
                $sheet->setCellValue($colLetter . '7', $brand['nama']);

                if ($brand['kategori'] !== $prevKategori && $prevKategori !== '') {
                    $startLetter = Coordinate::stringFromColumnIndex($kategoriStartCol);
                    $endLetter = Coordinate::stringFromColumnIndex($currentCol - 1);
                    $sheet->setCellValue($startLetter . '6', $prevKategori);
                    $sheet->mergeCells("$startLetter" . "6:$endLetter" . "6");
                    $kategoriStartCol = $currentCol;
                }

                $prevKategori = $brand['kategori'];
                $currentCol++;
            }

            if ($prevKategori !== '') {
                $startLetter = Coordinate::stringFromColumnIndex($kategoriStartCol);
                $endLetter = Coordinate::stringFromColumnIndex($currentCol - 1);
                $sheet->setCellValue($startLetter . '6', $prevKategori);
                $sheet->mergeCells("$startLetter" . "6:$endLetter" . "6");
            }

            $endColLetter = Coordinate::stringFromColumnIndex($currentCol - 1);

            $styleArray = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000'],
                    ],
                ],
            ];

            $sheet->getStyle('A8:DA128')->applyFromArray($styleArray);

            $rowNumber = 8;
            $no = 1;

            foreach ($rayons as $rayon) {
                for ($i = 0; $i < 20; $i++) {
                    $sheet->setCellValue('A' . $rowNumber, $no); // No
                    $sheet->setCellValue('B' . $rowNumber, $rayon['nama']); // Nama Rayon
                    $rowNumber++;
                    $no++;
                }
            }

            $sheet->getStyle("A6:$endColLetter" . "7")->applyFromArray($styleArray);
            $sheet->getStyle("A6:$endColLetter" . "7")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER)
                ->setWrapText(true);
            $sheet->getStyle("A1:$endColLetter" . "7")->getFont()->setBold(true);

            $sheet->getStyle('A2:A4')->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFE0FFE0');

            $sheet->getStyle("A6:$endColLetter" . "6")->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF000000');
            $sheet->getStyle("A6:$endColLetter" . "6")->getFont()->setColor(new Color('FFFFFFFF'));

            for ($col = $startColIndex; $col < $currentCol; $col++) {
                $colLetter = Coordinate::stringFromColumnIndex($col);
                $sheet->getColumnDimension($colLetter)->setWidth(15);
            }

            $writer = new Xlsx($spreadsheet);
            $filename = 'HargaBagi_R' . $regional . '_W' . $week . '.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header("Content-Disposition: attachment; filename=\"$filename\"");
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        } 
    }

    public function import_template_hje()
    {
        $file = $this->request->getFile('excel_file');
        $session = session();

        if (!$file->isValid()) {
            return $this->response->setJSON(['error' => 'Invalid file upload']);
        }

        ini_set('max_execution_time', 300);
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet();
        $db = \Config\Database::connect();

        $week     = $sheet->getCell('C4')->getValue();
        $area     = $sheet->getCell('C3')->getValue();
        $regional = $sheet->getCell('C2')->getValue();

        if (empty($week) || empty($area) || empty($regional)) {
            $session->setFlashdata('error', 'Invalid data!');
            return redirect()->route('index_hje')->withInput();
        }

        $userId = $session->get('user_id');
        $brandColumns = [];

        foreach ($sheet->getColumnIterator() as $col) {
            $colIndex  = $col->getColumnIndex();
            $colNumber = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($colIndex);

            $brand = trim($sheet->getCell($colIndex . '7')->getValue());

            if ($brand) {
                $brandRow = $db->table('brand')
                    ->select('kategori')
                    ->where('nama', $brand)
                    ->get()
                    ->getRow();

                if ($brandRow) {
                    $brandColumns[$colNumber - 1] = [
                        'jenis_produk' => $brandRow->kategori,
                        'brand'        => $brand,
                    ];
                } else {
                    log_message('warning', "Brand not found in DB: $brand");
                }
            }
        }

        $startRow = 8;
        $highestRow = $sheet->getHighestRow();

        $surveyData = [];
        $surveyIndexToOutlet = [];

        for ($rowIndex = $startRow; $rowIndex <= $highestRow; $rowIndex++) {
            $row = [];
            foreach ($sheet->getColumnIterator() as $col) {
                $colIndex = $col->getColumnIndex();
                $row[] = $sheet->getCell($colIndex . $rowIndex)->getValue();
            }

            $outletId = trim($row[2] ?? '');
            $nama     = trim($row[3] ?? '');
            $rayon    = trim($row[1] ?? '');
            $zona     = trim($row[4] ?? '');

            if (!$outletId) {
                continue;
            }

            $surveyData[] = [
                'outlet_id' => $outletId,
                'week'      => $week,
                'nama'      => $nama,
                'area'      => $area,
                'rayon'     => $rayon,
                'zona'      => $zona,
                'regional'  => $regional,
                'jenis'     => 'retail',
                'user_id'   => $userId,
            ];

            $surveyIndexToOutlet[] = $rowIndex;
        }

        $outletIds = array_column($surveyData, 'outlet_id');
        $brandNames = array_column($brandColumns, 'brand');
        $existingPrices = [];

        if (!empty($outletIds) && !empty($brandNames)) {
            $query = $db->table('hje_survey hs')
                ->select('hs.outlet_id, hp.brand, MAX(hp.harga) as last_price')
                ->join('hje_price hp', 'hs.id = hp.hje_survey_id')
                ->whereIn('hs.outlet_id', $outletIds)
                ->whereIn('hp.brand', $brandNames)
                ->groupBy(['hs.outlet_id', 'hp.brand'])
                ->get();

            foreach ($query->getResult() as $row) {
                $existingPrices[$row->outlet_id][$row->brand] = $row->last_price;
            }
        }

        $db->transStart();
        $db->table('hje_survey')->insertBatch($surveyData);
        $firstId = $db->insertID();

        $priceData = [];
        $errors = [];

        foreach ($surveyIndexToOutlet as $i => $rowIndex) {
            $row = [];
            foreach ($sheet->getColumnIterator() as $col) {
                $colIndex = $col->getColumnIndex();
                $row[] = $sheet->getCell($colIndex . $rowIndex)->getValue();
            }

            $hjeSurveyId = $firstId + $i;
            $outletId = $row[2] ?? '';

            foreach ($brandColumns as $colIndex => $meta) {
                $value = $row[$colIndex] ?? null;

                if (!is_null($value)) {
                    $strVal = trim((string) $value);

                    if (strlen($strVal) > 5) {
                        $errors[] = [
                            'outlet_id' => $outletId,
                            'brand'     => $meta['brand'],
                            'value'     => $strVal,
                            'error'     => 'Harga lebih dari 5 karakter',
                        ];
                        continue;
                    }

                    if (is_numeric($value) && (float)$value > 0) {
                        $brandName = $meta['brand'];
                        $lastPrice = $existingPrices[$outletId][$brandName] ?? null;

                        if ($lastPrice !== null && $value < $lastPrice) {
                            $errors[] = [
                                'outlet_id'   => $outletId,
                                'brand'       => $brandName,
                                'value'       => $value,
                                'last_price'  => $lastPrice,
                                'error'       => 'Harga lebih rendah dari sebelumnya',
                            ];
                            continue;
                        }

                        $priceData[] = [
                            'hje_survey_id' => $hjeSurveyId,
                            'brand'         => $brandName,
                            'jenis_produk'  => $meta['jenis_produk'],
                            'harga'         => $value,
                        ];
                    }
                }
            }
        }

        if (!empty($errors)) {
            $db->transRollback();

            $message = '';
            foreach ($errors as $error) {
                $msg = "- Outlet ID: {$error['outlet_id']}, Brand: {$error['brand']}, Nilai: {$error['value']}, Error: {$error['error']}";
                if (isset($error['last_price'])) {
                    $msg .= ", Harga Tercatat: {$error['last_price']}";
                }
                $message .= $msg . "\n";
            }

            session()->setFlashdata('error_message', $message);

            return redirect()->route('index_hje');
        }

        if (!empty($priceData)) {
            $db->table('hje_price')->insertBatch($priceData);
        }

        $db->transComplete();

        return redirect()->route('index_hje');
    }

    public function import_template_hje_grosir()
    {
        $file = $this->request->getFile('excel_file_grosir');
        $session = session();

        if (!$file->isValid()) {
            return $this->response->setJSON(['error' => 'Invalid file upload']);
        }

        ini_set('max_execution_time', 300);
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet();
        $db = \Config\Database::connect();

        $week     = $sheet->getCell('C4')->getValue();
        $area     = $sheet->getCell('C3')->getValue();
        $regional = $sheet->getCell('C2')->getValue();

        if (empty($week) || empty($area) || empty($regional)) {
            $session->setFlashdata('error', 'Invalid data!');
            return redirect()->route('index_hje')->withInput();
        }

        $userId = $session->get('user_id');
        $brandColumns = [];

        foreach ($sheet->getColumnIterator() as $col) {
            $colIndex  = $col->getColumnIndex();
            $colNumber = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($colIndex);

            $brand = trim($sheet->getCell($colIndex . '7')->getValue());

            if ($brand) {
                $brandRow = $db->table('brand')
                    ->select('kategori')
                    ->where('nama', $brand)
                    ->get()
                    ->getRow();

                if ($brandRow) {
                    $brandColumns[$colNumber - 1] = [
                        'jenis_produk' => $brandRow->kategori,
                        'brand'        => $brand,
                    ];
                } else {
                    log_message('warning', "Brand not found in DB: $brand");
                }
            }
        }

        $startRow = 8;
        $highestRow = $sheet->getHighestRow();

        $surveyData = [];
        $surveyIndexToOutlet = [];

        for ($rowIndex = $startRow; $rowIndex <= $highestRow; $rowIndex++) {
            $row = [];
            foreach ($sheet->getColumnIterator() as $col) {
                $colIndex = $col->getColumnIndex();
                $row[] = $sheet->getCell($colIndex . $rowIndex)->getValue();
            }

            $outletId = trim($row[2] ?? '');
            $nama     = trim($row[3] ?? '');
            $rayon    = trim($row[1] ?? '');
            $zona     = trim($row[4] ?? '');

            if (!$outletId) {
                continue;
            }

            $surveyData[] = [
                'outlet_id' => $outletId,
                'week'      => $week,
                'nama'      => $nama,
                'area'      => $area,
                'rayon'     => $rayon,
                'zona'      => $zona,
                'regional'  => $regional,
                'jenis'     => 'grosir',
                'user_id'   => $userId,
            ];

            $surveyIndexToOutlet[] = $rowIndex;
        }

        $outletIds = array_column($surveyData, 'outlet_id');
        $brandNames = array_column($brandColumns, 'brand');
        $existingPrices = [];

        if (!empty($outletIds) && !empty($brandNames)) {
            $query = $db->table('hje_survey hs')
                ->select('hs.outlet_id, hp.brand, MAX(hp.harga) as last_price')
                ->join('hje_price hp', 'hs.id = hp.hje_survey_id')
                ->whereIn('hs.outlet_id', $outletIds)
                ->whereIn('hp.brand', $brandNames)
                ->groupBy(['hs.outlet_id', 'hp.brand'])
                ->get();

            foreach ($query->getResult() as $row) {
                $existingPrices[$row->outlet_id][$row->brand] = $row->last_price;
            }
        }

        $db->transStart();
        $db->table('hje_survey')->insertBatch($surveyData);
        $firstId = $db->insertID();

        $priceData = [];
        $errors = [];

        foreach ($surveyIndexToOutlet as $i => $rowIndex) {
            $row = [];
            foreach ($sheet->getColumnIterator() as $col) {
                $colIndex = $col->getColumnIndex();
                $row[] = $sheet->getCell($colIndex . $rowIndex)->getValue();
            }

            $hjeSurveyId = $firstId + $i;
            $outletId = $row[2] ?? '';

            foreach ($brandColumns as $colIndex => $meta) {
                $value = $row[$colIndex] ?? null;

                if (!is_null($value)) {
                    $strVal = trim((string) $value);

                    if (is_numeric($value) && (float)$value > 0) {
                        $brandName = $meta['brand'];
                        $lastPrice = $existingPrices[$outletId][$brandName] ?? null;

                        if ($lastPrice !== null && $value < $lastPrice) {
                            $errors[] = [
                                'outlet_id'   => $outletId,
                                'brand'       => $brandName,
                                'value'       => $value,
                                'last_price'  => $lastPrice,
                                'error'       => 'Harga lebih rendah dari sebelumnya',
                            ];
                            continue;
                        }

                        $priceData[] = [
                            'hje_survey_id' => $hjeSurveyId,
                            'brand'         => $brandName,
                            'jenis_produk'  => $meta['jenis_produk'],
                            'harga'         => $value,
                        ];
                    }
                }
            }
        }

        if (!empty($errors)) {
            $db->transRollback();

            $message = '';
            foreach ($errors as $error) {
                $msg = "- Outlet ID: {$error['outlet_id']}, Brand: {$error['brand']}, Nilai: {$error['value']}, Error: {$error['error']}";
                if (isset($error['last_price'])) {
                    $msg .= ", Harga Tercatat: {$error['last_price']}";
                }
                $message .= $msg . "\n";
            }

            session()->setFlashdata('error_message', $message);

            return redirect()->route('index_hje');
        }

        if (!empty($priceData)) {
            $db->table('hje_price')->insertBatch($priceData);
        }

        $db->transComplete();

        return redirect()->route('index_hje');
    }

    public function import_template_hje_hb()
    {
        $file = $this->request->getFile('excel_file_hb');
        $session = session();

        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        $spreadsheet = IOFactory::load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        // Ambil data regional dan week
        $regional = $sheet->getCell('C2')->getValue();
        $week     = $sheet->getCell('C3')->getValue();

        // Mapping kategori (row 6)
        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $colLetter = Coordinate::stringFromColumnIndex($col);
            $cellValue = trim((string)$sheet->getCell($colLetter . '6')->getValue());

            if ($cellValue !== '') {
                $kategoriMap[$col] = $cellValue;
                $lastKategori = $cellValue; // simpan kategori terakhir valid
            } else {
                $kategoriMap[$col] = $lastKategori ?? 'Unknown';
            }
        }

        // Mapping brand (row 7)
        $brandMap = [];
        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $colLetter = Coordinate::stringFromColumnIndex($col);
            $brandMap[$col] = trim((string)$sheet->getCell($colLetter . '7')->getValue());
        }

        $rows = [];

        $userId = $session->get('user_id');

        // Mulai dari row 8 = data harga
        for ($row = 8; $row <= $highestRow; $row++) {
            for ($col = 2; $col <= $highestColumnIndex; $col++) {
                $colLetter = Coordinate::stringFromColumnIndex($col);
                $brand = $brandMap[$col];
                $harga = trim((string)$sheet->getCell($colLetter . $row)->getValue());

                if ($brand === '' || $harga === '') continue;

                $rows[] = [
                    'jenis_produk' => $kategoriMap[$col] ?? 'Unknown',
                    'brand'        => $brand,
                    'harga'        => (float)$harga,
                    'regional'     => $regional,
                    'week'         => $week,
                    'user_id'      => $userId,
                ];
            }
        }

        // Simpan ke DB
        $db = \Config\Database::connect();
        $builder = $db->table('hje_harga_bagi');
        if (!empty($rows)) {
            $builder->insertBatch($rows);
        }

        return redirect()->back()->with('success', 'Data berhasil diimport.');
    }

    public function export_hasil_survey()
    {
        $request = \Config\Services::request();
        $db = \Config\Database::connect();

        $jenis_survey = $request->getGet('jenis_survey');
        $date_from = $request->getGet('date_from');
        $date_to = $request->getGet('date_to');

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('B2', 'SURVEY HJE BY CYCLE');
        $sheet->setCellValue('B4', 'Nasional');
        $sheet->setCellValue('B5', 'N Outlet Survey :');
        $sheet->setCellValue('B6', 'CATEGORY');
        $sheet->mergeCells('B6:B7');
        $sheet->setCellValue('C6', 'BRAND');
        $sheet->mergeCells('C6:C7');
        $sheet->setCellValue('D6', 'N OUTLET SURVEY HJE');
        $sheet->mergeCells('D6:D7');
        $sheet->setCellValue('E6', 'N OUTLET HJE TERBANYAK');
        $sheet->mergeCells('E6:E7');

        if ($date_from && $date_to) {
            $start = new \DateTime($date_from);
            $end = new \DateTime($date_to);
            $end->modify('first day of next month');

            $interval = new \DateInterval('P1M');
            $period = new \DatePeriod($start, $interval, $end);

            $columnIndex = 6;
            $monthMap = [];

            foreach ($period as $month) {
                $monthKey = $month->format('Y-m');
                $startCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnIndex);
                $endCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnIndex + 1);
                $sheet->mergeCells("{$startCol}6:{$endCol}6");
                $sheet->setCellValue("{$startCol}6", strtoupper($month->format('F Y')));
                $sheet->setCellValue("{$startCol}7", 'HARGA');
                $sheet->setCellValue("{$endCol}7", '%');
                $monthMap[$monthKey] = [$startCol, $endCol, $month->format('Y'), $month->format('n')];
                $columnIndex += 2;
            }

            $brands = $db->query("
                SELECT DISTINCT p.brand, p.jenis_produk
                FROM hje_price p
                JOIN hje_survey s ON p.hje_survey_id = s.id
                WHERE s.jenis = ?
                ORDER BY p.jenis_produk, p.brand
            ", [$jenis_survey])->getResult();

            $row = 8;

            foreach ($brands as $brand) {
                $sheet->setCellValue("B{$row}", $brand->jenis_produk);
                $sheet->setCellValue("C{$row}", $brand->brand);

                $totalOutletResult = $db->query("
                    SELECT COUNT(DISTINCT s.outlet_id) AS total
                    FROM hje_price p
                    JOIN hje_survey s ON p.hje_survey_id = s.id
                    WHERE p.brand = ? AND s.jenis = ?
                ", [$brand->brand, $jenis_survey])->getRow();
                $totalOutlet = $totalOutletResult ? $totalOutletResult->total : 0;
                $sheet->setCellValue("D{$row}", $totalOutlet);

                $outletMaxTotal = 0;

                foreach ($monthMap as $monthKey => [$colHarga, $colPersen, $year, $monthNum]) {
                    $data = $db->query("
                        SELECT p.harga, COUNT(DISTINCT s.outlet_id) AS jumlah
                        FROM hje_price p
                        JOIN hje_survey s ON p.hje_survey_id = s.id
                        WHERE p.brand = ?
                        AND YEAR(s.created_at) = ?
                        AND MONTH(s.created_at) = ?
                        AND s.jenis = ?
                        GROUP BY p.harga
                        ORDER BY jumlah DESC
                        LIMIT 1
                    ", [$brand->brand, $year, $monthNum, $jenis_survey])->getRow();

                    if ($data) {
                        $harga = $data->harga;
                        $jumlah = $data->jumlah;
                        $persen = $totalOutlet > 0 ? ($jumlah / $totalOutlet) * 100 : 0;

                        $sheet->setCellValue("{$colHarga}{$row}", $harga);
                        $sheet->setCellValue("{$colPersen}{$row}", round($persen, 2));
                        $outletMaxTotal += $jumlah;
                    } else {
                        $sheet->setCellValue("{$colHarga}{$row}", '-');
                        $sheet->setCellValue("{$colPersen}{$row}", '-');
                    }
                }

                $sheet->setCellValue("E{$row}", $outletMaxTotal);
                $row++;
            }
        }

        $sheet->getStyle('B6:AZ7')->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
            ->setWrapText(true);

        $sheet->getStyle('A1:AZ7')->getFont()->setBold(true);
        $sheet->getColumnDimension('B')->setWidth(13);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(25);

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'Survey_HJE_Nasional_' . $jenis_survey . '_' . $date_from . '_' . $date_to . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    public function export_template_marketsize()
    {
        $request = \Config\Services::request();
        $db = db_connect();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $regional = $request->getGet('regional');
        $area = $request->getGet('area');
        $week = $request->getGet('week');
        $rayon = $request->getGet('rayon');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'SURVEY MARKET SIZE BY RAYON');
        $sheet->setCellValue('A2', 'Regional :');
        $sheet->mergeCells('A2:B2');
        $sheet->setCellValue('C2', $regional);
        $sheet->setCellValue('A3', 'Area :');
        $sheet->mergeCells('A3:B3');
        $sheet->setCellValue('C3', $area);
        $sheet->setCellValue('A4', 'Rayon :');
        $sheet->mergeCells('A4:B4');
        $sheet->setCellValue('C4', $rayon);
        $sheet->setCellValue('A5', 'Periode Survey :');
        $sheet->mergeCells('A5:B5');
        $sheet->setCellValue('C5', $week);
        $sheet->setCellValue('E5', '*satuan box/week');

        $sheet->setCellValue('A6', 'NO');
        $sheet->mergeCells('A6:A7');
        $sheet->setCellValue('B6', 'KODE CUSTOMER');
        $sheet->mergeCells('B6:B7');
        $sheet->setCellValue('C6', 'NAMA OUTLET (OC WSS)');
        $sheet->mergeCells('C6:C7');
        $sheet->setCellValue('D6', 'KECAMATAN');
        $sheet->mergeCells('D6:D7');

        $db = db_connect();

        $query = $db->query("
            SELECT nama, kategori, jenis 
            FROM brand
            ORDER BY 
                FIELD(kategori, 'SKM HT', 'SKM LT', 'SKT'),
                FIELD(jenis, 'wismilak', 'kompetitor'),
                nama ASC
        ");
        $brands = $query->getResultArray();

        $startColIndex = Coordinate::columnIndexFromString('E');
        $currentCol = $startColIndex;
        $prevKategori = '';
        $kategoriStartCol = $currentCol;

        foreach ($brands as $brand) {
            $colLetter = Coordinate::stringFromColumnIndex($currentCol);
            $sheet->setCellValue($colLetter . '7', $brand['nama']);

            if ($brand['kategori'] !== $prevKategori && $prevKategori !== '') {
                $startLetter = Coordinate::stringFromColumnIndex($kategoriStartCol);
                $endLetter = Coordinate::stringFromColumnIndex($currentCol - 1);
                $sheet->setCellValue($startLetter . '6', $prevKategori);
                $sheet->mergeCells("$startLetter" . "6:$endLetter" . "6");
                $kategoriStartCol = $currentCol;
            }

            $prevKategori = $brand['kategori'];
            $currentCol++;
        }

        if ($prevKategori !== '') {
            $startLetter = Coordinate::stringFromColumnIndex($kategoriStartCol);
            $endLetter = Coordinate::stringFromColumnIndex($currentCol - 1);
            $sheet->setCellValue($startLetter . '6', $prevKategori);
            $sheet->mergeCells("$startLetter" . "6:$endLetter" . "6");
        }

        $endColLetter = Coordinate::stringFromColumnIndex($currentCol - 1);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];

        $sheet->getStyle('A8:DE128')->applyFromArray($styleArray);

        $sheet->getStyle("A6:$endColLetter" . "7")->applyFromArray($styleArray);
        $sheet->getStyle("A6:$endColLetter" . "7")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER)
            ->setWrapText(true);
        $sheet->getStyle("A1:$endColLetter" . "7")->getFont()->setBold(true);

        $sheet->getStyle('A2:A5')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFE0FFE0');

        $sheet->getStyle('A6:D7')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF0E4C92');
        $sheet->getStyle('A6:D7')->getFont()->setColor(new Color('FFFFFFFF'));

        $sheet->getStyle("E6:$endColLetter" . "6")->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF000000');
        $sheet->getStyle("E6:$endColLetter" . "6")->getFont()->setColor(new Color('FFFFFFFF'));

        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(15);

        for ($col = $startColIndex; $col < $currentCol; $col++) {
            $colLetter = Coordinate::stringFromColumnIndex($col);
            $sheet->getColumnDimension($colLetter)->setWidth(15);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Survey_MarketSize_R' . $regional . '_' . $area . '_' . $rayon . '_W' . $week . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function import_template_marketsize()
    {
        $file = $this->request->getFile('excel_file');
        $session = session();

        if (!$file->isValid()) {
            return $this->response->setJSON(['error' => 'Invalid file upload']);
        }

        ini_set('max_execution_time', 300);
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet();
        $db = \Config\Database::connect();

        // === 1. Metadata ===
        $week     = trim($sheet->getCell('C5')->getValue());
        $area     = trim($sheet->getCell('C3')->getValue());
        $regional = trim($sheet->getCell('C2')->getValue());
        $rayon    = trim($sheet->getCell('C4')->getValue());

        if (empty($week) || empty($area) || empty($regional) || empty($rayon)) {
            $session->setFlashdata('error', 'Invalid data!');
            return redirect()->route('index_marketsize')->withInput();
        }

        $userId = $session->get('user_id');

        // === 2. Mapping kategori dan brand ===
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

        $brandColumns = []; // col => ['brand'=>.., 'kategori'=>..]

        $currentKategori = null;
        for ($col = 5; $col <= $highestColumnIndex; $col++) { // E=5 kolom pertama brand
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
            $kategori = trim($sheet->getCell($colLetter . '6')->getValue());
            $brand    = trim($sheet->getCell($colLetter . '7')->getValue());

            if ($kategori !== '') {
                $currentKategori = $kategori; // update jika ada kategori baru
            }

            if ($brand !== '') {
                $brandColumns[$colLetter] = [
                    'kategori' => $currentKategori,
                    'brand'    => $brand,
                ];
            }
        }

        $startRow = 8;
        $highestRow = $sheet->getHighestRow();

        $db->transStart();
        $marketSizeData = [];

        // === 3. Loop outlet ===
        for ($rowIndex = $startRow; $rowIndex <= $highestRow; $rowIndex++) {
            $kodeCust  = trim($sheet->getCell("B{$rowIndex}")->getValue());
            $nama      = trim($sheet->getCell("C{$rowIndex}")->getValue());
            $kecamatan = trim($sheet->getCell("D{$rowIndex}")->getValue());

            if (!$kodeCust) continue;

            // Insert survey outlet
            $db->table('marketsize_survey')->insert([
                'kode_cust'   => $kodeCust,
                'week'        => $week,
                'nama_outlet' => $nama,
                'area'        => $area,
                'rayon'       => $rayon,
                'kecamatan'   => $kecamatan,
                'regional'    => $regional,
                'user_id'     => $userId,
            ]);

            $surveyId = $db->insertID();

            // Loop brand per outlet
            foreach ($brandColumns as $colLetter => $meta) {
                $value = $sheet->getCell($colLetter . $rowIndex)->getValue();
                $jumlah = is_numeric($value) ? (float)$value : 0;

                if ($jumlah > 0) { // hanya simpan jika jumlah lebih dari 0
                    $marketSizeData[] = [
                        'marketsize_survey_id' => $surveyId,
                        'brand'                => $meta['brand'],
                        'kategori'             => $meta['kategori'],
                        'jumlah'               => $jumlah,
                        'satuan'               => 'box/week',
                    ];
                }
            }
        }

        if (!empty($marketSizeData)) {
            $db->table('marketsize_data')->insertBatch($marketSizeData);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            $session->setFlashdata('error', 'Gagal import data!');
        } else {
            $session->setFlashdata('success', 'Data berhasil diimport!');
        }

        return redirect()->route('index_marketsize');
    }

}