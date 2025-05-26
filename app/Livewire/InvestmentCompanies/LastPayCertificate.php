<?php

namespace App\Livewire\InvestmentCompanies;

use App\Livewire\Division;
use App\Models\Division as ModelsDivision;
use App\Models\LastPayCertificate as ModelsLastPayCertificate;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class LastPayCertificate extends Component
{

    public $currentPage  =2 ; 
    public $staff ;
    public $divisions ;
    public $toDivisionName;
    public $certificate ;
    public $salaries ;

    public $actualAmount,$actualaddition,$actualTax, $actualgratuity;
    
    // form 

    public $ordered_date , $order_no , $paid_up_to_date ,$amount;
    public $to_division_id  ,$transfer_date 

    ;
    //form 
    // public function go_pdf($id){
    //     $staffs = Staff::get();
    //     dd($staffs->gender_id);
    //     $data = [
    //         'staffs' => $staffs,
    //     ];


    //     $pdf = PDF::loadView('pdf_reports.last_pay_certificate_report', $data);
    //     return response()->streamDownload(function() use ($pdf) {
    //         echo $pdf->output();
    //     }, 'last_pay_certificate_report_pdf.pdf');
    // }
public function go_pdf($id)
{
    $staff = Staff::with(['gender', 'currentRank'])->findOrFail($id); 

    $toDivisionName = null;
    if ($this->to_division_id) {
        $toDivisionName = ModelsDivision::findOrFail($this->to_division_id)->name;
    }

    $data = [
        'staff' => $staff,
        'toDivisionName' => $toDivisionName,
        'year' => $this->year(),
        'ordered_date' => $this->ordered_date,
        'order_no' => $this->order_no,
        'paid_up_to_date' => $this->paid_up_to_date,
        'amount' => $this->amount,
        'actualAmount' => $this->actualAmount,
        'actualaddition'=> $this->actualaddition,
        'actual_current_salary' => $this->actual_current_salary,
        'actualTax' => $this->actualTax,
        'actualgratuity' => $this->actualgratuity,
        'addition' => $this->addition,
        'tax' => $this->tax,
        'gratuity' => $this->gratuity,
        
    ];

    $pdf = PDF::loadView('pdf_reports.last_pay_certificate_report', $data);

    return response()->streamDownload(function () use ($pdf) {
        echo $pdf->output();
    }, 'last_pay_certificate_report_pdf.pdf');
}


    
    
    public function render()
     {
        
        $staffs = Staff::get();
        $actual = $this->acturalGetSalary(); 
        $addition = $this->addition();
        $tax = $this->deduction_tax();
        $gratuity = $this->gratuity();
        $year = $this->year();
        if($this->to_division_id){
            $this->toDivisionName = ModelsDivision::findOrFail($this->to_division_id)->name;
        }
        
       return view('livewire.investment-companies.last-pay-certificate',[ 
        'staffs' => $staffs,
        'year' => $year
    ]);
     }

    public function year(){
       if ($this->paid_up_to_date) {
          $date = Carbon::parse($this->paid_up_to_date);
          $dates = [];
          for ($i=0; $i < 11; $i++) { 
              $dates[] = $date->subMonthsNoOverflow(1)->format('Y-m');
          }
          return array_reverse($dates);
       }
       return null;
    }

    public $actual_current_salary = []; 
    public $addition = []; 
    public $tax = [];
    public $gratuity = [];
    public function acturalGetSalary()
    {
        if (!$this->staff || !$this->paid_up_to_date) {
            $this->actual_current_salary = [];
            return;
        }
    
        $months = $this->year(); 
        $currentSalaries = Salary::where('staff_id', $this->staff->id)->get();
    
        $salaryMap = [];
        foreach ($currentSalaries as $salary) {
            $salaryMonth = Carbon::parse($salary->salary_month)->format('Y-m');
            $salaryMonthDays = Carbon::parse($salary->salary_month)->daysInMonth;
            $calculatedSalary = ($salary->current_salary_day * $salary->current_salary) / $salaryMonthDays;
            $salaryMap[$salaryMonth] = number_format(floatval($calculatedSalary), 2, '.', '');
        }
    
        $salaries = [];
        foreach ($months as $month) {
            if (isset($salaryMap[$month])) {
                $salaries[$month] = $salaryMap[$month];
            } else {
                $salaries[$month] = null; 
            }
        }
    
        $this->actual_current_salary = $salaries;
    }

    public function gratuity(){
        if (!$this->staff || !$this->paid_up_to_date) {
            $this->gratuity = [];
            return;
        }
    
        $months = $this->year(); 
        $currentSalaries = Salary::where('staff_id', $this->staff->id)->get();
        $salaryMap = [];
        foreach ($currentSalaries as $salary) {
            $salaryMonth = Carbon::parse($salary->salary_month)->format('Y-m');
            $salaryMap[$salaryMonth] = $salary->deduction_insurance;
        }

        $gratuities = [];
        foreach ($months as $month) {
            if (isset($salaryMap[$month])) {
                $gratuities[$month] = $salaryMap[$month];
            } else {
                $gratuities[$month] = null; 
            }
        }
        $this->gratuity = $gratuities;
    }
    public function deduction_tax(){
        if (!$this->staff || !$this->paid_up_to_date) {
            $this->tax = [];
            return;
        }
    
        $months = $this->year(); 
        $currentSalaries = Salary::where('staff_id', $this->staff->id)->get();
        $salaryMap = [];
        foreach ($currentSalaries as $salary) {
            $salaryMonth = Carbon::parse($salary->salary_month)->format('Y-m');
            $salaryMap[$salaryMonth] = $salary->deduction_tax;
        }

        $taxs = [];
        foreach ($months as $month) {
            if (isset($salaryMap[$month])) {
                $taxs[$month] = $salaryMap[$month];
            } else {
                $taxs[$month] = null; 
            }
        }
        $this->tax = $taxs;
    }
    public function addition()
    {
        if (!$this->staff || !$this->paid_up_to_date) {
            $this->addition = [];
            return;
        }
    
        $months = $this->year(); 
        $currentSalaries = Salary::where('staff_id', $this->staff->id)->get();
        $salaryMap = [];
        foreach ($currentSalaries as $salary) {
            $salaryMonth = Carbon::parse($salary->salary_month)->format('Y-m');
            $salaryMap[$salaryMonth] = $salary->addition;
        }

        $additons = [];
        foreach ($months as $month) {
            if (isset($salaryMap[$month])) {
                $additons[$month] = $salaryMap[$month];
            } else {
                $additons[$month] = null; 
            }
        }
    
        $this->addition = $additons;
    }
     public function changeCurrentPage($val){
        $this->currentPage = $val;
     }
     public function mount($staff_id , $cert_id = null ){
        $this->divisions = ModelsDivision::all();
        // $this->staff = Staff::findOrFail($staff_id);
        $this->staff = Staff::with('payUpToDate')->find($staff_id);
        if($cert_id){
            $this->certificate = ModelsLastPayCertificate::findOrFail($cert_id);
        }else{
            $this->to_division_id = ModelsDivision::first()->id;

        }
        if($this->certificate){
            $this->ordered_date = Carbon::parse($this->certificate->ordered_date)->format('Y-m-d');
            $this->order_no = $this->certificate->order_no;
            $this->paid_up_to_date = Carbon::parse($this->certificate->paid_up_to_date)->format('Y-m-d');
            $this->amount = $this->certificate->amount;
            $this->to_division_id = $this->certificate->to_division_id;
            $this->transfer_date = Carbon::parse($this->certificate->transfer_date)->format('Y-m-d');
            
            $daysofMonth = Carbon::parse($this->paid_up_to_date)->daysInMonth;
            $day = (int) date('d', strtotime($this->paid_up_to_date));
            $this->actualAmount = number_format(($this->certificate->amount / $daysofMonth) * $day, 2, '.', '');
            
            $this->actualaddition = number_format(Salary::where('staff_id', $staff_id)
            ->whereYear('salary_month', '=', Carbon::parse($this->paid_up_to_date)->year)
            ->whereMonth('salary_month', '=', Carbon::parse($this->paid_up_to_date)->month)
            ->sum('addition'), 2, '.', ',');

            
            $this->actualTax = number_format(Salary::where('staff_id', $staff_id)
            ->whereYear('salary_month', '=', Carbon::parse($this->paid_up_to_date)->year)
            ->whereMonth('salary_month', '=', Carbon::parse($this->paid_up_to_date)->month)
            ->sum('deduction_tax'), 2, '.', ',');

            $this->actualgratuity = number_format(Salary::where('staff_id', $staff_id)
            ->whereYear('salary_month', '=', Carbon::parse($this->paid_up_to_date)->year)
            ->whereMonth('salary_month', '=', Carbon::parse($this->paid_up_to_date)->month)
            ->sum('deduction_insurance'), 2, '.', ',');
            
        }

        

        $lastPosting  =  $this->staff->postings->last();
        $this->salaries =  $this->staff->salaries()
    ->whereBetween('salary_month', [$lastPosting?->from_date, $lastPosting?->to_date])
    ->get();
     }

     public function submitForm(){        
        ModelsLastPayCertificate::updateOrCreate(
            
            [
                'id' => $this->certificate?->id
            ] ,
            [
            'staff_id' => $this->staff->id,
            'from_division_id' => $this->staff->current_division->id,
            'to_division_id' => $this->to_division_id ,

            'transfer_date' => Carbon::parse( $this->transfer_date )->format('d-m-Y'),
            'ordered_date' => Carbon::parse( $this->ordered_date )->format('d-m-Y'),
            'paid_up_to_date' => Carbon::parse( $this->paid_up_to_date )->format('d-m-Y'),
            'amount' => $this->amount,

            
            'order_no' => $this->order_no 
            
        ]);

        if ($this->certificate) {
            $this->dispatch('alert', ['message' => 'Certificate updated successfully!']);
        } else {
            $this->dispatch('alert', ['message' => 'Certificate created successfully!']);
        }
     }
}
