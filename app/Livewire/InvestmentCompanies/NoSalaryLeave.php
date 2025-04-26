<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\F13;
use App\Models\Leave;
use App\Models\Staff;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class NoSalaryLeave extends Component
{
    public $From, $To;
    public $salaryPerDay = [];
    public $staff_id;
    public $leaves = [];

    public function go_excel()
    {
        $leavesQuery = Leave::where('leave_type_id', 5)
        ->where('staff_id', $this->staff_id)
        ->with('staff');

        if (!empty($this->From) && !empty($this->To)) {
            $leavesQuery = $leavesQuery->where(function ($query) {
                $query->whereBetween('from_date', [$this->From, $this->To])
                    ->orWhereBetween('to_date', [$this->From, $this->To])
                    ->orWhere(function ($query) {
                        $query->where('from_date', '<=', $this->From)
                            ->where('to_date', '>=', $this->To);
                    });
            });
        }

        $this->leaves = $leavesQuery->get();
        foreach ($this->leaves as $leave) {
            $fromDate = \Carbon\Carbon::parse($leave->from_date);
            $toDate = \Carbon\Carbon::parse($leave->to_date);
            $dateDifference = $fromDate->diffInDays($toDate) + 1;
            $dayInMonth = \Carbon\Carbon::parse($leave->from_date)->daysInMonth;
            $this->salaryPerDay = $leave->staff?->current_salary / $dayInMonth * $dateDifference;
        }


        return Excel::download(new F13($this->leaves, $this->From, $this->To, $this->salaryPerDay), 'F13.xlsx');
    }

    public function mount($staff_id)
    {
        $this->staff_id = $staff_id;
        $this->leaves = Leave::where('leave_type_id', 5)
        ->where('staff_id', $staff_id)
        ->with('staff')->get();
    }
    public function render()
    {
        $leavesQuery = Leave::where('leave_type_id', 5)
        ->where('staff_id', $this->staff_id)
        ->with('staff');

        if (!empty($this->From) && !empty($this->To)) {
            $leavesQuery = $leavesQuery->where(function ($query) {
                $query->whereBetween('from_date', [
                    $this->From,
                    $this->To
                ])
                    ->orWhereBetween('to_date', [
                        $this->From,
                        $this->To
                    ])
                    ->orWhere(function ($query) {
                        $query->where('from_date', '<=', $this->From)
                            ->where('to_date', '>=', $this->To);
                    });
            });
        }

        $this->leaves = $leavesQuery->get();
        foreach ($this->leaves as $leave) {
            $fromDate = \Carbon\Carbon::parse($leave->from_date);
            $toDate = \Carbon\Carbon::parse($leave->to_date);
            $dateDifference = $fromDate->diffInDays($toDate) + 1;
            $dayInMonth = \Carbon\Carbon::parse($leave->from_date)->daysInMonth;
            $this->salaryPerDay = $leave->staff?->current_salary / $dayInMonth * $dateDifference;
        }

        
        return view('livewire.investment-companies.no-salary-leave', [
            'leaves' => $this->leaves,
            'From' => $this->From,
            'To' => $this->To,
            'salaryPerDay' => $this->salaryPerDay,
        ]);
    }

}
