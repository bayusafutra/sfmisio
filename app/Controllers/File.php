<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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
            $sheet->setCellValue('F1', 'SKMHT');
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
        }

        $writer = new Xlsx($spreadsheet);

        $filename = 'Template_Survey_HJE.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

}