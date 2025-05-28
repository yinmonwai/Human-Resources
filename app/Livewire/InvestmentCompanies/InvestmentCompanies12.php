<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\PA12;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\PhpWord;

class InvestmentCompanies12 extends Component
{

public $filterRange;
public $year;
public $month;
public $day;
public $toDay;
public $filterRangeTo;
public $Tomonth;
public $Toyear;

public function mount()
{
    $this->filterRange = Carbon::now()->subMonth()->format('Y-m-d'); 

    [$year, $month, $day] = explode('-', $this->filterRange);
    $this->year = $year;
    $this->month = $month;
    $this->day = $day;
    $this->filterRangeTo = Carbon::now()->format('Y-m-d');

    [$Toyear, $Tomonth, $day] = explode('-', $this->filterRangeTo);
    $this->Toyear = $Toyear;
    $this->Tomonth = $Tomonth;
    $this->toDay = $day;
}
    public function go_excel() 
    {
        return Excel::download(new PA12($this->filterRange ,
        $this->filterRangeTo, $this->year , $this->month , $this->day , $this->toDay , $this->Tomonth , $this->Toyear
    ), 'PA12.xlsx');
    }


public function render()
{
    [$year, $month, $day] = explode('-', $this->filterRange);
    $this->year = $year;
    $this->month = $month;
    $this->day = $day;

    [$Toyear, $Tomonth, $day] = explode('-', $this->filterRangeTo);
    $this->Toyear = $Toyear;
    $this->Tomonth = $Tomonth;
    $this->toDay = $day;

    $date_limit = $this->filterRange;
    $_date_limit = $this->filterRangeTo;

    $ten_years_ago = Carbon::now()->subYears(10)->toDateString();

    $date_limit_carbon = Carbon::parse($date_limit);
    $_date_limit_carbon = Carbon::parse($_date_limit);

    $date_limit_ten_years_ago = $date_limit_carbon->subYears(10);
    $_date_limit_ten_years_ago = $_date_limit_carbon->subYears(10);

    //over 10 years
    $date_limit_query = Staff::where('join_date', '<=', $date_limit)->where('join_date', '<', $ten_years_ago);
    $high_q = Staff::where('join_date', '<', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->get();
    // $low_q = Staff::where('join_date', '<', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]));
     $low_q = Staff::where('join_date', '<', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->get();
    $high_dlimit_staffs = $date_limit_query->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    // $low_dlimit_staffs = $date_limit_query->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();
    $low_dlimit_staffs = $date_limit_query->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->count();

    $new_query = Staff::where('join_date', '>', $date_limit)->where('join_date', '<=', $ten_years_ago);
    $high_new_staffs = $new_query->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    // $low_new_staffs = $new_query->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();
     $low_new_staffs = $new_query->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->count();

    // $high_transfer_new_staffs = $high_q->where('is_newly_appointed', false)->whereDate('join_date', '<=', $ten_years_ago)->whereYear('join_date', $year)->whereMonth('join_date', $month)->count();
    
    $high_transfer_new_staffs = Staff::where('is_newly_appointed', false)
    ->whereDate('join_date', '<=', $ten_years_ago)
    ->whereYear('join_date', $year)
    ->whereMonth('join_date', $month)
    ->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))
    ->count();

    $low_transfer_new_staffs = Staff::where('is_newly_appointed', false)
    ->whereDate('join_date', '<=', $ten_years_ago)
    ->whereYear('join_date', $year)
    ->whereMonth('join_date', $month)
    ->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))
    ->count();

    // $low_transfer_new_staffs = $low_q->where('is_newly_appointed', false)->whereDate('join_date', '<=', $ten_years_ago)->whereYear('join_date', $year)->whereMonth('join_date', $month)->count();

    $high_leave_staffs = $high_q
        ->where('retire_type_id', 6)
        ->where('join_date', '<=', $ten_years_ago)->count();
    $low_leave_staffs = $low_q
        ->where('retire_type_id', 6)
        ->where('join_date', '<=', $ten_years_ago)->count();

    $_date_limit_query = Staff::where('join_date', '<=', $_date_limit);
    $high_dlimit2_staffs = $_date_limit_query->where('join_date', '<=', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    $low_dlimit2_staffs = $_date_limit_query->where('join_date', '<=', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();

    //below 10 years 
    $date_limit_query2 = Staff::where('join_date', '<=', $date_limit)->where('join_date', '>', $ten_years_ago);
    $high_q2 =  Staff::where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->get();
    // $low_q2 =  Staff::where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]));
    $low_q2 =  Staff::where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->get();
    $high_dlimit_staffs2 = $date_limit_query2->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    // $low_dlimit_staffs2 = $date_limit_query2->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();
     $low_dlimit_staffs2 = $date_limit_query2->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->count();

    $new_query2 = Staff::where('join_date', '>=', $date_limit)->where('join_date', '>', $ten_years_ago);
    $high_new_staffs2 = $new_query2->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    // $low_new_staffs2 = $new_query2->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();
    $low_new_staffs2 = $new_query2->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->count();

    // $high_transfer_new_staffs2 = $high_q2
    //     ->where('is_newly_appointed', false)
    //     ->where('join_date', '>', $ten_years_ago)->count();
    //  $high_transfer_new_staffs2 = $high_q2->where('is_newly_appointed', false)->whereDate('join_date', '<=', $ten_years_ago)->whereYear('join_date', $year)->whereMonth('join_date', $month)->count();

     $high_transfer_new_staffs2 = Staff::where('is_newly_appointed', false)
    ->whereDate('join_date', '<=', $ten_years_ago)
    ->whereYear('join_date', $year)
    ->whereMonth('join_date', $month)
    ->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))
    ->count();


    $low_transfer_new_staffs2 = Staff::where('is_newly_appointed', false)
    ->whereDate('join_date', '<=', $ten_years_ago)
    ->whereYear('join_date', $year)
    ->whereMonth('join_date', $month)
    ->whereHas('currentRank', fn($q) => $q->where('staff_type_id', [2, 3]))
    ->count();

    //  $low_transfer_new_staffs2 = $low_q2->where('is_newly_appointed', false)->whereDate('join_date', '<=', $ten_years_ago)->whereYear('join_date', $year)->whereMonth('join_date', $month)->count();

    // $low_transfer_new_staffs2 = $low_q2
    //     ->where('is_newly_appointed', false)
    //     ->where('join_date', '>', $ten_years_ago)->count();

    $high_leave_staffs2 = $high_q2
        ->where('retire_type_id', 6)
        ->where('join_date', '>', $ten_years_ago)->count();
    $low_leave_staffs2 = $low_q2
        ->where('retire_type_id', 6)
        ->where('join_date', '>', $ten_years_ago)->count();

    $high_dlimit2_staffs2 = $_date_limit_query->where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    // $low_dlimit2_staffs2 = $_date_limit_query->where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();
     $low_dlimit2_staffs2 = $_date_limit_query->where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->count();

    return view('livewire.investment-companies.investment-companies12', [
        'high_dlimit_staffs' => $high_dlimit_staffs,
        'low_dlimit_staffs' => $low_dlimit_staffs,
        'high_new_staffs' => $high_new_staffs,
        'low_new_staffs' => $low_new_staffs,
        'high_transfer_new_staffs' => $high_transfer_new_staffs,
        'low_transfer_new_staffs' => $low_transfer_new_staffs,
        'high_leave_staffs' => $high_leave_staffs,
        'low_leave_staffs' => $low_leave_staffs,
        'high_q' => $high_q,
        'low_q' => $low_q,
        'high_dlimit_staffs2' => $high_dlimit_staffs2,
        'low_dlimit_staffs2' => $low_dlimit_staffs2,
        'high_dlimit2_staffs' => $high_dlimit2_staffs,
        'low_dlimit2_staffs' => $low_dlimit2_staffs,
        'high_new_staffs2' => $high_new_staffs2,
        'low_new_staffs2' => $low_new_staffs2,
        'high_transfer_new_staffs2' => $high_transfer_new_staffs2,
        'low_transfer_new_staffs2' => $low_transfer_new_staffs2,
        'high_leave_staffs2' => $high_leave_staffs2,
        'low_leave_staffs2' => $low_leave_staffs2,
        'high_q2' => $high_q2,
        'low_q2' => $low_q2,
        'high_dlimit2_staffs2' => $high_dlimit2_staffs2,
        'low_dlimit2_staffs2' => $low_dlimit2_staffs2,

    ]);
}
}
