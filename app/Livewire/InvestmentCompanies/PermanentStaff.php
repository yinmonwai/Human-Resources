<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\PE04;
use App\Models\OfficeSalary;
use App\Models\Payscale;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class PermanentStaff extends Component
{
    public $selectedMonth;
    public $monthName, $monthNumber;
    public $year, $burmeseyear;
    public $budgetYear;
    public $formattedDate;
    public $selectedMenPower = null;
    public $menPowers = [];

    public function updatedSelectedMonth($value)
    {
        if ($value) {
            Carbon::setLocale('my');
            $date = Carbon::createFromFormat('Y-m', $value);
            $this->monthNumber = $date->format('y-m-d');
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
        return Excel::download(new PE04(
            $this->selectedMonth,
            $this->monthName,
            $this->burmeseyear,
            $this->budgetYear,
            $this->monthNumber,
            $this->selectedMenPower,
            $this->menPowers,
        ), 'PE04.xlsx');
    }
    public function render()
    {

     $this->menPowers = \App\Models\MenPower::all(); 

    $query = OfficeSalary::query();

    if ($this->selectedMonth) {
        $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)
              ->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
    }

    if ($this->selectedMenPower) {
        $query->where('men_power_id', $this->selectedMenPower);
    }

      
        $first_payscales = Payscale::where('staff_type_id', 1)->where('id', 1)->get();

        $second_payscales = Payscale::where('staff_type_id', 1)->where('id', 2)->get();
        $third_payscales = Payscale::where('staff_type_id', 1)->where('id', 3)->get();
        $fourth_payscales = Payscale::where('staff_type_id', 1)->where('id', 4)->get();
        $fifth_payscales = Payscale::where('staff_type_id', 1)->where('id', 5)->get();
        $six_payscales = Payscale::where('staff_type_id', 1)->where('id', 6)->get();
        $seven_payscales = Payscale::where('staff_type_id', 2)->where('id', 7)->get();
        $eight_payscales = Payscale::where('staff_type_id', 2)->where('id', 8)->get();
        $nine_payscales = Payscale::where('staff_type_id', 2)->where('id', 9)->get();
        $ten_payscales = Payscale::where('staff_type_id', 2)->where('id', 10)->get();
        $eleven_payscales = Payscale::where('staff_type_id', 2)->where('id', 11)->get();
        $twelve_payscales = Payscale::where('staff_type_id', 2)->where('id', 12)->get();

        $thirteen_payscales = Payscale::where('staff_type_id', 3)->where('id', 13)->where('men_power_id',2)->get();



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

        $thirteen_office_salaries = $query
            ->where('payscale_id', 13)
            ->whereHas('payscale', function ($q) {
                $q->where('staff_type_id', 3);
            })
            ->get();
        $query = OfficeSalary::query();

        if ($this->selectedMonth) {
            $query->whereYear('salary_date', Carbon::parse($this->selectedMonth)->year)->whereMonth('salary_date', Carbon::parse($this->selectedMonth)->month);
        }
        return view('livewire.investment-companies.permanent-staff', [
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
            'thirteen_payscales' => $thirteen_payscales,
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
            'thirteen_office_salaries' => $thirteen_office_salaries,
            'menPowers' => $this->menPowers,
        ]);
    }
}
