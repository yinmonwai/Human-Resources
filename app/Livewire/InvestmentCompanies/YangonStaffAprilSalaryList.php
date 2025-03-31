<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\F10;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\Rank;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
class YangonStaffAprilSalaryList extends Component
{
    public $selectedMonth;
    public $monthName, $monthNumber;
    public $year,$burmese;
    public $budgetYear;
    public $burmeseyear;
    public $staff;
    public  $divisionId;
    public function updatedSelectedMonth($value)
{
    if ($value) {
        Carbon::setLocale('my');
        $date = Carbon::createFromFormat('Y-m', $value);
        $this->monthNumber= $date->format('m');
        $this->monthName = $date->translatedFormat('F');
        $this->year = $date->format('Y');
        $this->burmeseyear = $this->convertToBurmeseNumbers($date->format('Y'));

        $this->calculateBudgetYear();
    } else {
        $this->monthNumber = null;
        $this->monthName = null;
        $this->year = null;
        $this->burmeseyear=null;
        $this->budgetYear = null;
    }
}

public function convertToBurmeseNumbers($number){
    $burmeseNumerals = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];
    $arabicNumerals = range(0, 9);
    
    return str_replace($arabicNumerals, $burmeseNumerals, $number);
}
protected function calculateBudgetYear()
{
    if ($this->monthNumber > 3) {
        $nextYear = (int)$this->year + 1;
        $this->budgetYear = $this->burmeseyear . "-" . $this->convertToBurmeseNumbers($nextYear);
    } else {
        $previousYear = (int)$this->year - 1;
        $this->budgetYear = $this->convertToBurmeseNumbers($previousYear) . "-" . $this->burmeseyear;
    }
}
public function go_excel() 
{
    return Excel::download(new F10(
        $this->selectedMonth,
        $this->monthName,
        $this->burmeseyear,
        $this->budgetYear
    ), 'F10.xlsx');
}
    public function render()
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
//   dd($totalsecondStaff);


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
// dd($totalfourthStaff);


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
// dd($totalfiveStaff);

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
$totalsixStaff = $six_salaries->unique('staff_id')->count();
// dd($totalsixStaff);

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
// dd($totalsevenStaff);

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

    
        return view('livewire.investment-companies.yangon-staff-april-salary-list',[ 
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
}

