<?php

namespace App\Exports;

use App\Models\OfficeSalary;
use App\Models\Payscale;
use App\Models\Staff;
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
        $first_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 1)->get();
        $second_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 2)->get();
        $third_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 3)->get();
        $fourth_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 4)->get();
        $five_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 5)->get();
        $six_payscales = Payscale::where('staff_type_id', 1)
        ->where('id', 6)->get();
        $seven_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 7)->get();
        $eight_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 8)->get();
        $nine_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 9)->get();
        $ten_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 10)->get();
        $eleven_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 11)->get();
        $twelve_payscales = Payscale::where('staff_type_id', 2)
        ->where('id', 12)->get();
        $thirteen_payscales = Payscale::where('staff_type_id', 3)
        ->where('id', 13)->get();
        $firstcount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 1)
        ->count();
        $firstcount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 1)
        ->count();
        $firstcount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 1)
        ->count();
        $firstcount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 1)
        ->count();
        $firstcount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 1)
        ->count();
        $firstcount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 1)
        ->count();
        $firstcount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 1)
        ->count();
        $firstcount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 1)
        ->count();
        $firstcount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 1)
        ->count();
        $firstcount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 1)
        ->count();
        $firstcount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 1)
        ->count();
        $firstcount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 1)
        ->count();
        $firstcount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 1)
        ->count();
        $firstcount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 1)
        ->count();
        $firstcount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 1)
        ->count();
       


        $secondcount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 2)
        ->count();
        $secondcount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 2)
        ->count();
        $secondcount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 2)
        ->count();
        $secondcount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 2)
        ->count();
        $secondcount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 2)
        ->count();
        $secondcount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 2)
        ->count();
        $secondcount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 2)
        ->count();
        $secondcount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 2)
        ->count();
        $secondcount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 2)
        ->count();
        $secondcount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 2)
        ->count();
        $secondcount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 2)
        ->count();
        $secondcount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 2)
        ->count();
        $secondcount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 2)
        ->count();
        $secondcount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 2)
        ->count();
        $secondcount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 2)
        ->count();



        $thirdcount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 3)
        ->count();
        $thirdcount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 3)
        ->count();


        $fourthcount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 4)
        ->count();
        $fourthcount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 4)
        ->count();

        $fivecount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 5)
        ->count();
        $fivecount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 5)
        ->count();
        $fivecount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 5)
        ->count();
        $fivecount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 5)
        ->count();
        $fivecount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 5)
        ->count();
        $fivecount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 5)
        ->count();
        $fivecount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 5)
        ->count();
        $fivecount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 5)
        ->count();
        $fivecount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 5)
        ->count();
        $fivecount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 5)
        ->count();
        $fivecount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 5)
        ->count();
        $fivecount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 5)
        ->count();
        $fivecount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 5)
        ->count();
        $fivecount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 5)
        ->count();
        $fivecount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 5)
        ->count();

        $sixcount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 6)
        ->count();
        $sixcount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 6)
        ->count();
        $sixcount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 6)
        ->count();
        $sixcount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 6)
        ->count();
        $sixcount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 6)
        ->count();
        $sixcount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 6)
        ->count();
        $sixcount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 6)
        ->count();
        $sixcount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 6)
        ->count();
        $sixcount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 6)
        ->count();
        $sixcount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 6)
        ->count();
        $sixcount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 6)
        ->count();
        $sixcount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 6)
        ->count();
        $sixcount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 6)
        ->count();
        $sixcount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 6)
        ->count();
        $sixcount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 6)
        ->count();

        $sevencount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 7)
        ->count();
        $sevencount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 7)
        ->count();
        $sevencount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 7)
        ->count();
        $sevencount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 7)
        ->count();
        $sevencount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 7)
        ->count();
        $sevencount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 7)
        ->count();
        $sevencount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 7)
        ->count();
        $sevencount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 7)
        ->count();
        $sevencount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 7)
        ->count();
        $sevencount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 7)
        ->count();
        $sevencount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 7)
        ->count();
        $sevencount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 7)
        ->count();
        $sevencount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 7)
        ->count();
        $sevencount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 7)
        ->count();
        $sevencount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 7)
        ->count();

        $eightcount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 8)
        ->count();
        $eightcount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 8)
        ->count();
        $eightcount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 8)
        ->count();
        $eightcount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 8)
        ->count();
        $eightcount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 8)
        ->count();
        $eightcount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 8)
        ->count();
        $eightcount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 8)
        ->count();
        $eightcount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 8)
        ->count();
        $eightcount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 8)
        ->count();
        $eightcount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 8)
        ->count();
        $eightcount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 8)
        ->count();
        $eightcount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 8)
        ->count();
        $eightcount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 8)
        ->count();
        $eightcount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 8)
        ->count();
        $eightcount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 8)
        ->count();

        $ninecount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 9)
        ->count();
        $ninecount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 9)
        ->count();
        $ninecount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 9)
        ->count();
        $ninecount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 9)
        ->count();
        $ninecount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 9)
        ->count();
        $ninecount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 9)
        ->count();
        $ninecount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 9)
        ->count();
        $ninecount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 9)
        ->count();
        $ninecount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 9)
        ->count();
        $ninecount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 9)
        ->count();
        $ninecount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 9)
        ->count();
        $ninecount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 9)
        ->count();
        $ninecount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 9)
        ->count();
        $ninecount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 9)
        ->count();
        $ninecount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 9)
        ->count();

        $tencount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 10)
        ->count();
        $tencount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 10)
        ->count();
        $tencount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 10)
        ->count();
        $tencount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 10)
        ->count();
        $tencount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 10)
        ->count();
        $tencount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 10)
        ->count();
        $tencount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 10)
        ->count();
        $tencount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 10)
        ->count();
        $tencount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 10)
        ->count();
        $tencount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 10)
        ->count();
        $tencount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 10)
        ->count();
        $tencount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 10)
        ->count();
        $tencount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 10)
        ->count();
        $tencount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 10)
        ->count();
        $tencount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 10)
        ->count();

        $elevencount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 11)
        ->count();
        $elevencount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 11)
        ->count();
        $elevencount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 11)
        ->count();
        $elevencount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 11)
        ->count();
        $elevencount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 11)
        ->count();
        $elevencount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 11)
        ->count();
        $elevencount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 11)
        ->count();
        $elevencount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 11)
        ->count();
        $elevencount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 11)
        ->count();
        $elevencount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 11)
        ->count();
        $elevencount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 11)
        ->count();
        $elevencount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 11)
        ->count();
        $elevencount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 11)
        ->count();
        $elevencount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 11)
        ->count();
        $elevencount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 11)
        ->count();


        $twelvecount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 12)
        ->count();
        $twelvecount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 12)
        ->count();

        $thirteencount1 = Staff::where('current_division_id', 12)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount2 = Staff::where('current_division_id', 13)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount3 = Staff::where('current_division_id', 14)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount4 = Staff::where('current_division_id', 15)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount5 = Staff::where('current_division_id', 16)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount6 = Staff::where('current_division_id', 17)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount7 = Staff::where('current_division_id', 18)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount8 = Staff::where('current_division_id', 19)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount9 = Staff::where('current_division_id', 20)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount10 = Staff::where('current_division_id', 21)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount11 = Staff::where('current_division_id', 22)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount12 = Staff::where('current_division_id', 23)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount13 = Staff::where('current_division_id', 24)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount14 = Staff::where('current_division_id', 25)
        ->where('payscale_id', 13)
        ->count();
        $thirteencount15 = Staff::where('current_division_id', 26)
        ->where('payscale_id', 13)
        ->count();
        return view('excel_reports.yangon_office_staff', [
           'first_office_salaries' => $first_office_salaries,
            'first_payscales' => $first_payscales,
            'firstcount1' =>$firstcount1,
            'firstcount2' => $firstcount2,
            'firstcount3' => $firstcount3,
            'firstcount4' => $firstcount4,
            'firstcount5' => $firstcount5,
            'firstcount6' => $firstcount6,
            'firstcount7' => $firstcount7,
            'firstcount8' => $firstcount8,
            'firstcount9' => $firstcount9,
            'firstcount10' => $firstcount10,
            'firstcount11' => $firstcount11,
            'firstcount12' => $firstcount12,
            'firstcount13' => $firstcount13,
            'firstcount14' => $firstcount14,
            'firstcount15' => $firstcount15,
            'second_office_salaries' => $second_office_salaries,
            'second_payscales' => $second_payscales,
            'secondcount1' =>$secondcount1,
            'secondcount2' => $secondcount2,
            'secondcount3' => $secondcount3,
            'secondcount4' => $secondcount4,
            'secondcount5' => $secondcount5,
            'secondcount6' => $secondcount6,
            'secondcount7' => $secondcount7,
            'secondcount8' => $secondcount8,
            'secondcount9' => $secondcount9,
            'secondcount10' => $secondcount10,
            'secondcount11' => $secondcount11,
            'secondcount12' => $secondcount12,
            'secondcount13' => $secondcount13,
            'secondcount14' => $secondcount14,
            'secondcount15' => $secondcount15,
            'third_office_salaries' => $third_office_salaries,
            'third_payscales' => $third_payscales,
            'thirdcount1' => $thirdcount1,
            'thirdcount2' => $thirdcount2,
            'thirdcount3' => $thirdcount3,
            'thirdcount4' => $thirdcount4,
            'thirdcount5' => $thirdcount5,
            'thirdcount6' => $thirdcount6,
            'thirdcount7' => $thirdcount7,
            'thirdcount8' => $thirdcount8,
            'thirdcount9' => $thirdcount9,
            'thirdcount10' => $thirdcount10,
            'thirdcount11' => $thirdcount11,
            'thirdcount12' => $thirdcount12,
            'thirdcount13' => $thirdcount13,
            'thirdcount14' => $thirdcount14,
            'thirdcount15' => $thirdcount15,
            'fourth_office_salaries' => $fourth_office_salaries,
            'fourth_payscales' => $fourth_payscales,
            'fourthcount1' => $fourthcount1,
            'fourthcount2' => $fourthcount2,
            'fourthcount3' => $fourthcount3,
            'fourthcount4' => $fourthcount4,
            'fourthcount5' => $fourthcount5,
            'fourthcount6' => $fourthcount6,
            'fourthcount7' => $fourthcount7,
            'fourthcount8' => $fourthcount8,
            'fourthcount9' => $fourthcount9,
            'fourthcount10' => $fourthcount10,
            'fourthcount11' => $fourthcount11,
            'fourthcount12' => $fourthcount12,
            'fourthcount13' => $fourthcount13,
            'fourthcount14' => $fourthcount14,
            'fourthcount15' => $fourthcount15,
            'fifth_office_salaries' => $fifth_office_salaries,
            'five_payscales' => $five_payscales,
            'fivecount1' => $fivecount1,
            'fivecount2' => $fivecount2,
            'fivecount3' => $fivecount3,
            'fivecount4' => $fivecount4,
            'fivecount5' => $fivecount5,
            'fivecount6' => $fivecount6,
            'fivecount7' => $fivecount7,
            'fivecount8' => $fivecount8,
            'fivecount9' => $fivecount9,
            'fivecount10' => $fivecount10,
            'fivecount11' => $fivecount11,
            'fivecount12' => $fivecount12,
            'fivecount13' => $fivecount13,
            'fivecount14' => $fivecount14,
            'fivecount15' => $fivecount15,
            'six_office_salaries' => $six_office_salaries,
            'six_payscales' => $six_payscales,
            'sixcount1' => $sixcount1,
            'sixcount2' => $sixcount2,
            'sixcount3' => $sixcount3,
            'sixcount4' => $sixcount4,
            'sixcount5' => $sixcount5,
            'sixcount6' => $sixcount6,
            'sixcount7' => $sixcount7,
            'sixcount8' => $sixcount8,
            'sixcount9' => $sixcount9,
            'sixcount10' => $sixcount10,
            'sixcount11' => $sixcount11,
            'sixcount12' => $sixcount12,
            'sixcount13' => $sixcount13,
            'sixcount14' => $sixcount14,
            'sixcount15' => $sixcount15,
            'seven_office_salaries' => $seven_office_salaries,
            'seven_payscales' => $seven_payscales,
            'sevencount1' => $sevencount1,
            'sevencount2' => $sevencount2,
            'sevencount3' => $sevencount3,
            'sevencount4' => $sevencount4,
            'sevencount5' => $sevencount5,
            'sevencount6' => $sevencount6,
            'sevencount7' => $sevencount7,
            'sevencount8' => $sevencount8,
            'sevencount9' => $sevencount9,
            'sevencount10' => $sevencount10,
            'sevencount11' => $sevencount11,
            'sevencount12' => $sevencount12,
            'sevencount13' => $sevencount13,
            'sevencount14' => $sevencount14,
            'sevencount15' => $sevencount15,
            'eight_office_salaries' => $eight_office_salaries,
            'eight_payscales' => $eight_payscales,
            'eightcount1' => $eightcount1,
            'eightcount2' => $eightcount2,
            'eightcount3' => $eightcount3,
            'eightcount4' => $eightcount4,
            'eightcount5' => $eightcount5,
            'eightcount6' => $eightcount6,
            'eightcount7' => $eightcount7,
            'eightcount8' => $eightcount8,
            'eightcount9' => $eightcount9,
            'eightcount10' => $eightcount10,
            'eightcount11' => $eightcount11,
            'eightcount12' => $eightcount12,
            'eightcount13' => $eightcount13,
            'eightcount14' => $eightcount14,
            'eightcount15' => $eightcount15,
            'nine_office_salaries' => $nine_office_salaries,
            'nine_payscales' => $nine_payscales,
            'ninecount1' => $ninecount1,
            'ninecount2' => $ninecount2,
            'ninecount3' => $ninecount3,
            'ninecount4' => $ninecount4,
            'ninecount5' => $ninecount5,
            'ninecount6' => $ninecount6,
            'ninecount7' => $ninecount7,
            'ninecount8' => $ninecount8,
            'ninecount9' => $ninecount9,
            'ninecount10' => $ninecount10,
            'ninecount11' => $ninecount11,
            'ninecount12' => $ninecount12,
            'ninecount13' => $ninecount13,
            'ninecount14' => $ninecount14,
            'ninecount15' => $ninecount15,
            'ten_office_salaries' => $ten_office_salaries,
            'ten_payscales' => $ten_payscales,
            'tencount1' => $tencount1,
            'tencount2' => $tencount2,
            'tencount3' => $tencount3,
            'tencount4' => $tencount4,
            'tencount5' => $tencount5,
            'tencount6' => $tencount6,
            'tencount7' => $tencount7,
            'tencount8' => $tencount8,
            'tencount9' => $tencount9,
            'tencount10' => $tencount10,
            'tencount11' => $tencount11,
            'tencount12' => $tencount12,
            'tencount13' => $tencount13,
            'tencount14' => $tencount14,
            'tencount15' => $tencount15,
            'eleven_office_salaries' => $eleven_office_salaries,
            'eleven_payscales' => $eleven_payscales,
            'elevencount1' => $elevencount1,
            'elevencount2' => $elevencount2,
            'elevencount3' => $elevencount3,
            'elevencount4' => $elevencount4,
            'elevencount5' => $elevencount5,
            'elevencount6' => $elevencount6,
            'elevencount7' => $elevencount7,
            'elevencount8' => $elevencount8,
            'elevencount9' => $elevencount9,
            'elevencount10' => $elevencount10,
            'elevencount11' => $elevencount11,
            'elevencount12' => $elevencount12,
            'elevencount13' => $elevencount13,
            'elevencount14' => $elevencount14,
            'elevencount15' => $elevencount15,
            'twelve_office_salaries' => $twelve_office_salaries,
            'twelve_payscales' => $twelve_payscales,
            'twelvecount1' => $twelvecount1,
            'twelvecount2' => $twelvecount2,
            'twelvecount3' => $twelvecount3,
            'twelvecount4' => $twelvecount4,
            'twelvecount5' => $twelvecount5,
            'twelvecount6' => $twelvecount6,
            'twelvecount7' => $twelvecount7,
            'twelvecount8' => $twelvecount8,
            'twelvecount9' => $twelvecount9,
            'twelvecount10' => $twelvecount10,
            'twelvecount11' => $twelvecount11,
            'twelvecount12' => $twelvecount12,
            'twelvecount13' => $twelvecount13,
            'twelvecount14' => $twelvecount14,
            'twelvecount15' => $twelvecount15,
            'thirteen_office_salaries' => $thirteen_office_salaries,
            'thirteen_payscales' => $thirteen_payscales,
            'thirteencount1' => $thirteencount1,
            'thirteencount2' => $thirteencount2,
            'thirteencount3' => $thirteencount3,
            'thirteencount4' => $thirteencount4,
            'thirteencount5' => $thirteencount5,
            'thirteencount6' => $thirteencount6,
            'thirteencount7' => $thirteencount7,
            'thirteencount8' => $thirteencount8,
            'thirteencount9' => $thirteencount9,
            'thirteencount10' => $thirteencount10,
            'thirteencount11' => $thirteencount11,
            'thirteencount12' => $thirteencount12,
            'thirteencount13' => $thirteencount13,
            'thirteencount14' => $thirteencount14,
            'thirteencount15' => $thirteencount15,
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
