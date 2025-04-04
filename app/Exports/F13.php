<?php

namespace App\Exports;

use App\Models\Leave;
use App\Models\Salary;
use App\Models\Staff;
use App\Models\Payscale;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
class F13 implements FromView, WithStyles
{
    /**
     * @return \Illuminate\Support\Collection
     */

    public $leaves,$From,$To;
    public function __construct($leaves, $from = null, $to = null)
    {
        $this->leaves = $leaves;
        $this->From = $from;
        $this->To = $to;
       
    }

    public function collection()
    {
        return $this->leaves;
    }
    public function view(): View
    {
        return view('excel_reports.no_salary_leave_report', [
            'leaves' => $this->leaves,
        ]);
    }
    
    public function styles(Worksheet $sheet)
    {

        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_LEGAL); // Set paper size to A4
        $sheet->getPageSetup()->setOrientation(PageSetUp::ORIENTATION_PORTRAIT); // Set orientation to Landscape

        // Fit to page width
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);

        $sheet->getPageSetup()->setScale(85);

        // Enable gridlines for unbordered areas
        $sheet->setShowGridlines(true);
        // $sheet->setPrintGridlines(true);

        $sheet->getPageMargins()->setTop(0.75);
        $sheet->getPageMargins()->setHeader(0.3);
        $sheet->getPageMargins()->setLeft(0.75);
        $sheet->getPageMargins()->setRight(0.7);
        $sheet->getPageMargins()->setBottom(0.75);
        $sheet->getPageMargins()->setFooter(0.3);

        // Dynamically calculate the highest row and column
        $highestRow = $sheet->getHighestRow(); // e.g. 19
        $highestColumn = $sheet->getHighestColumn(); 
        
        $sheet->getColumnDimension('A')->setWidth(8.33+0.77);
        $sheet->getColumnDimension('B')->setWidth(1.22+0.77);
        $sheet->getColumnDimension('C')->setWidth(17.67+0.77);
        $sheet->getColumnDimension('D')->setWidth(1.22+0.77);
        $sheet->getColumnDimension('E')->setWidth(13.67+0.77);
        $sheet->getColumnDimension('F')->setWidth(1.22+0.77);
        $sheet->getColumnDimension('G')->setWidth(2.67+0.77);
        $sheet->getColumnDimension('H')->setWidth(2.56+0.77);
        $sheet->getColumnDimension('I')->setWidth(13.78+0.77);

        $row = 4;
        
    $sheet->getRowDimension(1)->setRowHeight(34.5);
    $sheet->getRowDimension(2)->setRowHeight(34.5);
    $sheet->getRowDimension(3)->setRowHeight(34.5);

    for ($row = 4; $row <= 17; $row++) {
        $sheet->getRowDimension($row)->setRowHeight(18);
    }

    for ($row = 18; $row <= 28; $row++) {
        $sheet->getRowDimension($row)->setRowHeight(34.5);
    }
    for ($row = 29; $highestRow <= 31; $row++) {
        $sheet->getRowDimension($row)->setRowHeight(18);
    }
        $sheet->getStyle('A1:D4')->applyFromArray([
            'font' => [
                'name' => 'Pyidaungsu',
                'size' => 11,
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE, // Default gridline
                ],
            ],
        ]);
        $sheet->getStyle('A3')->applyFromArray([
            'font' => [
                'name' => 'Pyidaungsu',
                'size' => 11,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE,
                ],
            ],
        ]);
        $sheet->getStyle("A18:I{$highestRow}")->applyFromArray([
            'font' => [
                'name' => 'Pyidaungsu',
                'size' => 11,
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT, // Custom alignment for A and B
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE,
                    'color' => ['argb' => 'FF000000'], // Black border
                ],
            ],
        ]);
    }
}
