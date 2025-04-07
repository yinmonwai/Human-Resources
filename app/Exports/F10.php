<?php

namespace App\Exports;

use App\Models\Salary;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
class F10 implements FromView ,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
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
        $query = Salary::with('staff', 'rank')
    ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
    ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
    ->whereHas('staff', function ($staffQuery) {
        $staffQuery->where('current_rank_id', 1)
                   ->whereHas('currentRank', function ($q) {
                       $q->where('staff_type_id', 1);
                   });
    });

$first_salaries = $query->get();
$totalfirstStaff = $first_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
    ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
    ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
    ->whereHas('staff', function ($staffQuery) {
        $staffQuery->where('current_rank_id', 2)
                   ->whereHas('currentRank', function ($q) {
                       $q->where('staff_type_id', 1);
                   });
    });

  $second_salaries = $query->get();
  $totalsecondStaff = $second_salaries->unique('staff_id')->count();


  $query = Salary::with('staff', 'rank')
    ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
    ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
    ->whereHas('staff', function ($staffQuery) {
        $staffQuery->where('current_rank_id', 3)
                   ->whereHas('currentRank', function ($q) {
                       $q->where('staff_type_id', 1);
                   });
    });

  $third_salaries = $query->get();
  $totalthirdStaff = $third_salaries->unique('staff_id')->count();

  $query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 4)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 1);
                 });
  });

$fourth_salaries = $query->get();
$totalfourthStaff = $fourth_salaries->unique('staff_id')->count();


$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 5)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 1);
                 });
  });
$five_salaries = $query->get();
$totalfiveStaff = $five_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 6)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 1);
                 });
  });
$six_salaries = $query->get();
$totalsixStaff = $five_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 7)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$seven_salaries = $query->get();
$totalsevenStaff = $seven_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 8)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$eight_salaries = $query->get();
$totaleightStaff = $eight_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 9)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$nine_salaries = $query->get();
$totalnineStaff = $nine_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 10)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$ten_salaries = $query->get();
$totaltenStaff = $ten_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 11)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$eleven_salaries = $query->get();
$totalelevenStaff = $eleven_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 12)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$twelve_salaries = $query->get();
$totaltwelveStaff = $twelve_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 13)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$thirteen_salaries = $query->get();
$totalthirteenStaff = $thirteen_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 14)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$fourthteen_salaries = $query->get();
$totalfourthteenStaff = $fourthteen_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 15)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$fifthteen_salaries = $query->get();
$totalfifthteenStaff = $fifthteen_salaries->unique('staff_id')->count();


$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 16)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$sixteen_salaries = $query->get();
$totalsixteenStaff = $sixteen_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 17)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$seventeen_salaries = $query->get();
$totalseventeenStaff = $seventeen_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 18)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$eighteen_salaries = $query->get();
$totaleighteenStaff = $eighteen_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 19)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$nineteen_salaries = $query->get();
$totalnineteenStaff = $nineteen_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 20)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$twenty_salaries = $query->get();
$totaltwentyStaff = $twenty_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 21)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$twentyone_salaries = $query->get();
$totaltwentyoneStaff = $twentyone_salaries->unique('staff_id')->count();

