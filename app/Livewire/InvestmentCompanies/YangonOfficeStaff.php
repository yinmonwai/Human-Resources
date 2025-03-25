<?php

namespace App\Livewire\InvestmentCompanies;

use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
class YangonOfficeStaff extends Component
{

    public $selectedMonth;
    public $monthName, $monthNumber;
    public $year,$burmese;
    public $budgetYear;
    public $burmeseyear;

    public function updatedSelectedMonth($value)
{
    if ($value) {
        Carbon::setLocale('my');
        $date = Carbon::createFromFormat('Y-m', $value);
        $this->monthNumber= $date->format('m');
        $this->monthName = $date->translatedFormat('F');
        $this->year = $date->format('Y');
        $this->burmeseyear = $this->convertToBurmeseNumbers($date->format('Y'));

        $this->calculateBudgetYear();
    } else {
        $this->monthNumber = null;
        $this->monthName = null;
        $this->year = null;
        $this->burmeseyear=null;
        $this->budgetYear = null;
    }
}

public function convertToBurmeseNumbers($number){
    $burmeseNumerals = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];
    $arabicNumerals = range(0, 9);
    
    return str_replace($arabicNumerals, $burmeseNumerals, $number);
}
protected function calculateBudgetYear()
{
    if ($this->monthNumber > 3) {
        $nextYear = (int)$this->year + 1;
        $this->budgetYear = $this->burmeseyear . "-" . $this->convertToBurmeseNumbers($nextYear);
    } else {
        $previousYear = (int)$this->year - 1;
        $this->budgetYear = $this->convertToBurmeseNumbers($previousYear) . "-" . $this->burmeseyear;
    }
}
    public function go_pdf(){
        $staffs = Staff::get();
        $data = [
            'staffs' => $staffs,
        ];
        $pdf = PDF::loadView('pdf_reports.yangon_office_staff_report', $data);
        return response()->streamDownload(function() use ($pdf) {
            echo $pdf->output();
        }, 'yangon_office_staff_report_pdf.pdf');
    }

 
     public function render()
     {
        $staffs = Staff::get();
      return view('livewire.investment-companies.yangon-office-staff',[ 
        'staffs' => $staffs,
    ]);
    }
}
