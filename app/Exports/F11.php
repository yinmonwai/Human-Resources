<?php

namespace App\Exports;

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
class F11 implements FromView, WithStyles
{
    /**
     * @return \Illuminate\Support\Collection
     */

    public $selectedMonth, $salaries, $total_salary, $staff_id, $total_addition, $tax, $tax_relief_20_percent, $name, $rank, $payscale;
    public function __construct($staff_id, $name, $rank, $payscale, $salaries, $total_salary, $selectedMonth, $total_addition, $tax, $tax_relief_20_percent)
    {
        $this->staff_id = $staff_id;
        $this->name = $name;
        $this->rank = $rank;
        $this->payscale = $payscale;
        $this->salaries = $salaries;
        $this->total_salary = $total_salary;
        $this->selectedMonth = $selectedMonth;
        $this->total_addition = $total_addition;
        $this->tax = $tax;
        $this->tax_relief_20_percent = $tax_relief_20_percent;
    }

    
    public function view(): View
    {
        $staff = Staff::with('payscale')->find($this->staff_id);
       
        if($staff){
            $this->name = $staff->name ?? "";
            $this->rank = $staff->currentRank->name ?? "";
            $this->payscale = $staff->payscale->name ?? "";
        }
        $range = $this->getBudgetYearRange();

        return view('excel_reports.payscale_list_report', [
            'staff' => $staff,
            'name' => $this->name,
            'rank' => $this->rank,
            'payscale' => $this->payscale,
            'salaries' => $this->salaries,
            'total_salary' => $this->total_salary,
            'range' => $range,
            'selectedMonth' => $this->selectedMonth,
            'total_addition' => $this->total_addition,
            'tax' => $this->tax,
            'tax_relief_20_percent' => $this->tax_relief_20_percent,

        ]);
    }
    public function array(): array
{
    return [
        ['Staff ID', 'Name', 'Rank', 'Payscale', 'Total Salary'],
        [$this->staff_id, $this->name, $this->rank, $this->payscale, $this->total_salary]
    ];
}


    public function getBudgetYearRange()
    {
        $date = Carbon::createFromFormat('Y-m', $this->selectedMonth);
        $year = $date->month >= 4 ? $date->year : $date->year - 1;

        return [
            'start' => Carbon::create($year, 4, 1)->format('Y-m-d'),
            'end' => Carbon::create($year + 1, 3, 31)->format('Y-m-d'),
        ];
    }

    public function searchSalaries()
    {

        $range = $this->getBudgetYearRange();

        return Salary::where('staff_id', $this->staff_id)
            ->whereBetween('salary_month', [$range['start'], $range['end']])
            ->orderBy('salary_month', 'asc')
            ->get();
        $this->getTotalSalaryProperty();
        $this->getTaxRelief20Percent();
    }

    public function getTotalSalaryProperty()
    {
        $this->total_salary = $this->salaries->sum('current_salary');
        return $this->total_salary;
    }
    public function getTotalAddition()
    {
        $this->total_addition = $this->salaries->sum('addition');
        return $this->total_addition;
    }

    public function getTax()
    {
        $this->tax = ($this->getTotalSalaryProperty() ?? 0) + ($this->getTotalAddition() ?? 0);
        return $this->tax;
    }


    public function getTaxRelief20Percent()
    {
        $tax = $this->getTax();
        $this->tax_relief_20_percent = $tax >= 480000 ? $tax * 0.2 : 0;
        return $this->tax_relief_20_percent;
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
