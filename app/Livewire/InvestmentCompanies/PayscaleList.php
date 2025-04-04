<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\F11;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use Maatwebsite\Excel\Facades\Excel;

class PayscaleList extends Component
{

 public $staff_id,$name,$rank,$payscale;
 public $selectedMonth,$total_salary;
 public $total_addition,$tax_relief_20_percent,$tax = null;
 public $salaries = [];

public function getBudgetYearRange()
{
    $date = Carbon::createFromFormat('Y-m', $this->selectedMonth);
    $year = $date->month >= 4 ? $date->year : $date->year - 1;

    return [
        'start' => Carbon::create($year, 4, 1),
        'end' => Carbon::create($year + 1, 3, 31),
    ];
}

public function searchSalaries()
{
    if (!$this->selectedMonth) {
        session()->flash('error', 'Please select a month before exporting.');
        return;
    }
    $range = $this->getBudgetYearRange();
    

    $this->salaries = Salary::where('staff_id', $this->staff_id)
        ->whereBetween('salary_month', [$range['start'], $range['end']])
        ->orderBy('salary_month', 'asc')
        ->get();

        $this->getTotalSalaryProperty();
        $this->getTaxRelief20Percent();
}
public function getTotalSalaryProperty()
{
    $this->total_salary= $this->salaries->sum('current_salary');
    return $this->total_salary;
}
    public function getTotalAddition()
    {
        $this->total_addition = $this->salaries->sum('addition');
        return $this->total_addition;
    }

    public function getTax(){
        $this->tax = ($this->getTotalSalaryProperty() ?? 0) + ($this->getTotalAddition() ?? 0);
        return $this->tax;
    }
    

    public function getTaxRelief20Percent(){
        $tax = $this->getTax();
        $this->tax_relief_20_percent = $tax >= 480000 ? $tax * 0.2 : 0;
        return $this->tax_relief_20_percent;
    }
    
    public function mount($staff_id){
        $this->staff_id = $staff_id;
        $this->selectedMonth = null;
        $this->salaries = collect();
    }
    public function go_excel() 
{
    if (!$this->selectedMonth) {
        session()->flash('error', 'Please select a month before exporting.');
        return;
    }

    // Fetch staff details before exporting
    $staff = Staff::with('payscale')->find($this->staff_id);
    if ($staff) {
        $this->name = $staff->name;
        $this->rank = $staff->currentRank->name ?? 'N/A';
        $this->payscale = $staff->payscale->name ?? 'N/A';
    } else {
        session()->flash('error', 'Staff not found.');
        return;
    }

    $this->getTotalSalaryProperty();
    $this->getTotalAddition();
    $this->getTax();
    $this->getTaxRelief20Percent(); 
    return Excel::download(new F11(
        $this->staff_id,
        $this->name,
        $this->rank,
        $this->payscale,
        $this->salaries,
        $this->total_salary,
        $this->selectedMonth,
        $this->total_addition,
        $this->tax,
        $this->tax_relief_20_percent ?? 0 
    ), 'F11.xlsx');
}

    
public function render()
{
    $staff = Staff::with('payscale')->find($this->staff_id);
    $this->name = $staff->name ?? "";
    $this->rank = $staff->currentRank->name ?? "";
    $this->payscale = $staff->payscale->name ?? "";
    return view('livewire.investment-companies.payscale-list', [
        'staff' => $staff,
        'total_salary' => $this->total_salary,
        'total_addition' => $this->total_addition,
        // 'tax_relief_20_percent' => $this->getTaxRelief20Percent(),
        'tax_relief_20_percent' => $this->tax_relief_20_percent ?? 0,
    ]);
}
}
