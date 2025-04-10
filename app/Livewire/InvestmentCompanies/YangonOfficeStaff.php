<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\PE01;
use App\Models\Office;
use App\Models\OfficeSalary;
use App\Models\Payscale;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
class YangonOfficeStaff extends Component
{
    public $selectedMonth;
    public $monthName, $monthNumber;
    public $year, $burmeseyear;
    public $budgetYear;

    public function updatedSelectedMonth($value)
    {
        if ($value) {
            Carbon::setLocale('my');
            $date = Carbon::createFromFormat('Y-m', $value);
            $this->monthNumber = $date->format('m');
            $this->monthName = $date->translatedFormat('F');
            $this->year = $date->format('Y');
            $this->burmeseyear = $this->convertToBurmeseNumbers($date->format('Y'));

            $this->calculateBudgetYear();
        } else {
            $this->resetFilters();
        }
    }

    protected function resetFilters()
    {
        $this->monthNumber = null;
        $this->monthName = null;
        $this->year = null;
        $this->burmeseyear = null;
        $this->budgetYear = null;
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
            $nextYear = (int) $this->year + 1;
            $this->budgetYear = $this->burmeseyear . '-' . $this->convertToBurmeseNumbers($nextYear);
        } else {
            $previousYear = (int) $this->year - 1;
            $this->budgetYear = $this->convertToBurmeseNumbers($previousYear) . '-' . $this->burmeseyear;
        }
    }
    public function go_excel() 
    {
        return Excel::download(new PE01(
            $this->selectedMonth,
            $this->monthName,
            $this->burmeseyear,
            $this->budgetYear
        ), 'PE01.xlsx');
    }

    public function render()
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
        $totalfirtStaff = $first_office_salaries->unique('staff_id')->count();
        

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
        return view('livewire.investment-companies.yangon-office-staff', [
            'first_office_salaries' => $first_office_salaries,
            'totalfirstStaff' => $totalfirtStaff,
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
           
        ]);
    }
}
