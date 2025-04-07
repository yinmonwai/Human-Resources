<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\DSS;
use App\Models\Staff;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\Component;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class DetailStaffSalary extends Component
{
    public $date,$salary, $year, $month,$actualSalary,$monthName,$pyar;
    public $staffs, $staff, $staff_id,$name,$department,$rank;
    public function go_pdf()
    {

        $staffs = Staff::get();
        $data = [
            'staffs' => $staffs,
        ];
        $pdf = PDF::loadView('pdf_reports.detail_staff_salary_report', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'detail_staff_salary_report_pdf.pdf');
    }

    
    public function go_excel()
    {
        $staff = Staff::with('payscale')->find($this->staff_id);
    
        $this->name = $staff->name ?? "";
        $this->rank = $staff->currentRank->name ?? "";
        $deduction = get2monthDeduction($this->month, $this->year);
        $currentsalary = $staff->current_salary ?? "";
        
        $this->salary = en2mm($currentsalary); 
        $this->actualSalary= $currentsalary - $deduction;
        // $this->actualSalary = $this->en2mmKyat($currentsalary - $deduction);
        $this->department = $staff->current_department->name ?? "";
        return Excel::download(new DSS($this->staff_id, $this->name, $this->salary, $this->actualSalary, $this->month, $this->year, $this->date, $this->department, $this->pyar, $this->monthName,$this->rank), 'TF17.xlsx');
    }
    
    public function mount($staff_id)
    {
        Carbon::setLocale('my');
        
        $this->staff_id = $staff_id;
        $today = Carbon::now();

        $this->year = $today->year;
        $this->month = $today->month;
        $this->date = en2mm($today->day.'-'.$today->month.'-'.$today->year);
        $this->monthName = $today->translatedFormat('F');
        // $this->staffs = Staff::all();
        // $this->staff_id = Staff::all()->first()->id;
    }
    public function render()
    {

        // $this->staff = Staff::find($this->staff_id);
        $staff = Staff::with('payscale')->find($this->staff_id);
        $this->name = $staff->name ?? "";
        $deduction = get2monthDeduction($this->month, $this->year);
        $currentsalary = $staff->current_salary ?? "";
        $this->salary = en2mm($currentsalary);
        $this->actualSalary= $currentsalary - $deduction;
        $this->department = $staff->current_department->name ?? "";
        return view('livewire.investment-companies.detail-staff-salary', [
            'staffs' => $staff,
        ]);
    }
}
