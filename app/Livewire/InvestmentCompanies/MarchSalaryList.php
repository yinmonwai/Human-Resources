<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\S1;
use App\Models\Leave;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Support\Facades\Date;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\PhpWord;

class MarchSalaryList extends Component
{
    public $staff_id;
    public $staff;
    public $selectedMonth;
    public $monthName, $monthNumber;
    public $year, $burmeseyear;
    public $budgetYear;
    public $selectedYear; 

    public function mount($staff_id)
    {
        $this->staff_id = $staff_id;

    }
    public function updatedSelectedMonth($value)
{
    if ($value) {
        Carbon::setLocale('my');
        $date = Carbon::createFromFormat('Y-m', $value);
        $this->monthNumber = $date->format('m');
        $this->monthName = $date->translatedFormat('F');
        $this->year = $date->format('Y');
        $this->selectedYear = $this->year; 
        $this->burmeseyear = $this->convertToBurmeseNumbers($this->year);
        $this->calculateBudgetYear();
    } else {
        $this->reset(['monthNumber', 'monthName', 'year', 'burmeseyear', 'budgetYear', 'selectedYear']);
    }
}
    public function convertToBurmeseNumbers($number)
    {
        $burmeseNumerals = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];
        $arabicNumerals = range(0, 9);
        return str_replace($arabicNumerals, $burmeseNumerals, $number);
    }

    protected function calculateBudgetYear()
    {
        if ($this->monthNumber > 3) {
            $nextYear = (int)$this->year + 1;
            $this->budgetYear = $this->burmeseyear . '-' . $this->convertToBurmeseNumbers($nextYear);
        } else {
            $previousYear = (int)$this->year - 1;
            $this->budgetYear = $this->convertToBurmeseNumbers($previousYear) . '-' . $this->burmeseyear;
        }
    }
    
    public function go_excel()
{
    $staff = Staff::where('id', $this->staff_id)
        ->with(['salaries' => function ($query) {
            if ($this->selectedMonth) {
                $query->whereYear('salary_month', Carbon::parse($this->selectedMonth)->year)
                    ->whereMonth('salary_month', Carbon::parse($this->selectedMonth)->month);
            }
        }])->first();

    return Excel::download(new S1(
        $this->selectedMonth,
        $this->monthName,
        $this->burmeseyear,
        $this->budgetYear,
        $this->selectedYear,
        $staff
    ), 'S1.xlsx');
}

    public function render()
    {
        $this->staff = Staff::where('id', $this->staff_id)
            ->with(['salaries' => function ($query) {
                if ($this->selectedMonth) {
                    $query->whereYear('salary_month', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_month', Carbon::parse($this->selectedMonth)->month);
                }
            }])->first();

        return view('livewire.investment-companies.march-salary-list', [
            'staff' => $this->staff,
            'selectedMonth' => $this->selectedMonth,
            'monthName' => $this->monthName,
            'burmeseyear' => $this->burmeseyear,
            'budgetYear' => $this->budgetYear,
            'selectedYear' => $this->selectedYear,
        ]);
    }
    


}
