<?php

namespace App\Exports;

use App\Models\OfficeSalary;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class PE01 implements FromView ,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     return PE01::all();
    // }

    public $selectedMonth, $monthName, $burmeseyear, $budgetYear;
    public function __construct($selectedMonth, $monthName, $burmeseyear, $budgetYear)
    {
        $this->selectedMonth = $selectedMonth;
        $this->monthName = $monthName;
        $this->burmeseyear = $burmeseyear;
        $this->budgetYear = $budgetYear;
        
    }

    public function view(): View
    {
        
        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $first_office_salaries = $query
            ->where('payscale_id', 1)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 1);
            })
            ->get();
        $query = OfficeSalary::query();
        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $second_office_salaries = $query
            ->where('payscale_id', 2)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 1);
            })
            ->get();

        $totalsecondStaff = $second_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $third_office_salaries = $query
            ->where('payscale_id', 3)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 1);
            })
            ->get();

        $totalthirdStaff = $third_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $fourth_office_salaries = $query
            ->where('payscale_id', 4)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 1);
            })
            ->get();

        $totalfourthStaff = $fourth_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $fifth_office_salaries = $query
            ->where('payscale_id', 5)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 1);
            })
            ->get();

        $totalfifthStaff = $fifth_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $six_office_salaries = $query
            ->where('payscale_id', 6)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 1);
            })
            ->get();

        $totalsixStaff = $six_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $seven_office_salaries = $query
            ->where('payscale_id', 7)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 2);
            })
            ->get();

        $totalsevenStaff = $seven_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $eight_office_salaries = $query
            ->where('payscale_id', 8)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 2);
            })
            ->get();

        $totaleightStaff = $eight_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $nine_office_salaries = $query
            ->where('payscale_id', 9)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 2);
            })
            ->get();

        $totalnineStaff = $nine_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $ten_office_salaries = $query
            ->where('payscale_id', 10)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 2);
            })
            ->get();

        $totaltenStaff = $ten_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $eleven_office_salaries = $query
            ->where('payscale_id', 11)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 2);
            })
            ->get();

        $totalelevenStaff = $eleven_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $twelve_office_salaries = $query
            ->where('payscale_id', 12)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 2);
            })
            ->get();

        $totaltwelveStaff = $twelve_office_salaries->unique('staff_id')->count();

        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }

        $thirteen_office_salaries = $query
            ->where('payscale_id', 13)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 3);
            })
            ->get();

        $totalthirteenStaff = $thirteen_office_salaries->unique('staff_id')->count();
        return view('excel_reports.yangon_office_staff', [
            'first_office_salaries' => $first_office_salaries,
            'second_office_salaries' => $second_office_salaries,
            'totalsecondStaff' => $totalsecondStaff,
            'third_office_salaries' => $third_office_salaries,
            'totalthirdStaff' => $totalthirdStaff,
            'fourth_office_salaries' => $fourth_office_salaries,
            'totalfourthStaff' => $totalfourthStaff,
            'fifth_office_salaries' => $fifth_office_salaries,
            'totalfifthStaff' => $totalfifthStaff,
            'six_office_salaries' => $six_office_salaries,
            'totalsixStaff' => $totalsixStaff,
            'seven_office_salaries' => $seven_office_salaries,
            'totalsevenStaff' => $totalsevenStaff,
            'eight_office_salaries' => $eight_office_salaries,
            'totaleightStaff' => $totaleightStaff,
            'nine_office_salaries' => $nine_office_salaries,
            'totalnineStaff' => $totalnineStaff,
            'ten_office_salaries' => $ten_office_salaries,
            'totaltenStaff' => $totaltenStaff,
            'eleven_office_salaries' => $eleven_office_salaries,
            'totalelevenStaff' => $totalelevenStaff,
            'twelve_office_salaries' => $twelve_office_salaries,
            'totaltwelveStaff' => $totaltwelveStaff,
            'thirteen_office_salaries' => $thirteen_office_salaries,
            'totalthirteenStaff' => $totalthirteenStaff,
            'selectedMonth' => $this->selectedMonth,
            'monthName' => $this->monthName,
            'burmeseyear' => $this->burmeseyear,
            'budgetYear' => $this->budgetYear,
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
    $sheet->getColumnDimension('B')->setWidth(30);
    $sheet->getColumnDimension('C')->setWidth(15);
    $sheet->getColumnDimension('D')->setWidth(15);
    $sheet->getColumnDimension('E')->setWidth(15);
    $sheet->getColumnDimension('F')->setWidth(15);
    $sheet->getColumnDimension('G')->setWidth(15);
    $sheet->getColumnDimension('H')->setWidth(15);
    $sheet->getColumnDimension('I')->setWidth(15);
    $sheet->getColumnDimension('J')->setWidth(15);
    $sheet->getColumnDimension('K')->setWidth(15);
    $sheet->getColumnDimension('L')->setWidth(15);
    $sheet->getColumnDimension('M')->setWidth(15);
    $sheet->getColumnDimension('N')->setWidth(15);
    $sheet->getColumnDimension('O')->setWidth(15);
    $sheet->getColumnDimension('P')->setWidth(15);
    $sheet->getColumnDimension('Q')->setWidth(15);
    $sheet->getColumnDimension('R')->setWidth(15);
    $sheet->getColumnDimension('S')->setWidth(15);
    $sheet->getColumnDimension('T')->setWidth(20);
   
   
    

    $sheet->getRowDimension(1)->setRowHeight(40);
    $sheet->getRowDimension(2)->setRowHeight(30);
    // $sheet->getRowDimension(3)->setRowHeight(30);
    $sheet->getRowDimension(4)->setRowHeight(60);
    $sheet->getRowDimension(5)->setRowHeight(30);
    $sheet->getRowDimension(6)->setRowHeight(30);
    $sheet->getRowDimension(7)->setRowHeight(30);
    $sheet->getRowDimension(8)->setRowHeight(30);
   


    $sheet->removeRow(3);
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
    $sheet->getStyle('A3')->applyFromArray([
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
    $sheet->getStyle("A3:$highestColumn$highestRow")->applyFromArray([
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