$query = Salary::with('staff', 'rank')
  ->whereYear('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->year)
  ->whereMonth('salary_month', \Carbon\Carbon::parse($this->selectedMonth)->month)
  ->whereHas('staff', function ($staffQuery) {
      $staffQuery->where('current_rank_id', 22)
                 ->whereHas('currentRank', function ($q) {
                     $q->where('staff_type_id', 2);
                 });
  });
$twentytwo_salaries = $query->get();
$totaltwentytwoStaff = $twentytwo_salaries->unique('staff_id')->count();
        return view('excel_reports.yangon_staff_april_salary_list', [
            'first_salaries'=>$first_salaries,
            'totalfirstStaff' =>$totalfirstStaff,
            'second_salaries' => $second_salaries,
            'totalsecondStaff' => $totalsecondStaff,
            'third_salaries' => $third_salaries,
            'totalthirdStaff' => $totalthirdStaff,
            'fourth_salaries' => $fourth_salaries,
            'totalfourthStaff' => $totalfourthStaff,
            'five_salaries' => $five_salaries,
            'totalfiveStaff' =>$totalfiveStaff,
            'six_salaries' => $six_salaries,
            'totalsixStaff' => $totalsixStaff,
            'seven_salaries' => $seven_salaries,
            'totalsevenStaff' => $totalsevenStaff,
            'eight_salaries' => $eight_salaries,
            'totaleightStaff' => $totaleightStaff,
            'nine_salaries' => $nine_salaries,
            'totalnineStaff' => $totalnineStaff,
            'ten_salaries' => $ten_salaries,
            'totaltenStaff' => $totaltenStaff,
            'eleven_salaries' => $eleven_salaries,
            'totalelevenStaff' => $totalelevenStaff,
            'twelve_salaries' => $twelve_salaries,
            'totaltwelveStaff' => $totaltwelveStaff,
            'thirteen_salaries' => $thirteen_salaries,
            'totalthirteenStaff' => $totalthirteenStaff,
            'fourthteen_salaries' => $fourthteen_salaries,
            'totalfourthteenStaff' => $totalfourthteenStaff,
            'fifthteen_salaries' => $fifthteen_salaries,
            'totalfifthteenStaff' => $totalfifthteenStaff,
            'sixteen_salaries' => $sixteen_salaries,
            'totalsixteenStaff' => $totalsixteenStaff,
            'seventeen_salaries' => $seventeen_salaries,
            'totalseventeenStaff' => $totalseventeenStaff,
            'eighteen_salaries' => $eighteen_salaries,
            'totaleighteenStaff' => $totaleighteenStaff,
            'nineteen_salaries' => $nineteen_salaries,
            'totalnineteenStaff' => $totalnineteenStaff,
            'twenty_salaries' => $twenty_salaries,
            'totaltwentyStaff' => $totaltwentyStaff,
            'twentyone_salaries'=> $twentyone_salaries,
            'totaltwentyoneStaff'=>$totaltwentyoneStaff,
            'twentytwo_salaries'=>$twentytwo_salaries,
            'totaltwentytwoStaff' => $totaltwentytwoStaff,
            'selectedMonth'=> $this->selectedMonth,
            
        ]);
    }

    public function styles(Worksheet $sheet)
    {

    $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_LEGAL);

    $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);

    // Set page margins (in inches)
    $sheet->getPageMargins()->setTop(0.3);
    $sheet->getPageMargins()->setHeader(0.3);
    $sheet->getPageMargins()->setLeft(0.29);
    $sheet->getPageMargins()->setRight(0.17);
    $sheet->getPageMargins()->setBottom(0.5);
    $sheet->getPageMargins()->setFooter(0.3);


  
    $sheet->getPageSetup()->setFitToWidth(1);
    $sheet->getPageSetup()->setFitToHeight(0);

    $sheet->getPageSetup()->setScale(75);

    // Enable gridlines for unbordered areas
    $sheet->setShowGridlines(true);
    // $sheet->setPrintGridlines(true);

    // Dynamically calculate the highest row and column
    $highestRow = $sheet->getHighestRow(); // e.g. 19
    $highestColumn = $sheet->getHighestColumn(); // e.g. 'N'

    $sheet->getColumnDimension('A')->setWidth(3.36);
    $sheet->getColumnDimension('B')->setWidth(30.18);
    $sheet->getColumnDimension('C')->setWidth(17.55);
    $sheet->getColumnDimension('D')->setWidth(19.36);
    $sheet->getColumnDimension('E')->setWidth(13.36);
    $sheet->getColumnDimension('F')->setWidth(16.64);
    $sheet->getColumnDimension('G')->setWidth(14.82);
    $sheet->getColumnDimension('H')->setWidth(16.64);
    $sheet->getColumnDimension('I')->setWidth(12.18);
    $sheet->getColumnDimension('J')->setWidth(10.64);
    $sheet->getColumnDimension('K')->setWidth(15.09);
    $sheet->getColumnDimension('L')->setWidth(18.64);
    $sheet->getColumnDimension('M')->setWidth(15.18);
    $sheet->getColumnDimension('N')->setWidth(18.91);
    $sheet->getColumnDimension('O')->setWidth(9.09);
    $sheet->getColumnDimension('P')->setWidth(10.36);
   
   
   
    

    $sheet->getRowDimension(1)->setRowHeight(19.5);
    $sheet->getRowDimension(2)->setRowHeight(39);
    // $sheet->getRowDimension(3)->setRowHeight(30);
    $sheet->getRowDimension(4)->setRowHeight(58.5);
    $sheet->getRowDimension(5)->setRowHeight(16.5);
    $sheet->getRowDimension(6)->setRowHeight(16.5);
    $sheet->getRowDimension(7)->setRowHeight(30);
    $sheet->getRowDimension(8)->setRowHeight(30);
   


    $sheet->removeRow(3);
    // $sheet->removeRow(9);

    $row=4;

    $sheet->getStyle('A1:P1')->applyFromArray([
        'font' => [
            'name' => 'Pyidaungsu',
            'size' => 11,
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
            'size' => 11,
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
            'size' => 11,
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
