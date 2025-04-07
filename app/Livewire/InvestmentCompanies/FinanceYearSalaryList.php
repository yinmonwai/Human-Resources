<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\F16;
use App\Models\Division;
use App\Models\Rank;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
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
    public $fourth_salaries;
    public $totalfourthStaff;
    public $five_salaries;
    public $totalfiveStaff;
    public $six_salaries;
    public $totalsixStaff;
    public $seven_salaries;
    public $totalsevenStaff;
    public $eight_salaries;
    public $totaleightStaff;
    public $nine_salaries;
    public $totalnineStaff;
    public $ten_salaries;
    public $totaltenStaff;
    public $eleven_salaries;
    public $totalelevenStaff;
    public $twelve_salaries;
    public $totaltwelveStaff;
    public $thirteen_salaries;
    public $totalthirteenStaff;
    public $fourthteen_salaries;
    public $totalfourthteenStaff;
    public $fifthteen_salaries;
    public $totalfifthteenStaff;
    public $sixteen_salaries;
    public $totalsixteenStaff;
    public $seventeen_salaries;
    public $totalseventeenStaff;
    public $eighteen_salaries;
    public $totaleighteenStaff;
    public $nineteen_salaries;
    public $totalnineteenStaff;
    public $twenty_salaries;
    public $totaltwentyStaff;
    public $twentyone_salaries;
    public $totaltwentyoneStaff;
    public $twentytwo_salaries;
    public $totaltwentytwoStaff;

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

    public function go_excel() 
{
    return Excel::download(new F16($this->selectedFinancialYear
    ), 'F16.xlsx');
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


        $query = Salary::with(['staff', 'rank'])
            ->whereHas('staff', function ($q) {
                $q->where('current_rank_id', 4);
            });

        if ($this->selectedFinancialYear) {
            [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
            $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
        }
        $this->fourth_salaries = $query->get();
        $this->totalfourthStaff = $this->fourth_salaries->unique('staff_id')->count();


        $query = Salary::with(['staff', 'rank'])
            ->whereHas('staff', function ($q) {
                $q->where('current_rank_id', 5);
            });

        if ($this->selectedFinancialYear) {
            [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
            $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
        }
        $this->five_salaries = $query->get();
        $this->totalfiveStaff = $this->five_salaries->unique('staff_id')->count();

        $query = Salary::with(['staff', 'rank'])
            ->whereHas('staff', function ($q) {
                $q->where('current_rank_id', 6);
            });

        if ($this->selectedFinancialYear) {
            [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
            $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
        }
        $this->six_salaries = $query->get();
        $this->totalsixStaff = $this->six_salaries->unique('staff_id')->count();


        $query = Salary::with(['staff', 'rank'])
            ->whereHas('staff', function ($q) {
                $q->where('current_rank_id', 7);
            });

        if ($this->selectedFinancialYear) {
            [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
            $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
        }
        $this->seven_salaries = $query->get();
        $this->totalsevenStaff = $this->seven_salaries->unique('staff_id')->count();

        $query = Salary::with(['staff', 'rank'])
            ->whereHas('staff', function ($q) {
                $q->where('current_rank_id', 8);
            });

        if ($this->selectedFinancialYear) {
            [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
            $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
        }
        $this->eight_salaries = $query->get();
        $this->totaleightStaff = $this->eight_salaries->unique('staff_id')->count();

        $query = Salary::with(['staff', 'rank'])
        ->whereHas('staff', function ($q) {
            $q->where('current_rank_id', 9);
        });

    if ($this->selectedFinancialYear) {
        [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
        $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
    }
    $this->nine_salaries = $query->get();
    $this->totalnineStaff = $this->nine_salaries->unique('staff_id')->count();


    $query = Salary::with(['staff', 'rank'])
        ->whereHas('staff', function ($q) {
            $q->where('current_rank_id', 10);
        });

    if ($this->selectedFinancialYear) {
        [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
        $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
    }
    $this->ten_salaries = $query->get();
    $this->totaltenStaff = $this->ten_salaries->unique('staff_id')->count();

    $query = Salary::with(['staff', 'rank'])
        ->whereHas('staff', function ($q) {
            $q->where('current_rank_id', 11);
        });

    if ($this->selectedFinancialYear) {
        [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
        $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
    }
    $this->eleven_salaries = $query->get();
    $this->totalelevenStaff = $this->eleven_salaries->unique('staff_id')->count();

    $query = Salary::with(['staff', 'rank'])
        ->whereHas('staff', function ($q) {
            $q->where('current_rank_id', 12);
        });

    if ($this->selectedFinancialYear) {
        [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
        $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
    }
    $this->twelve_salaries = $query->get();
    $this->totaltwelveStaff = $this->twelve_salaries->unique('staff_id')->count();

    $query = Salary::with(['staff', 'rank'])
    ->whereHas('staff', function ($q) {
        $q->where('current_rank_id', 13);
    });

if ($this->selectedFinancialYear) {
    [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
    $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
}
$this->thirteen_salaries = $query->get();
$this->totalthirteenStaff = $this->thirteen_salaries->unique('staff_id')->count();

$query = Salary::with(['staff', 'rank'])
    ->whereHas('staff', function ($q) {
        $q->where('current_rank_id', 14);
    });

if ($this->selectedFinancialYear) {
    [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
    $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
}
$this->fourthteen_salaries = $query->get();
$this->totalfourthteenStaff = $this->fourthteen_salaries->unique('staff_id')->count();

$query = Salary::with(['staff', 'rank'])
    ->whereHas('staff', function ($q) {
        $q->where('current_rank_id', 15);
    });

if ($this->selectedFinancialYear) {
    [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
    $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
}
$this->fifthteen_salaries = $query->get();
$this->totalfifthteenStaff = $this->fifthteen_salaries->unique('staff_id')->count();


$query = Salary::with(['staff', 'rank'])
    ->whereHas('staff', function ($q) {
        $q->where('current_rank_id', 16);
    });

if ($this->selectedFinancialYear) {
    [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
    $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
}
$this->sixteen_salaries = $query->get();
$this->totalsixteenStaff = $this->sixteen_salaries->unique('staff_id')->count();


$query = Salary::with(['staff', 'rank'])
    ->whereHas('staff', function ($q) {
        $q->where('current_rank_id', 17);
    });

if ($this->selectedFinancialYear) {
    [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
    $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
}
$this->seventeen_salaries = $query->get();
$this->totalseventeenStaff = $this->seventeen_salaries->unique('staff_id')->count();


$query = Salary::with(['staff', 'rank'])
    ->whereHas('staff', function ($q) {
        $q->where('current_rank_id', 18);
    });

if ($this->selectedFinancialYear) {
    [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
    $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
}
$this->eighteen_salaries = $query->get();
$this->totaleighteenStaff = $this->eighteen_salaries->unique('staff_id')->count();


$query = Salary::with(['staff', 'rank'])
    ->whereHas('staff', function ($q) {
        $q->where('current_rank_id', 19);
    });

if ($this->selectedFinancialYear) {
    [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
    $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
}
$this->nineteen_salaries = $query->get();
$this->totalnineteenStaff = $this->nineteen_salaries->unique('staff_id')->count();


$query = Salary::with(['staff', 'rank'])
    ->whereHas('staff', function ($q) {
        $q->where('current_rank_id', 20);
    });

if ($this->selectedFinancialYear) {
    [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
    $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
}
$this->twenty_salaries = $query->get();
$this->totaltwentyStaff = $this->twenty_salaries->unique('staff_id')->count();


$query = Salary::with(['staff', 'rank'])
    ->whereHas('staff', function ($q) {
        $q->where('current_rank_id', 21);
    });

if ($this->selectedFinancialYear) {
    [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
    $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
}
$this->twentyone_salaries = $query->get();
$this->totaltwentyoneStaff = $this->twentyone_salaries->unique('staff_id')->count();


$query = Salary::with(['staff', 'rank'])
    ->whereHas('staff', function ($q) {
        $q->where('current_rank_id', 22);
    });

if ($this->selectedFinancialYear) {
    [$startYear, $endYear] = explode(" - ", $this->selectedFinancialYear);
    $query->whereBetween('salary_month', ["$startYear-04-01", "$endYear-03-31"]);
}
$this->twentytwo_salaries = $query->get();
$this->totaltwentytwoStaff = $this->twentytwo_salaries->unique('staff_id')->count();
        return view('livewire.investment-companies.finance-year-salary-list', [
            'first_salaries' => $this->first_salaries,
            'totalfirstStaff' => $this->totalfirstStaff,
            'second_salaries' => $this->second_salaries,
            'totalsecondStaff' => $this->totalsecondStaff,
            'third_salaries' => $this->third_salaries,
            'totalthirdStaff' =>$this->totalthirdStaff,
            'fourth_salaries' => $this->fourth_salaries,
            'totalfourthStaff' => $this->totalfourthStaff,
            'five_salaries' => $this->five_salaries,
            'totalfiveStaff' => $this->totalfiveStaff,
            'six_salaries' => $this->six_salaries,
            'totalsixStaff' => $this->totalsixStaff,
            'seven_salaries' => $this->seven_salaries,
            'totalsevenStaff' => $this->totalsevenStaff,
            'eight_salaries' =>$this->eight_salaries,
            'totaleightStaff' => $this->totaleightStaff,
            'nine_salaries' => $this->nine_salaries,
            'totalnineStaff' => $this->totalnineStaff,
            'ten_salaries' => $this->ten_salaries,
            'totaltenStaff' => $this->totaltenStaff,
            'eleven_salaries' => $this->eleven_salaries,
            'totalelevenStaff' => $this->totalelevenStaff,
            'twelve_salaries' => $this->twelve_salaries,
            'totaltwelveStaff' => $this->totaltwelveStaff,
            'thirteen_salaries' => $this->thirteen_salaries,
            'totalthirteenStaff' => $this->totalthirteenStaff,
            'fourthteen_salaries' => $this->fourthteen_salaries,
            'totalfourthteenStaff' => $this->totalfourthteenStaff,
            'fifthteen_salaries' => $this->fifthteen_salaries,
            'totalfifthteenStaff' => $this->totalfifthteenStaff,
            'sixteen_salaries' => $this->sixteen_salaries,
            'totalsixteenStaff' => $this->totalsixteenStaff,
            'seventeen_salaries' =>$this->seventeen_salaries,
            'totalseventeenStaff' => $this->totalseventeenStaff,
            'eighteen_salaries' => $this->eighteen_salaries,
            'totaleighteenStaff' => $this->totaleighteenStaff,
            'nineteen_salaries' => $this->nineteen_salaries,
            'totalnineteenStaff' => $this->totalnineteenStaff,
            'twenty_salaries' => $this->twenty_salaries,
            'totaltwentyStaff' => $this->totaltwentyStaff,
            'twentyone_salaries' => $this->twentyone_salaries,
            'totaltwentyoneStaff' => $this->totaltwentyoneStaff,
            'twentytwo_salaries' => $this->twentytwo_salaries,
            'totaltwentytwoStaff' => $this->totaltwentytwoStaff,
            'financialYears' => $this->financialYears,
            'selectedFinancialYear' => $this->selectedFinancialYear
        ]);
    }

}
