<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\F07;
use App\Models\Division;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Maatwebsite\Excel\Excel as ExcelExcel;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
class YangonOfficeStaff2 extends Component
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
    return Excel::download(new F07( $this->selectedMonth,
    $this->monthName,
    $this->burmeseyear,
    $this->budgetYear,
    $this->divisionId), 'F07.xlsx');
}

   
    public function render()
{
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
    return view('livewire.investment-companies.yangon-office-staff2', [ 
        'salaries' => $salaries,
        'divisions' => Division::all(),
        'staffCount' => $staffCount,
        'selectedMonth' => $this->selectedMonth,
    ]);
}

}
