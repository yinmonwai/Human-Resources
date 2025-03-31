<?php

namespace App\Livewire\InvestmentCompanies;

use App\Models\Division;
use App\Models\Rank;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\PhpWord;

class FinanceYearSalaryList extends Component
{

    public $selectedFinancialYear;
    public $financialYears = [];
    public $first_salaries;
    public $second_salaries;
    public $totalfirstStaff;
    public $totalsecondStaff;
    public $third_salaries;
    public $totalthirdStaff;

    public function mount()
    {
        $this->generateFinancialYears();
    }
    private function generateFinancialYears()
    {
        for ($year = 2025; $year >= 2015; $year--) {
            $this->financialYears[] = [
                'start' => "$year-04",
                'end'   => ($year+1) . "-03",
                'display' => "$year - " . ($year+1)
            ];
        }
    }
    public function render()
    {
             $query = Salary::with(['staff', 'rank'])
            ->whereHas('staff', function ($q) {
                $q->where('current_rank_id', 1);
            });

        if ($this->selectedFinancialYear) {
            [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
            $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
        }

        $this->first_salaries = $query->get();
        $this->totalfirstStaff = $this->first_salaries->unique('staff_id')->count();


        $query = Salary::with(['staff', 'rank'])
            ->whereHas('staff', function ($q) {
                $q->where('current_rank_id', 2);
            });

        if ($this->selectedFinancialYear) {
            [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
            $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
        }

        $this->second_salaries = $query->get();
        $this->totalsecondStaff = $this->second_salaries->unique('staff_id')->count();

        $query = Salary::with(['staff', 'rank'])
            ->whereHas('staff', function ($q) {
                $q->where('current_rank_id', 3);
            });

        if ($this->selectedFinancialYear) {
            [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
            $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
        }
        $this->third_salaries = $query->get();
        $this->totalthirdStaff = $this->third_salaries->unique('staff_id')->count();
        return view('livewire.investment-companies.finance-year-salary-list', [
            'first_salaries' => $this->first_salaries,
            'totalfirstStaff' => $this->totalfirstStaff,
            'second_salaries' => $this->second_salaries,
            'totalsecondStaff' => $this->totalsecondStaff,
            'third_salaries' => $this->third_salaries,
            'totalthirdStaff' =>$this->totalthirdStaff,
            'financialYears' => $this->financialYears,
            'selectedFinancialYear' => $this->selectedFinancialYear
        ]);
    }

}
