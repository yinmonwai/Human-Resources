<?php

namespace App\Exports;

use App\Models\Division;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
class F07 implements FromView ,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */

    // protected $selectedMonth, $divisionId;

    // public function __construct($selectedMonth, $divisionId)
    // {
    //     $this->selectedMonth = $selectedMonth;
    //     $this->divisionId = $divisionId;
    // }

   

    
    // public function view(): View
    // {
    //     $query = Salary::with('staff', 'rank', 'division')
    //     ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
    //     ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
    //     ->whereHas('staff', function ($staffQuery) {
    //         $staffQuery->where('current_rank_id', 23);
    //     });

    // if ($this->divisionId) {
    //     $query->where(function ($q) {
    //         $q->where('division_id', $this->divisionId)
    //           ->orWhereHas('staff', function ($staffQuery) {
    //               $staffQuery->where('division_id', $this->divisionId);
    //           });
    //     });
    // }

    // $salaries = $query->get();
    // $staffCount = $salaries->pluck('staff_id')->unique()->count();

        
    //     $data = [
    //         'salaries' => $salaries,
    //         'divisions' => Division::all(),
    //         'staffCount' => $staffCount,
    //         'selectedMonth' => $this->selectedMonth,
    //     ];
    //     return view('excel_reports.yangon_office_staff2',$data);
    // }
    // protected $selectedMonth, $divisionId;

    // public function __construct($selectedMonth, $divisionId)
    // {
    //     $this->selectedMonth = $selectedMonth;
    //     $this->divisionId = $divisionId;
    // }

    // public function getSalariesQuery()
    // {
    //     $query = Salary::with('staff', 'rank', 'division')
    //         ->whereYear('salary_month', Carbon::parse($this->selectedMonth)->year)
    //         ->whereMonth('salary_month', Carbon::parse($this->selectedMonth)->month)
    //         ->whereHas('staff', function ($staffQuery) {
    //             $staffQuery->where('current_rank_id', 23);
    //         });

    //     if ($this->divisionId) {
    //         $query->where(function ($q) {
    //             $q->where('division_id', $this->divisionId)
    //               ->orWhereHas('staff', function ($staffQuery) {
    //                   $staffQuery->where('division_id', $this->divisionId);
    //               });
    //         });
    //     }

    //     return $query;
    // }

    public $selectedMonth, $monthName, $burmeseyear, $budgetYear, $divisionId;

    public function __construct($selectedMonth, $monthName, $burmeseyear, $budgetYear, $divisionId)
    {
        $this->selectedMonth = $selectedMonth;
        $this->monthName = $monthName;
        $this->burmeseyear = $burmeseyear;
        $this->budgetYear = $budgetYear;
        $this->divisionId = $divisionId;
    }

    public function view(): View
    {
        // $salaries = $this->getSalariesQuery()->get();
        // $staffCount = $salaries->pluck('staff_id')->unique()->count();
        $query = Salary::with('staff', 'rank', 'division')
        ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
        ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
        ->whereHas('staff', function ($staffQuery) {
            $staffQuery->where('current_rank_id', 23);
        });

    if ($this->divisionId) {
        $query->where(function ($q) {
            $q->where('division_id', $this->divisionId)
              ->orWhereHas('staff', function ($staffQuery) {
                  $staffQuery->where('division_id', $this->divisionId);
              });
        });
    }

    $salaries = $query->get();
    $staffCount = $salaries->pluck('staff_id')->unique()->count();

        return view('excel_reports.yangon_office_staff2', [
            'salaries' => $salaries,
            'selectedMonth' => $this->selectedMonth,
            'monthName' => $this->monthName,
            'burmeseyear' => $this->burmeseyear,
            'budgetYear' => $this->budgetYear,
            'staffCount' => $staffCount,
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        // Set paper size and orientation
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_LEGAL); // Set paper size to A4
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE); // Set 

        // Fit to page width
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);

        $sheet->getPageSetup()->setScale(70);

        $sheet->getPageMargins()->setTop(0.75);
        $sheet->getPageMargins()->setRight(0.18);
        $sheet->getPageMargins()->setLeft(0.7);
        $sheet ->getPageMargins()->setBottom(0.67);
        $sheet->getPageMargins()->setHeader(0.3);
        $sheet->getPageMargins()->setFooter(0.67);

        // Enable gridlines for unbordered areas
        $sheet->setShowGridlines(true);
        // $sheet->setPrintGridlines(true);

        // Dynamically calculate the highest row and column
        $highestRow = $sheet->getHighestRow()-1; // e.g. 19
        $highestColumn = $sheet->getHighestColumn(); // e.g. 'N'

        $sheet->getColumnDimension('A')->setWidth(5.64);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(25);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(20);
        $sheet->getColumnDimension('G')->setWidth(20);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(20);
       

        $sheet->getRowDimension(1)->setRowHeight(40);
        $sheet->getRowDimension(2)->setRowHeight(40);
        // $sheet->getRowDimension(3)->setRowHeight(75);
        $sheet->getRowDimension(4)->setRowHeight(75);
        $sheet->getRowDimension(5)->setRowHeight(40);
        $sheet->getRowDimension(6)->setRowHeight(40);
        
        $sheet->removeRow(3);
        // $sheet->removeRow(4);

        $sheet->getStyle('A1:I2')->applyFromArray([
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



        $sheet->getStyle("A4:$highestColumn$highestRow")->applyFromArray([
            'font' => [
                'name' => 'Pyidaungsu',
                'bold' =>true,
                'size' => 13,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'], // Black border
                ],
            ],
        ]);
        $sheet->getStyle("A4:$highestColumn$highestRow")->applyFromArray([
            'font' => [
                'name' => 'Pyidaungsu',
                'bold' =>false,
                'size' => 13,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
