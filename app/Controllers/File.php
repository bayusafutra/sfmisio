<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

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

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $regional = $request->getGet('regional');

        $sheet->setCellValue('A1', 'NO');
        $sheet->mergeCells('A1:A2');
        $sheet->setCellValue('B1', 'NAMA RAYON');
        $sheet->mergeCells('B1:B2');
        $sheet->setCellValue('C1', 'KODE CUSTOMER');
        $sheet->mergeCells('C1:C2');
        $sheet->setCellValue('D1', 'NAMA OUTLET');
        $sheet->mergeCells('D1:D2');
        $sheet->setCellValue('E1', 'ZONA');
        $sheet->mergeCells('E1:E2');

        if ($regional == 1)
        {
            $sheet->setCellValue('F1', 'SKM HT');
            $sheet->mergeCells('F1:O1');
            $sheet->setCellValue('F2', 'WD 12');
            $sheet->setCellValue('G2', 'WD 16');
            $sheet->setCellValue('H2', 'GG Surya 16');
            $sheet->setCellValue('I2', 'GG Surya 12');
            $sheet->setCellValue('J2', 'GG International 12');
            $sheet->setCellValue('K2', 'GG Surya Coklat 12');
            $sheet->setCellValue('L2', 'Djarum Super 12');
            $sheet->setCellValue('M2', 'MGF 12');
            $sheet->setCellValue('N2', 'Armour Filter 12');
            $sheet->setCellValue('O2', 'Gudang Baru 16');

            $sheet->setCellValue('P1', 'SKM LT');
            $sheet->mergeCells('P1:Z1');
            $sheet->setCellValue('Q2', 'EVO 16');
            $sheet->setCellValue('R2', 'DM 16');
            $sheet->setCellValue('S2', 'Sampoerna A Mild 16');
            $sheet->setCellValue('T2', 'LA Bold 20');
            $sheet->setCellValue('U2', 'Sampoerna A Mild 12');
            $sheet->setCellValue('V2', 'Class Mild 16');
            $sheet->setCellValue('W2', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('X2', 'Ten Mild');
            $sheet->setCellValue('Y2', 'Marcopolo Mild 16');
            $sheet->setCellValue('Z2', 'Insta Mild 16');

            $sheet->setCellValue('AA1', 'SKT');
            $sheet->mergeCells('AA1:AN1');
            $sheet->setCellValue('AA2', 'GK 12');
            $sheet->setCellValue('AB2', 'GK 10');
            $sheet->setCellValue('AC2', 'Galan Prima');
            $sheet->setCellValue('AD2', 'WK 12');
            $sheet->setCellValue('AE2', 'Djarum Coklat 12');
            $sheet->setCellValue('AF2', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AG2', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AH2', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AI2', 'GG Merah 12');
            $sheet->setCellValue('AJ2', 'Panamas');
            $sheet->setCellValue('AK2', '234 K');
            $sheet->setCellValue('AL2', '153 Kretek 12');
            $sheet->setCellValue('AM2', 'Mansion Kretek 12');
            $sheet->setCellValue('AN2', 'Sampoerna Prima 12');
        }
        else if ($regional == 2)
        {
            $sheet->setCellValue('F1', 'SKM HT');
            $sheet->mergeCells('F1:R1');
            $sheet->setCellValue('F2', 'WD 12');
            $sheet->setCellValue('G2', 'WD 16');
            $sheet->setCellValue('H2', 'GGS 12');
            $sheet->setCellValue('I2', 'GG Surya 16');
            $sheet->setCellValue('J2', 'GG Surya 12');
            $sheet->setCellValue('K2', 'GG International 12');
            $sheet->setCellValue('L2', 'GG Surya Coklat 12');
            $sheet->setCellValue('M2', 'Djarum Super 12');
            $sheet->setCellValue('N2', 'GG Signature 12');
            $sheet->setCellValue('O2', 'DJSP 16');
            $sheet->setCellValue('P2', 'On Bold');
            $sheet->setCellValue('Q2', 'DSS MF Edisi Bintang 12');
            $sheet->setCellValue('R2', 'Aroma Bold 16');

            $sheet->setCellValue('S1', 'SKM LT');
            $sheet->mergeCells('S1:AG1');
            $sheet->setCellValue('S2', 'DM 16');
            $sheet->setCellValue('T2', 'DMM 16');
            $sheet->setCellValue('U2', 'EVO 16');
            $sheet->setCellValue('V2', 'EVO 16 SE');
            $sheet->setCellValue('W2', 'EVO 12');
            $sheet->setCellValue('X2', 'Sampoerna A Mild 16');
            $sheet->setCellValue('Y2', 'LA Bold 20');
            $sheet->setCellValue('Z2', 'Sampoerna A Mild 12');
            $sheet->setCellValue('AA2', 'Class Mild 16');
            $sheet->setCellValue('AB2', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AC2', 'Neslite');
            $sheet->setCellValue('AD2', 'MG Mild 16');
            $sheet->setCellValue('AE2', 'Aroma Mile');
            $sheet->setCellValue('AF2', 'Camel Purple 12');
            $sheet->setCellValue('AG2', 'Camel Blue');

            $sheet->setCellValue('AH1', 'SKT');
            $sheet->mergeCells('AH1:AZ1');
            $sheet->setCellValue('AH2', 'WK 12');
            $sheet->setCellValue('AI2', 'WK SP 10');
            $sheet->setCellValue('AJ2', 'WKSL 16');
            $sheet->setCellValue('AK2', 'GK 12');
            $sheet->setCellValue('AL2', 'GK 10');
            $sheet->setCellValue('AM2', 'WY 12');
            $sheet->setCellValue('AN2', 'Arja');
            $sheet->setCellValue('AO2', 'Djarum Coklat 12');
            $sheet->setCellValue('AP2', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AQ2', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AR2', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AS2', 'GG Merah 12');
            $sheet->setCellValue('AT2', 'SAH');
            $sheet->setCellValue('AU2', '234 K');
            $sheet->setCellValue('AV2', 'GGJ');
            $sheet->setCellValue('AW2', 'DJ 76 Mangga');
            $sheet->setCellValue('AX2', 'Envio 12');
            $sheet->setCellValue('AY2', 'Juara Jambu');
            $sheet->setCellValue('AZ2', 'Sampoerna Prima 12');
        }
        else if ($regional == 3)
        {
            $sheet->setCellValue('F1', 'SKM HT');
            $sheet->mergeCells('F1:T1');
            $sheet->setCellValue('F2', 'WD 12');
            $sheet->setCellValue('G2', 'WD 16');
            $sheet->setCellValue('H2', 'GG Surya 16');
            $sheet->setCellValue('I2', 'GG Surya 12');
            $sheet->setCellValue('J2', 'GG International 12');
            $sheet->setCellValue('K2', 'GG Surya Coklat 12');
            $sheet->setCellValue('L2', 'Djarum Super 12');
            $sheet->setCellValue('M2', 'MGF 12');
            $sheet->setCellValue('N2', 'DJSP 16');
            $sheet->setCellValue('O2', 'Senior');
            $sheet->setCellValue('P2', 'Sukun Executive');
            $sheet->setCellValue('Q2', 'HS');
            $sheet->setCellValue('R2', 'Gajah Baru 12');
            $sheet->setCellValue('S2', 'Win Filter');
            $sheet->setCellValue('T2', 'Sergio');

            $sheet->setCellValue('U1', 'SKM LT');
            $sheet->mergeCells('U1:AN1');
            $sheet->setCellValue('U2', 'DM 16');
            $sheet->setCellValue('V2', 'DMM 16');
            $sheet->setCellValue('W2', 'EVO 16');
            $sheet->setCellValue('X2', 'EVO 12');
            $sheet->setCellValue('Y2', 'Actif MIL');
            $sheet->setCellValue('Z2', 'Sampoerna A Mild 16');
            $sheet->setCellValue('AA2', 'LA Bold 20');
            $sheet->setCellValue('AB2', 'Sampoerna A Mild 12');
            $sheet->setCellValue('AC2', 'Class Mild 16');
            $sheet->setCellValue('AD2', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AE2', 'Class Mild 16');
            $sheet->setCellValue('AF2', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AG2', 'LA Menthol');
            $sheet->setCellValue('AH2', 'A Mild Menthol');
            $sheet->setCellValue('AI2', 'Pro Mild');
            $sheet->setCellValue('AJ2', 'Saat Mild');
            $sheet->setCellValue('AK2', 'Win Mild');
            $sheet->setCellValue('AL2', 'LA Mangga');
            $sheet->setCellValue('AM2', 'Camel Blue');
            $sheet->setCellValue('AN2', 'LA Berry');

            $sheet->setCellValue('AO1', 'SKT');
            $sheet->mergeCells('AO1:BC1');
            $sheet->setCellValue('AO2', 'WK 12');
            $sheet->setCellValue('AP2', 'WKSL 16');
            $sheet->setCellValue('AQ2', 'WY 12');
            $sheet->setCellValue('AR2', 'Arja');
            $sheet->setCellValue('AS2', 'Djarum Coklat 12');
            $sheet->setCellValue('AT2', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AU2', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AV2', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AW2', 'GG Merah 12');
            $sheet->setCellValue('AX2', 'SAH');
            $sheet->setCellValue('AY2', '234 K');
            $sheet->setCellValue('AZ2', 'GG Jaya');
            $sheet->setCellValue('BA2', 'GG Sriwedari');
            $sheet->setCellValue('BB2', 'DJ 76 Mangga');
            $sheet->setCellValue('BC2', 'Sampoerna Prima 12');
        }
        else if ($regional == 4)
        {
            $sheet->setCellValue('F1', 'SKM HT');
            $sheet->mergeCells('F1:V1');
            $sheet->setCellValue('F2', 'WD 12');
            $sheet->setCellValue('G2', 'WD 16');
            $sheet->setCellValue('H2', 'GG Surya 16');
            $sheet->setCellValue('I2', 'GG Surya 12');
            $sheet->setCellValue('J2', 'GG Surya 12');
            $sheet->setCellValue('K2', 'GG International 12');
            $sheet->setCellValue('L2', 'GG Surya Coklat 12');
            $sheet->setCellValue('M2', 'Djarum Super 12');
            $sheet->setCellValue('N2', 'MGF 12');
            $sheet->setCellValue('O2', 'DJSP 12');
            $sheet->setCellValue('P2', 'DJSP 16');
            $sheet->setCellValue('Q2', 'Gajah Baru 12');
            $sheet->setCellValue('R2', 'Galang Baru 12');
            $sheet->setCellValue('S2', 'Ares Filter 12');
            $sheet->setCellValue('T2', 'Grow Filter 12');
            $sheet->setCellValue('U2', 'Raptor Filter 12');
            $sheet->setCellValue('V2', 'Grendel 12');

            $sheet->setCellValue('W1', 'SKM LT');
            $sheet->mergeCells('W1:AL1');
            $sheet->setCellValue('W2', 'DM 16');
            $sheet->setCellValue('X2', 'DMM 16');
            $sheet->setCellValue('Y2', 'EVO 16');
            $sheet->setCellValue('Z2', 'EVO 12');
            $sheet->setCellValue('AA2', 'Sampoerna A Mild 16');
            $sheet->setCellValue('AB2', 'LA Bold 20');
            $sheet->setCellValue('AC2', 'Sampoerna A Mild 16');
            $sheet->setCellValue('AD2', 'LA Bold 20');
            $sheet->setCellValue('AE2', 'Sampoerna A Mild 12');
            $sheet->setCellValue('AF2', 'Class Mild 16');
            $sheet->setCellValue('AG2', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AH2', 'LA Menthol');
            $sheet->setCellValue('AI2', 'A Mild Menthol');
            $sheet->setCellValue('AJ2', 'Pro Mild');
            $sheet->setCellValue('AK2', 'Grow Mild');
            $sheet->setCellValue('AL2', 'Camel Menthol Option Purple 12');

            $sheet->setCellValue('AM1', 'SKT');
            $sheet->mergeCells('AM1:BB1');
            $sheet->setCellValue('AM2', 'WK 12');
            $sheet->setCellValue('AN2', 'WKSL 16');
            $sheet->setCellValue('AO2', 'WY 12');
            $sheet->setCellValue('AP2', 'Arja');
            $sheet->setCellValue('AQ2', 'SAH');
            $sheet->setCellValue('AR2', '234 K');
            $sheet->setCellValue('AS2', 'GG Jaya');
            $sheet->setCellValue('AU2', 'Djarum Coklat 12');
            $sheet->setCellValue('AV2', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AW2', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AX2', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AY2', 'GG Merah 12');
            $sheet->setCellValue('AZ2', 'Alami Kretek');
            $sheet->setCellValue('BA2', 'Sampoerna Prima 12');
            $sheet->setCellValue('BB2', 'Chief Kretek 12');
        }
        else if ($regional == 5)
        {
            $sheet->setCellValue('F1', 'SKM HT');
            $sheet->mergeCells('F1:S1');
            $sheet->setCellValue('F2', 'WD 12');
            $sheet->setCellValue('G2', 'WD 16');
            $sheet->setCellValue('H2', 'GG Surya 16');
            $sheet->setCellValue('I2', 'GG Surya 12');
            $sheet->setCellValue('J2', 'GG International 12');
            $sheet->setCellValue('K2', 'GG Surya Coklat 12');
            $sheet->setCellValue('L2', 'Djarum Super 12');
            $sheet->setCellValue('M2', 'MGF 12');
            $sheet->setCellValue('N2', 'DJSP 12');
            $sheet->setCellValue('O2', 'DJSP 16');
            $sheet->setCellValue('P2', 'Crystal Late 12');
            $sheet->setCellValue('Q2', 'GCrystal 16');
            $sheet->setCellValue('R2', 'Glory 16');
            $sheet->setCellValue('S2', 'Raptor 12');

            $sheet->setCellValue('T1', 'SKM LT');
            $sheet->mergeCells('T1:AC1');
            $sheet->setCellValue('T2', 'DM 16');
            $sheet->setCellValue('U2', 'DMM 16');
            $sheet->setCellValue('V2', 'EVO 16');
            $sheet->setCellValue('W2', 'Sampoerna A Mild 16');
            $sheet->setCellValue('X2', 'LA Bold 20');
            $sheet->setCellValue('Y2', 'Sampoerna A Mild 12');
            $sheet->setCellValue('Z2', 'Class Mild 16');
            $sheet->setCellValue('AA2', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AB2', 'LA Lights 16');
            $sheet->setCellValue('AC2', 'Esse');

            $sheet->setCellValue('AD1', 'SKT');
            $sheet->mergeCells('AD1:AP1');
            $sheet->setCellValue('AD2', 'WK 12');
            $sheet->setCellValue('AE2', 'WKSL 16');
            $sheet->setCellValue('AF2', 'WY 12');
            $sheet->setCellValue('AG2', 'Arja');
            $sheet->setCellValue('AH2', 'Djarum Coklat 12');
            $sheet->setCellValue('AI2', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AJ2', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AK2', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AL2', 'GG Merah 12');
            $sheet->setCellValue('AM2', 'SAH');
            $sheet->setCellValue('AN2', '234 K');
            $sheet->setCellValue('AO2', 'DJ 76 Mangga');
            $sheet->setCellValue('AP2', 'Sampoerna Prima 12');
        }
        else if ($regional == 6)
        {
            $sheet->setCellValue('F1', 'SKM HT');
            $sheet->mergeCells('F1:R1');
            $sheet->setCellValue('F2', 'WD 12');
            $sheet->setCellValue('G2', 'WD 16');
            $sheet->setCellValue('H2', 'GGS 12');
            $sheet->setCellValue('I2', 'GG Surya 16');
            $sheet->setCellValue('J2', 'GG Surya 12');
            $sheet->setCellValue('K2', 'GG International 12');
            $sheet->setCellValue('L2', 'GG Surya Coklat 12');
            $sheet->setCellValue('M2', 'Djarum Super 12');
            $sheet->setCellValue('N2', 'GG Signature 12');
            $sheet->setCellValue('O2', 'DJSP 16');
            $sheet->setCellValue('P2', 'On Bold');
            $sheet->setCellValue('Q2', 'DSS MF Edisi Bintang 12');
            $sheet->setCellValue('R2', 'Aroma Bold 16');

            $sheet->setCellValue('S1', 'SKM LT');
            $sheet->mergeCells('S1:AG1');
            $sheet->setCellValue('S2', 'DM 16');
            $sheet->setCellValue('T2', 'DMM 16');
            $sheet->setCellValue('U2', 'EVO 16');
            $sheet->setCellValue('V2', 'EVO 16 SE');
            $sheet->setCellValue('W2', 'EVO 12');
            $sheet->setCellValue('X2', 'Sampoerna A Mild 16');
            $sheet->setCellValue('Y2', 'LA Bold 20');
            $sheet->setCellValue('Z2', 'Sampoerna A Mild 12');
            $sheet->setCellValue('AA2', 'Class Mild 16');
            $sheet->setCellValue('AB2', 'LA Ice Purple Boost 16');
            $sheet->setCellValue('AC2', 'Neslite');
            $sheet->setCellValue('AD2', 'MG Mild 16');
            $sheet->setCellValue('AE2', 'Aroma Mile');
            $sheet->setCellValue('AF2', 'Camel Purple 12');
            $sheet->setCellValue('AG2', 'Camel Blue');

            $sheet->setCellValue('AH1', 'SKT');
            $sheet->mergeCells('AH1:AZ1');
            $sheet->setCellValue('AH2', 'WK 12');
            $sheet->setCellValue('AI2', 'WK SP 10');
            $sheet->setCellValue('AJ2', 'WKSL 16');
            $sheet->setCellValue('AK2', 'GK 12');
            $sheet->setCellValue('AL2', 'GK 10');
            $sheet->setCellValue('AM2', 'WY 12');
            $sheet->setCellValue('AN2', 'Arja');
            $sheet->setCellValue('AO2', 'Djarum Coklat 12');
            $sheet->setCellValue('AP2', 'Dji Sam Soe Kretek 12');
            $sheet->setCellValue('AQ2', 'Dji Sam Soe Super Premium 12');
            $sheet->setCellValue('AR2', 'Sampoerna Hijau 12');
            $sheet->setCellValue('AS2', 'GG Merah 12');
            $sheet->setCellValue('AT2', 'SAH');
            $sheet->setCellValue('AU2', '234 K');
            $sheet->setCellValue('AV2', 'GGJ');
            $sheet->setCellValue('AW2', 'DJ 76 Mangga');
            $sheet->setCellValue('AX2', 'Envio 12');
            $sheet->setCellValue('AY2', 'Juara Jambu');
            $sheet->setCellValue('AZ2', 'Sampoerna Prima 12');
        }

        $startCol = Coordinate::columnIndexFromString('F');
        $endCol   = Coordinate::columnIndexFromString('BC');

        for ($col = $startCol; $col <= $endCol; $col++) {
            $columnLetter = Coordinate::stringFromColumnIndex($col);
            $sheet->getColumnDimension($columnLetter)->setWidth(15);
        }

        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getStyle('A1:BC2')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:BC2')->getFont()->setBold(true);

        $sheet->getStyle('A1:BC2')->getAlignment()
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

}