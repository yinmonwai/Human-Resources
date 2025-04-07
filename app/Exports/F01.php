<?php

namespace App\Exports;

// use App\Models\F01;

use App\Models\OfficeSalary;
use App\Models\Payscale;
use App\Models\Rank;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class F01 implements FromView ,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public $selectedMonth, $monthName,$monthNumber, $burmeseyear, $budgetYear, $divisionId;
    public function __construct($selectedMonth, $monthName, $burmeseyear, $budgetYear,$monthNumber)
    {
        $this->selectedMonth = $selectedMonth;
        $this->monthName = $monthName;
        $this->burmeseyear = $burmeseyear;
        $this->budgetYear = $budgetYear;
        $this->monthNumber = $monthNumber;
        
    }
    public function view(): View
    {
        $first_payscales = Payscale::where('staff_type_id', 1)
                           ->where('id', 1)
                           ->get();

        $second_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 2)
        ->get();
        $third_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 3)
        ->get();
        $fourth_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 4)
        ->get();
        $fifth_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 5)
        ->get();
        $six_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 6)
        ->get();
        $seven_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 7)
        ->get();
        $eight_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 8)
        ->get();
        $nine_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 9)
        ->get();
        $ten_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 10)
        ->get();
        $eleven_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 11)
        ->get();
        $twelve_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 12)
        ->get();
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
        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }
        $data = [
            'first_payscales' => $first_payscales,
            'second_payscales' => $second_payscales,
            'third_payscales' => $third_payscales,
            'fourth_payscales' => $fourth_payscales,
            'fifth_payscales' => $fifth_payscales,
            'six_payscales' => $six_payscales,
            'seven_payscales' => $seven_payscales,
            'eight_payscales' => $eight_payscales,
            'nine_payscales' => $nine_payscales,
            'ten_payscales' => $ten_payscales,
            'eleven_payscales' => $eleven_payscales,
            'twelve_payscales' => $twelve_payscales,
            'first_office_salaries' => $first_office_salaries,
            'second_office_salaries' => $second_office_salaries,
            'third_office_salaries' => $third_office_salaries,
            'fourth_office_salaries' => $fourth_office_salaries,
            'fifth_office_salaries' => $fifth_office_salaries,
            'six_office_salaries' => $six_office_salaries,
            'seven_office_salaries' => $seven_office_salaries,
            'eight_office_salaries' => $eight_office_salaries,
            'nine_office_salaries' => $nine_office_salaries,
            'ten_office_salaries' => $ten_office_salaries,
            'eleven_office_salaries' => $eleven_office_salaries,
            'twelve_office_salaries' => $twelve_office_salaries,
            'monthNumber' =>$this->monthNumber,
        ];
        return view('excel_reports.staff_salary_list', $data);
    }
    public function styles(Worksheet $sheet)
    {
        // Set paper size and orientation
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_LEGAL); // Set paper size to A4
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE); // Set orientation to Landscape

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
        $sheet->getColumnDimension('B')->setWidth(25.82);
        $sheet->getColumnDimension('C')->setWidth(30.09);
        $sheet->getColumnDimension('D')->setWidth(26.82);
        $sheet->getColumnDimension('E')->setWidth(14.64);
        $sheet->getColumnDimension('F')->setWidth(16.09);
        $sheet->getColumnDimension('G')->setWidth(13.82);
        $sheet->getColumnDimension('H')->setWidth(27.64);
        $sheet->getColumnDimension('I')->setWidth(14.36);
        $sheet->getColumnDimension('J')->setWidth(14.36);
        // $sheet->getColumnDimension('K')->setWidth(17.36);
        // $sheet->getColumnDimension('L')->setWidth(10.77);

        $sheet->getRowDimension(1)->setRowHeight(40);
        $sheet->getRowDimension(2)->setRowHeight(40);

        $sheet->getRowDimension(4)->setRowHeight(75);
        
        $sheet->removeRow(3);

        $sheet->getStyle('A1:A2')->applyFromArray([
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



        $sheet->getStyle("A3:$highestColumn$highestRow")->applyFromArray([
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
