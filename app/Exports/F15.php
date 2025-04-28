<?php

namespace App\Exports;

use App\Models\Salary;
use App\Models\Staff;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class F15 implements FromView, WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */

public $staff_id, $staff;
public $selectedFinancialYear;
public $financialYears = [];
public $salariesByMonth = [];

public function mount()
{
    $this->generateFinancialYears();
}

private function generateFinancialYears()
{
    for ($year = 2025; $year >= 2015; $year--) {
        $this->financialYears[] = [
            'start' => "$year-04", // 2025-04
            'end'   => ($year + 1) . "-03", // 2026-03
            'display' => "$year - " . ($year + 1)
        ];
    }
}
public function __construct($selectedFinancialYear,$staff)
{
    $this->selectedFinancialYear = $selectedFinancialYear;
    $this->staff = $staff;
}
    public function view(): View
    {
        $query = Salary::with('staff', 'rank')
        ->where('staff_id', $this->staff_id);

    $salaries = [];

    if ($this->selectedFinancialYear) {
        $startYear = substr($this->selectedFinancialYear, 0, 4);
        $startDate = "$startYear-04-01";
        $endDate = ($startYear + 1) . "-03-31";

        $query->whereBetween('salary_month', [$startDate, $endDate]);
        $salaries = $query->orderBy('salary_month')->get();
    }

    $this->salariesByMonth = [];
    foreach ($salaries as $salary) {
        if ($salary->salary_month instanceof \Carbon\Carbon) {
            $this->salariesByMonth[$salary->salary_month->format('Y-m')] = $salary;
        }
    }
    $this->staff = Staff::find($this->staff_id);
        return view('excel_reports.finance_salary_list_report',[
            'selectedFinancialYear' => $this->selectedFinancialYear,
            'salariesByMonth' => $this->salariesByMonth, 
        ]);
    }
    public function styles(Worksheet $sheet)
    {

    // Set paper size and orientation
    $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_LEGAL); // Set paper size to A4
    $sheet->getPageSetup()->setOrientation(PageSetUp::ORIENTATION_LANDSCAPE); // Set orientation to Landscape

    // Fit to page width
    $sheet->getPageSetup()->setFitToWidth(1);
    $sheet->getPageSetup()->setFitToHeight(0);

    $sheet->getPageSetup()->setScale(100);

    // Enable gridlines for unbordered areas
    $sheet->setShowGridlines(true);
    // $sheet->setPrintGridlines(true);

    // Dynamically calculate the highest row and column
    $highestRow = $sheet->getHighestRow(); // e.g. 19
    $highestColumn = $sheet->getHighestColumn(); // e.g. 'N'

    $sheet->getColumnDimension('A')->setWidth(7);
    $sheet->getColumnDimension('B')->setWidth(20);
    $sheet->getColumnDimension('C')->setWidth(15);
    $sheet->getColumnDimension('D')->setWidth(15);
    $sheet->getColumnDimension('E')->setWidth(15);
    $sheet->getColumnDimension('F')->setWidth(15);
    $sheet->getColumnDimension('G')->setWidth(15);
    $sheet->getColumnDimension('H')->setWidth(15);
    $sheet->getColumnDimension('I')->setWidth(15);
    $sheet->getColumnDimension('J')->setWidth(15);
    $sheet->getRowDimension(1)->setRowHeight(40);
    // $sheet->getRowDimension(2)->setRowHeight(20);
    $sheet->getRowDimension(3)->setRowHeight(40);
    $sheet->getRowDimension(4)->setRowHeight(60);
    $sheet->getRowDimension(5)->setRowHeight(30);
    $sheet->getRowDimension(6)->setRowHeight(30);
    $sheet->getRowDimension(7)->setRowHeight(30);
    // $sheet->getRowDimension(8)->setRowHeight(50);
   


    $sheet->removeRow(2);
    // $sheet->removeRow(9);

    $row=4;

    $sheet->getStyle('A1:G5')->applyFromArray([
        'font' => [
            'name' => 'Pyidaungsu',
            'size' => 13,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        ],
        'borders' => [
            'outline' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE, // Default gridline
            ],
        ],
    ]);
    $sheet->getStyle('A2')->applyFromArray([
        'font' => [
            'name' => 'Pyidaungsu',
            'size' => 13,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        ],
        'borders' => [
            'outline' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE, 
            ],
        ],
    ]);
    $sheet->getStyle("A2:$highestColumn$highestRow")->applyFromArray([
        'font' => [
            'name' => 'Pyidaungsu',
            'size' => 13,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, // Custom alignment for A and B
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['argb' => 'FF000000'], // Black border
            ],
        ],
    ]);
    }
}
