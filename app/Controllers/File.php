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

class File extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function export_template_hjehapus()
    {
        $request = \Config\Services::request();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $regional = $request->getGet('regional');

        $sheet->setCellValue('A1', 'SURVEY HJE RETAIL BY RAYON');
        $sheet->setCellValue('A2', 'Regional :');
        $sheet->mergeCells('A2:B2');
        $sheet->setCellValue('C2', $regional);
        $sheet->setCellValue('A3', 'Area :');
        $sheet->mergeCells('A3:B3');
        $sheet->setCellValue('A4', 'Periode Survey :');
        $sheet->mergeCells('A4:B4');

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

        if ($regional == 1)
        {
            $sheet->setCellValue('F6', 'SKM HT');
            $sheet->mergeCells('F6:O6');
            $sheet->setCellValue('F7', 'WD 12');
            $sheet->setCellValue('G7', 'WD 16');
            $sheet->setCellValue('H7', 'GG Surya 16');
            $sheet->setCellValue('I7', 'GG Surya 12');
            $sheet->setCellValue('J7', 'GG International 12');
            $sheet->setCellValue('K7', 'GG Surya Coklat 12');
            $sheet->setCellValue('L7', 'Djarum Super 12');
            $sheet->setCellValue('M7', 'MGF 12');
            $sheet->setCellValue('N7', 'Armour Filter 12');
            $sheet->setCellValue('O7', 'Gudang Baru 16');

            $sheet->setCellValue('P6', 'SKM LT');
            $sheet->mergeCells('P6:Z6');
            $sheet->setCellValue('Q7', 'EVO 16');
            $sheet->setCellValue('R7', 'DM 16');
            $sheet->setCellValue('S7', 'Sampoerna A Mild 16');
            $sheet->setCellValue('T7', 'LA Bold 20');
            $sheet->setCellValue('U7', 'Sampoerna A Mild 12');
            $sheet->setCellValue('V7', 'Class Mild 16');
            $sheet->setCellValue('W7', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('X7', 'Ten Mild');
            $sheet->setCellValue('Y7', 'Marcopolo Mild 16');
            $sheet->setCellValue('Z7', 'Insta Mild 16');

            $sheet->setCellValue('AA6', 'SKT');
            $sheet->mergeCells('AA6:AN6');
            $sheet->setCellValue('AA7', 'GK 12');
            $sheet->setCellValue('AB7', 'GK 10');
            $sheet->setCellValue('AC7', 'Galan Prima');
            $sheet->setCellValue('AD7', 'WK 12');
            $sheet->setCellValue('AE7', 'Djarum Coklat 12');
            $sheet->setCellValue('AF7', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AG7', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AH7', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AI7', 'GG Merah 12');
            $sheet->setCellValue('AJ7', 'Panamas');
            $sheet->setCellValue('AK7', '234 K');
            $sheet->setCellValue('AL7', '153 Kretek 12');
            $sheet->setCellValue('AM7', 'Mansion Kretek 12');
            $sheet->setCellValue('AN7', 'Sampoerna Prima 12');
        }
        else if ($regional == 2)
        {
            $sheet->setCellValue('F6', 'SKM HT');
            $sheet->mergeCells('F6:R6');
            $sheet->setCellValue('F7', 'WD 12');
            $sheet->setCellValue('G7', 'WD 16');
            $sheet->setCellValue('H7', 'GGS 12');
            $sheet->setCellValue('I7', 'GG Surya 16');
            $sheet->setCellValue('J7', 'GG Surya 12');
            $sheet->setCellValue('K7', 'GG International 12');
            $sheet->setCellValue('L7', 'GG Surya Coklat 12');
            $sheet->setCellValue('M7', 'Djarum Super 12');
            $sheet->setCellValue('N7', 'GG Signature 12');
            $sheet->setCellValue('O7', 'DJSP 16');
            $sheet->setCellValue('P7', 'On Bold');
            $sheet->setCellValue('Q7', 'DSS MF Edisi Bintang 12');
            $sheet->setCellValue('R7', 'Aroma Bold 16');

            $sheet->setCellValue('S6', 'SKM LT');
            $sheet->mergeCells('S6:AG6');
            $sheet->setCellValue('S7', 'DM 16');
            $sheet->setCellValue('T7', 'DMM 16');
            $sheet->setCellValue('U7', 'EVO 16');
            $sheet->setCellValue('V7', 'EVO 16 SE');
            $sheet->setCellValue('W7', 'EVO 12');
            $sheet->setCellValue('X7', 'Sampoerna A Mild 16');
            $sheet->setCellValue('Y7', 'LA Bold 20');
            $sheet->setCellValue('Z7', 'Sampoerna A Mild 12');
            $sheet->setCellValue('AA7', 'Class Mild 16');
            $sheet->setCellValue('AB7', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AC7', 'Neslite');
            $sheet->setCellValue('AD7', 'MG Mild 16');
            $sheet->setCellValue('AE7', 'Aroma Mile');
            $sheet->setCellValue('AF7', 'Camel Purple 12');
            $sheet->setCellValue('AG7', 'Camel Blue');

            $sheet->setCellValue('AH6', 'SKT');
            $sheet->mergeCells('AH6:AZ6');
            $sheet->setCellValue('AH7', 'WK 12');
            $sheet->setCellValue('AI7', 'WK SP 10');
            $sheet->setCellValue('AJ7', 'WKSL 16');
            $sheet->setCellValue('AK7', 'GK 12');
            $sheet->setCellValue('AL7', 'GK 10');
            $sheet->setCellValue('AM7', 'WY 12');
            $sheet->setCellValue('AN7', 'Arja');
            $sheet->setCellValue('AO7', 'Djarum Coklat 12');
            $sheet->setCellValue('AP7', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AQ7', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AR7', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AS7', 'GG Merah 12');
            $sheet->setCellValue('AT7', 'SAH');
            $sheet->setCellValue('AU7', '234 K');
            $sheet->setCellValue('AV7', 'GGJ');
            $sheet->setCellValue('AW7', 'DJ 76 Mangga');
            $sheet->setCellValue('AX7', 'Envio 12');
            $sheet->setCellValue('AY7', 'Juara Jambu');
            $sheet->setCellValue('AZ7', 'Sampoerna Prima 12');
        }
        else if ($regional == 3)
        {
            $sheet->setCellValue('F6', 'SKM HT');
            $sheet->mergeCells('F6:T6');
            $sheet->setCellValue('F7', 'WD 12');
            $sheet->setCellValue('G7', 'WD 16');
            $sheet->setCellValue('H7', 'GG Surya 16');
            $sheet->setCellValue('I7', 'GG Surya 12');
            $sheet->setCellValue('J7', 'GG International 12');
            $sheet->setCellValue('K7', 'GG Surya Coklat 12');
            $sheet->setCellValue('L7', 'Djarum Super 12');
            $sheet->setCellValue('M7', 'MGF 12');
            $sheet->setCellValue('N7', 'DJSP 16');
            $sheet->setCellValue('O7', 'Senior');
            $sheet->setCellValue('P7', 'Sukun Executive');
            $sheet->setCellValue('Q7', 'HS');
            $sheet->setCellValue('R7', 'Gajah Baru 12');
            $sheet->setCellValue('S7', 'Win Filter');
            $sheet->setCellValue('T7', 'Sergio');

            $sheet->setCellValue('U6', 'SKM LT');
            $sheet->mergeCells('U6:AN6');
            $sheet->setCellValue('U7', 'DM 16');
            $sheet->setCellValue('V7', 'DMM 16');
            $sheet->setCellValue('W7', 'EVO 16');
            $sheet->setCellValue('X7', 'EVO 12');
            $sheet->setCellValue('Y7', 'Actif MIL');
            $sheet->setCellValue('Z7', 'Sampoerna A Mild 16');
            $sheet->setCellValue('AA7', 'LA Bold 20');
            $sheet->setCellValue('AB7', 'Sampoerna A Mild 12');
            $sheet->setCellValue('AC7', 'Class Mild 16');
            $sheet->setCellValue('AD7', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AE7', 'Class Mild 16');
            $sheet->setCellValue('AF7', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AG7', 'LA Menthol');
            $sheet->setCellValue('AH7', 'A Mild Menthol');
            $sheet->setCellValue('AI7', 'Pro Mild');
            $sheet->setCellValue('AJ7', 'Saat Mild');
            $sheet->setCellValue('AK7', 'Win Mild');
            $sheet->setCellValue('AL7', 'LA Mangga');
            $sheet->setCellValue('AM7', 'Camel Blue');
            $sheet->setCellValue('AN7', 'LA Berry');

            $sheet->setCellValue('AO6', 'SKT');
            $sheet->mergeCells('AO6:BC6');
            $sheet->setCellValue('AO7', 'WK 12');
            $sheet->setCellValue('AP7', 'WKSL 16');
            $sheet->setCellValue('AQ7', 'WY 12');
            $sheet->setCellValue('AR7', 'Arja');
            $sheet->setCellValue('AS7', 'Djarum Coklat 12');
            $sheet->setCellValue('AT7', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AU7', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AV7', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AW7', 'GG Merah 12');
            $sheet->setCellValue('AX7', 'SAH');
            $sheet->setCellValue('AY7', '234 K');
            $sheet->setCellValue('AZ7', 'GG Jaya');
            $sheet->setCellValue('BA7', 'GG Sriwedari');
            $sheet->setCellValue('BB7', 'DJ 76 Mangga');
            $sheet->setCellValue('BC7', 'Sampoerna Prima 12');
        }
        else if ($regional == 4)
        {
            $sheet->setCellValue('F6', 'SKM HT');
            $sheet->mergeCells('F6:V6');
            $sheet->setCellValue('F7', 'WD 12');
            $sheet->setCellValue('G7', 'WD 16');
            $sheet->setCellValue('H7', 'GG Surya 16');
            $sheet->setCellValue('I7', 'GG Surya 12');
            $sheet->setCellValue('J7', 'GG Surya 12');
            $sheet->setCellValue('K7', 'GG International 12');
            $sheet->setCellValue('L7', 'GG Surya Coklat 12');
            $sheet->setCellValue('M7', 'Djarum Super 12');
            $sheet->setCellValue('N7', 'MGF 12');
            $sheet->setCellValue('O7', 'DJSP 12');
            $sheet->setCellValue('P7', 'DJSP 16');
            $sheet->setCellValue('Q7', 'Gajah Baru 12');
            $sheet->setCellValue('R7', 'Galang Baru 12');
            $sheet->setCellValue('S7', 'Ares Filter 12');
            $sheet->setCellValue('T7', 'Grow Filter 12');
            $sheet->setCellValue('U7', 'Raptor Filter 12');
            $sheet->setCellValue('V7', 'Grendel 12');

            $sheet->setCellValue('W6', 'SKM LT');
            $sheet->mergeCells('W6:AL6');
            $sheet->setCellValue('W7', 'DM 16');
            $sheet->setCellValue('X7', 'DMM 16');
            $sheet->setCellValue('Y7', 'EVO 16');
            $sheet->setCellValue('Z7', 'EVO 12');
            $sheet->setCellValue('AA7', 'Sampoerna A Mild 16');
            $sheet->setCellValue('AB7', 'LA Bold 20');
            $sheet->setCellValue('AC7', 'Sampoerna A Mild 16');
            $sheet->setCellValue('AD7', 'LA Bold 20');
            $sheet->setCellValue('AE7', 'Sampoerna A Mild 12');
            $sheet->setCellValue('AF7', 'Class Mild 16');
            $sheet->setCellValue('AG7', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AH7', 'LA Menthol');
            $sheet->setCellValue('AI7', 'A Mild Menthol');
            $sheet->setCellValue('AJ7', 'Pro Mild');
            $sheet->setCellValue('AK7', 'Grow Mild');
            $sheet->setCellValue('AL7', 'Camel Menthol Option Purple 12');

            $sheet->setCellValue('AM6', 'SKT');
            $sheet->mergeCells('AM6:BB6');
            $sheet->setCellValue('AM7', 'WK 12');
            $sheet->setCellValue('AN7', 'WKSL 16');
            $sheet->setCellValue('AO7', 'WY 12');
            $sheet->setCellValue('AP7', 'Arja');
            $sheet->setCellValue('AQ7', 'SAH');
            $sheet->setCellValue('AR7', '234 K');
            $sheet->setCellValue('AS7', 'GG Jaya');
            $sheet->setCellValue('AU7', 'Djarum Coklat 12');
            $sheet->setCellValue('AV7', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AW7', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AX7', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AY7', 'GG Merah 12');
            $sheet->setCellValue('AZ7', 'Alami Kretek');
            $sheet->setCellValue('BA7', 'Sampoerna Prima 12');
            $sheet->setCellValue('BB7', 'Chief Kretek 12');
        }
        else if ($regional == 5)
        {
            $sheet->setCellValue('F6', 'SKM HT');
            $sheet->mergeCells('F6:S6');
            $sheet->setCellValue('F7', 'WD 12');
            $sheet->setCellValue('G7', 'WD 16');
            $sheet->setCellValue('H7', 'GG Surya 16');
            $sheet->setCellValue('I7', 'GG Surya 12');
            $sheet->setCellValue('J7', 'GG International 12');
            $sheet->setCellValue('K7', 'GG Surya Coklat 12');
            $sheet->setCellValue('L7', 'Djarum Super 12');
            $sheet->setCellValue('M7', 'MGF 12');
            $sheet->setCellValue('N7', 'DJSP 12');
            $sheet->setCellValue('O7', 'DJSP 16');
            $sheet->setCellValue('P7', 'Crystal Late 12');
            $sheet->setCellValue('Q7', 'GCrystal 16');
            $sheet->setCellValue('R7', 'Glory 16');
            $sheet->setCellValue('S7', 'Raptor 12');

            $sheet->setCellValue('T6', 'SKM LT');
            $sheet->mergeCells('T6:AC6');
            $sheet->setCellValue('T7', 'DM 16');
            $sheet->setCellValue('U7', 'DMM 16');
            $sheet->setCellValue('V7', 'EVO 16');
            $sheet->setCellValue('W7', 'Sampoerna A Mild 16');
            $sheet->setCellValue('X7', 'LA Bold 20');
            $sheet->setCellValue('Y7', 'Sampoerna A Mild 12');
            $sheet->setCellValue('Z7', 'Class Mild 16');
            $sheet->setCellValue('AA7', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AB7', 'LA Lights 16');
            $sheet->setCellValue('AC7', 'Esse');

            $sheet->setCellValue('AD6', 'SKT');
            $sheet->mergeCells('AD6:AP6');
            $sheet->setCellValue('AD7', 'WK 12');
            $sheet->setCellValue('AE7', 'WKSL 16');
            $sheet->setCellValue('AF7', 'WY 12');
            $sheet->setCellValue('AG7', 'Arja');
            $sheet->setCellValue('AH7', 'Djarum Coklat 12');
            $sheet->setCellValue('AI7', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AJ7', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AK7', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AL7', 'GG Merah 12');
            $sheet->setCellValue('AM7', 'SAH');
            $sheet->setCellValue('AN7', '234 K');
            $sheet->setCellValue('AO7', 'DJ 76 Mangga');
            $sheet->setCellValue('AP7', 'Sampoerna Prima 12');
        }
        else if ($regional == 6)
        {
            $sheet->setCellValue('F6', 'SKM HT');
            $sheet->mergeCells('F6:R6');
            $sheet->setCellValue('F7', 'WD 12');
            $sheet->setCellValue('G7', 'WD 16');
            $sheet->setCellValue('H7', 'GGS 12');
            $sheet->setCellValue('I7', 'GG Surya 16');
            $sheet->setCellValue('J7', 'GG Surya 12');
            $sheet->setCellValue('K7', 'GG International 12');
            $sheet->setCellValue('L7', 'GG Surya Coklat 12');
            $sheet->setCellValue('M7', 'Djarum Super 12');
            $sheet->setCellValue('N7', 'GG Signature 12');
            $sheet->setCellValue('O7', 'DJSP 16');
            $sheet->setCellValue('P7', 'On Bold');
            $sheet->setCellValue('Q7', 'DSS MF Edisi Bintang 12');
            $sheet->setCellValue('R7', 'Aroma Bold 16');

            $sheet->setCellValue('S6', 'SKM LT');
            $sheet->mergeCells('S6:AG6');
            $sheet->setCellValue('S7', 'DM 16');
            $sheet->setCellValue('T7', 'DMM 16');
            $sheet->setCellValue('U7', 'EVO 16');
            $sheet->setCellValue('V7', 'EVO 16 SE');
            $sheet->setCellValue('W7', 'EVO 12');
            $sheet->setCellValue('X7', 'Sampoerna A Mild 16');
            $sheet->setCellValue('Y7', 'LA Bold 20');
            $sheet->setCellValue('Z7', 'Sampoerna A Mild 12');
            $sheet->setCellValue('AA7', 'Class Mild 16');
            $sheet->setCellValue('AB7', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AC7', 'Neslite');
            $sheet->setCellValue('AD7', 'MG Mild 16');
            $sheet->setCellValue('AE7', 'Aroma Mile');
            $sheet->setCellValue('AF7', 'Camel Purple 12');
            $sheet->setCellValue('AG7', 'Camel Blue');

            $sheet->setCellValue('AH6', 'SKT');
            $sheet->mergeCells('AH6:AZ6');
            $sheet->setCellValue('AH7', 'WK 12');
            $sheet->setCellValue('AI7', 'WK SP 10');
            $sheet->setCellValue('AJ7', 'WKSL 16');
            $sheet->setCellValue('AK7', 'GK 12');
            $sheet->setCellValue('AL7', 'GK 10');
            $sheet->setCellValue('AM7', 'WY 12');
            $sheet->setCellValue('AN7', 'Arja');
            $sheet->setCellValue('AO7', 'Djarum Coklat 12');
            $sheet->setCellValue('AP7', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AQ7', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AR7', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AS7', 'GG Merah 12');
            $sheet->setCellValue('AT7', 'SAH');
            $sheet->setCellValue('AU7', '234 K');
            $sheet->setCellValue('AV7', 'GGJ');
            $sheet->setCellValue('AW7', 'DJ 76 Mangga');
            $sheet->setCellValue('AX7', 'Envio 12');
            $sheet->setCellValue('AY7', 'Juara Jambu');
            $sheet->setCellValue('AZ7', 'Sampoerna Prima 12');
        }

        $startCol = Coordinate::columnIndexFromString('F');
        $endCol   = Coordinate::columnIndexFromString('BC');

        for ($col = $startCol; $col <= $endCol; $col++) {
            $columnLetter = Coordinate::stringFromColumnIndex($col);
            $sheet->getColumnDimension($columnLetter)->setWidth(15);
        }

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];

        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getStyle('A6:BC7')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:BC7')->getFont()->setBold(true);
        $sheet->getStyle('A2:A4')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A2:A4')->getFill()->getStartColor()->setARGB('FFE0FFE0');
        $sheet->getStyle('A6:E7')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A6:E7')->getFill()->getStartColor()->setARGB('FF0E4C92');
        $sheet->getStyle('A6:E7')->getFont()->setColor(new Color('FFFFFFFF'));
        $sheet->getStyle('F6:BC6')->getFont()->setColor(new Color('FFFFFFFF'));
        $sheet->getStyle('AO7:BC7')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('AO7:BC7')->getFill()->getStartColor()->setARGB('FF9DC183');
        $sheet->getStyle('U7:AN7')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('U7:AN7')->getFill()->getStartColor()->setARGB('FF74C365');
        $sheet->getStyle('F7:T7')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('F7:T7')->getFill()->getStartColor()->setARGB('FFA8E4A0');
        $sheet->getStyle('F6:BC6')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('F6:BC6')->getFill()->getStartColor()->setARGB('FF000000');
        $sheet->getStyle('A2:C4')->applyFromArray($styleArray);
        $sheet->getStyle('A6:BC7')->applyFromArray($styleArray);


        $sheet->getStyle('A6:BC7')->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
        ->setVertical(Alignment::VERTICAL_CENTER)
        ->setWrapText(true);

        $writer = new Xlsx($spreadsheet);

        $filename = 'Survey_HJE_R'.$regional.'.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function export_template_hje()
    {
        $request = \Config\Services::request();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $regional = $request->getGet('regional');
        $area = $request->getGet('area');
        $week = $request->getGet('week');

        $sheet->setCellValue('A1', 'SURVEY HJE RETAIL BY RAYON');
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

        $sheet->setCellValue('F6', 'SKM HT');
        $sheet->mergeCells('F6:AP6');
        $sheet->setCellValue('F7', 'AG 12');
        $sheet->setCellValue('G7', 'AL 12');
        $sheet->setCellValue('H7', 'MA 12');
        $sheet->setCellValue('I7', 'WA 12');
        $sheet->setCellValue('J7', 'WA 16');
        $sheet->setCellValue('K7', 'WD 12');
        $sheet->setCellValue('L7', 'WD 16');
        $sheet->setCellValue('M7', 'Ares Filter 12');
        $sheet->setCellValue('N7', 'Armour Filter 12');
        $sheet->setCellValue('O7', 'Aroma Bold 12');
        $sheet->setCellValue('P7', 'Crystal 16');
        $sheet->setCellValue('Q7', 'Crystal Latte 12');
        $sheet->setCellValue('R7', 'Djarum Super 12');
        $sheet->setCellValue('S7', 'DJSP 12');
        $sheet->setCellValue('T7', 'DJSP 16');
        $sheet->setCellValue('U7', 'DSS MF Edisi Bintang 12');
        $sheet->setCellValue('V7', 'Gajah Baru 12');
        $sheet->setCellValue('W7', 'Galang Baru 12');
        $sheet->setCellValue('X7', 'GG International 12');
        $sheet->setCellValue('Y7', 'GG Signature 12');
        $sheet->setCellValue('Z7', 'GG Surya 12');
        $sheet->setCellValue('AA7', 'GG Surya 16');
        $sheet->setCellValue('AB7', 'GG Surya Coklat 12');
        $sheet->setCellValue('AC7', 'GGS 12');
        $sheet->setCellValue('AD7', 'Glory 16');
        $sheet->setCellValue('AE7', 'Grendel 12');
        $sheet->setCellValue('AF7', 'Grow Filter 12');
        $sheet->setCellValue('AG7', 'Gudang Baru 16');
        $sheet->setCellValue('AH7', 'HS');
        $sheet->setCellValue('AI7', 'MGF 12');
        $sheet->setCellValue('AJ7', 'On Bold');
        $sheet->setCellValue('AK7', 'Raptor 12');
        $sheet->setCellValue('AL7', 'Raptor Filter 12');
        $sheet->setCellValue('AM7', 'Senior');
        $sheet->setCellValue('AN7', 'Sergio');
        $sheet->setCellValue('AO7', 'Sukun Executive');
        $sheet->setCellValue('AP7', 'WIN Filter');

        $sheet->setCellValue('AQ6', 'SKM HT');
        $sheet->mergeCells('AQ6:BZ6');
        $sheet->setCellValue('AQ7', 'Actif MIL');
        $sheet->setCellValue('AR7', 'DM 16');
        $sheet->setCellValue('AS7', 'DMB 12');
        $sheet->setCellValue('AT7', 'DMB 16');
        $sheet->setCellValue('AU7', 'DMM 16');
        $sheet->setCellValue('AV7', 'EB 12');
        $sheet->setCellValue('AW7', 'EB 16');
        $sheet->setCellValue('AX7', 'EM 12');
        $sheet->setCellValue('AY7', 'EM 16');
        $sheet->setCellValue('AZ7', 'EVO 12');
        $sheet->setCellValue('BA7', 'EVO 16');
        $sheet->setCellValue('BB7', 'EVO 16 SE');
        $sheet->setCellValue('BC7', 'Aroma Mile');
        $sheet->setCellValue('BD7', 'Camel Blue');
        $sheet->setCellValue('BE7', 'Camel Menthol Option 12 Purple');
        $sheet->setCellValue('BF7', 'Camel Purple 12');
        $sheet->setCellValue('BG7', 'Class Mild 16');
        $sheet->setCellValue('BH7', 'ESSE');
        $sheet->setCellValue('BI7', 'Grow Mild');
        $sheet->setCellValue('BJ7', 'Insta Mild 16');
        $sheet->setCellValue('BK7', 'LA Berry');
        $sheet->setCellValue('BL7', 'LA Bold 20');
        $sheet->setCellValue('BM7', 'LA Ice Purple Boost 16');
        $sheet->setCellValue('BN7', 'LA Lights 16');
        $sheet->setCellValue('BO7', 'LA Mangga');
        $sheet->setCellValue('BP7', 'LA Menthol');
        $sheet->setCellValue('BQ7', 'LA Mild Menthol');
        $sheet->setCellValue('BR7', 'Marcopolo Mild 16');
        $sheet->setCellValue('BS7', 'MG Mild 16');
        $sheet->setCellValue('BT7', 'Neslite');
        $sheet->setCellValue('BU7', 'PRO Mild');
        $sheet->setCellValue('BV7', 'Saat Mild');
        $sheet->setCellValue('BW7', 'Sampoerna Mild 12');
        $sheet->setCellValue('BX7', 'Sampoerna Mild 16');
        $sheet->setCellValue('BY7', 'Ten Mild');
        $sheet->setCellValue('BZ7', 'WIN Mild');

        $sheet->setCellValue('CA6', 'SKT');
        $sheet->mergeCells('CA6:DE6');
        $sheet->setCellValue('CA7', 'GK 10');
        $sheet->setCellValue('CB7', 'GK 12');
        $sheet->setCellValue('CC7', 'GP 12');
        $sheet->setCellValue('CD7', 'WA 12');
        $sheet->setCellValue('CE7', 'WK HP 10');
        $sheet->setCellValue('CF7', 'WK HP 12');
        $sheet->setCellValue('CG7', 'WK SP 10');
        $sheet->setCellValue('CH7', 'WK SP 12');
        $sheet->setCellValue('CI7', 'WKSL 16');
        $sheet->setCellValue('CJ7', 'WY 12');
        $sheet->setCellValue('CK7', 'WY 16');
        $sheet->setCellValue('CL7', 'WY HP 12');
        $sheet->setCellValue('CM7', 'WY HP 16');
        $sheet->setCellValue('CN7', '153 Kretek 12');
        $sheet->setCellValue('CO7', '234 K');
        $sheet->setCellValue('CP7', 'Alami Kretek');
        $sheet->setCellValue('CQ7', 'Arja');
        $sheet->setCellValue('CR7', 'Chief Kretek');
        $sheet->setCellValue('CS7', 'DJ 76 Mangga');
        $sheet->setCellValue('CT7', 'Djarum Coklat 12');
        $sheet->setCellValue('CU7', 'Dji Sam Soe Kretek 12');
        $sheet->setCellValue('CV7', 'Dji Sam Soe Super Premium 12');
        $sheet->setCellValue('CW7', 'Envio 12');
        $sheet->setCellValue('CX7', 'GG Merah 12');
        $sheet->setCellValue('CY7', 'GGJ');
        $sheet->setCellValue('CZ7', 'Juara Jambu');
        $sheet->setCellValue('DA7', 'Mansion Kretek 12');
        $sheet->setCellValue('DB7', 'Panamas');
        $sheet->setCellValue('DC7', 'SAH');
        $sheet->setCellValue('DD7', 'Sampoerna Hijau 12');
        $sheet->setCellValue('DE7', 'Sampoerna Prima 12');

        $startCol = Coordinate::columnIndexFromString('F');
        $endCol   = Coordinate::columnIndexFromString('DE');

        for ($col = $startCol; $col <= $endCol; $col++) {
            $columnLetter = Coordinate::stringFromColumnIndex($col);
            $sheet->getColumnDimension($columnLetter)->setWidth(15);
        }

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];

        $sheet->getStyle('A6:DE7')->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
        ->setVertical(Alignment::VERTICAL_CENTER)
        ->setWrapText(true);

        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getStyle('A6:DE7')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:DE7')->getFont()->setBold(true);
        $sheet->getStyle('A2:A4')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A2:A4')->getFill()->getStartColor()->setARGB('FFE0FFE0');
        $sheet->getStyle('A6:E7')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A6:E7')->getFill()->getStartColor()->setARGB('FF0E4C92');
        $sheet->getStyle('A6:E7')->getFont()->setColor(new Color('FFFFFFFF'));
        $sheet->getStyle('F6:DE6')->getFont()->setColor(new Color('FFFFFFFF'));
        $sheet->getStyle('F6:DE6')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('F6:DE6')->getFill()->getStartColor()->setARGB('FF000000');
        $sheet->getStyle('A6:DE7')->applyFromArray($styleArray);
        $sheet->getStyle('F7:AP7')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('F7:AP7')->getFill()->getStartColor()->setARGB('FF9DC183');
        $sheet->getStyle('AQ7:BZ7')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('AQ7:BZ7')->getFill()->getStartColor()->setARGB('FF74C365');
        $sheet->getStyle('CA7:DE7')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('CA7:DE7')->getFill()->getStartColor()->setARGB('FFA8E4A0');

        $writer = new Xlsx($spreadsheet);

        $filename = 'Survey_HJE_R'.$regional.'.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function import_template_hje()
    {
        $file = $this->request->getFile('excel_file');
        $session = session();

        if (!$file->isValid()) {
            return $this->response->setJSON(['error' => 'Invalid file upload']);
        }

        ini_set('max_execution_time', 300); // 5 menit

        $spreadsheet = IOFactory::load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet();
        $db = Database::connect();

        // Ambil metadata
        $week = $sheet->getCell('C4')->getValue();
        $area = $sheet->getCell('C3')->getValue();
        $regional = $sheet->getCell('C2')->getValue();

        if (empty($week) || empty($area) || empty($regional)) {
            $session->setFlashdata('error', 'Invalid data!');
            return redirect()->route('index_hje')->withInput();
        }

        $header1 = [];
        $header2 = [];
        foreach ($sheet->getColumnIterator() as $col) {
            $colIndex = $col->getColumnIndex();
            $header1[] = $sheet->getCell($colIndex . '6')->getValue();
            $header2[] = $sheet->getCell($colIndex . '7')->getValue();
        }

        $brandColumns = [];
        $lastJenisProduk = '';
        foreach ($header1 as $i => $h1) {
            $h2 = $header2[$i] ?? '';
            $jenisProduk = trim($h1);
            $brand = trim($h2);

            if ($jenisProduk !== '') {
                $lastJenisProduk = $jenisProduk;
            }

            if ($lastJenisProduk !== '' && $brand !== '') {
                $brandColumns[$i] = [
                    'jenis_produk' => $lastJenisProduk,
                    'brand'        => $brand,
                ];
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
            $nama = trim($row[3] ?? '');
            $rayon = trim($row[1] ?? '');
            $zona = trim($row[4] ?? '');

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
            ];

            $surveyIndexToOutlet[] = $rowIndex; // Simpan barisnya untuk mapping harga
        }

        $db->transStart();

        $db->table('hje_survey')->insertBatch($surveyData);

        $firstId = $db->insertID();
        $priceData = [];

        foreach ($surveyIndexToOutlet as $i => $rowIndex) {
            $row = [];
            foreach ($sheet->getColumnIterator() as $col) {
                $colIndex = $col->getColumnIndex();
                $row[] = $sheet->getCell($colIndex . $rowIndex)->getValue();
            }

            $hjeSurveyId = $firstId + $i;

            foreach ($brandColumns as $colIndex => $meta) {
                $value = $row[$colIndex] ?? null;

                if (!is_numeric($value)) {
                    continue;
                }

                $priceData[] = [
                    'hje_survey_id' => $hjeSurveyId,
                    'brand'         => $meta['brand'],
                    'jenis_produk'  => $meta['jenis_produk'],
                    'harga'         => $value,
                ];
            }
        }

        if (!empty($priceData)) {
            $db->table('hje_price')->insertBatch($priceData);
        }

        $db->transComplete();

        return redirect()->route('index_hje');
    }

}