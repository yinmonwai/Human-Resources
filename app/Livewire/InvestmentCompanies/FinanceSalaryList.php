<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\F15;
use App\Models\Salary;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\PhpWord;

class FinanceSalaryList extends Component
{
    // public $startYr;
    // public $endYr;
    // public function mount()
    // {
    //     $this->startYr = 2023;
    //     $this->endYr = now()->year;
    // }

//     public function go_pdf()
//     {
//         $staffs = Staff::get();
//         $salaries = Salary::query();

//         $data = [
//             'staffs' => $staffs,
//             'salaries' => $salaries,
//             'startYr' => $this->startYr,
//             'endYr' => $this->endYr,


//         ];
//         $pdf = PDF::loadView('pdf_reports.finance_salary_list_report', $data);
//         return response()->streamDownload(function () use ($pdf) {
//             echo $pdf->output();
//         }, 'finance_salary_list_report_pdf.pdf');
//     }


// public function go_word()
// {

//     $staffs = Staff::get();
//     $phpWord = new PhpWord();
//     $section = $phpWord->addSection(['orientation' => 'landscape', 'margin' => 600]);

//     // Add Title
//     $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 14], ['alignment' => 'center']);
//     $section->addTitle('၂၀၂၄-၂၀၂၅ဘဏ္ဍာရေးနှစ်အတွက် လစာငွေထုတ်ယူမည့် စာရင်း', 1);

//     // Add table headers
//     $table = $section->addTable(['borderSize' => 6, 'cellMargin' => 80]);
//     $table->addRow();
//     $table->addCell(2000, ['vMerge' => 'restart'])->addText('စဥ်', ['bold' => true]);
//     $table->addCell(2000, ['vMerge' => 'restart'])->addText('လအမည်', ['bold' => true]);
//     $table->addCell(2000, ['vMerge' => 'restart'])->addText('လက်ရှိလစာနှုန်း', ['bold' => true]);
//     $table->addCell(2000, ['vMerge' => 'restart'])->addText('ထောက်ပံ့ကြေး', ['bold' => true]);
//     $table->addCell(2000, ['vMerge' => 'restart'])->addText('အသက်အာမခံဖြတ်တောက်ငွေ', ['bold' => true]);
//     $table->addCell(4000, ['gridSpan' => 2, 'valign' => 'center'])->addText('ခွင့်');
//     $table->addCell(2000, ['vMerge' => 'restart'])->addText('ဝင်‌ငွေခွန်ဖြတ်တောက်ငွေ', ['bold' => true]);
//     $table->addCell(2000, ['vMerge' => 'restart'])->addText('၂လစာချေးငွေ', ['bold' => true]);
//     $table->addCell(2000, ['vMerge' => 'restart'])->addText('အသားတင် လစာ', ['bold' => true]);
//     $table->addCell(2000, ['vMerge' => 'restart'])->addText('မှတ်ချက်', ['bold' => true]);
//     $count = 0;
//     foreach ([$this->startYr, $this->endYr] as $yearIndex => $year) {
//         foreach (financeYear()[$yearIndex] as $month) {
//             $table->addRow();
//             $table->addCell(2000, ['vMerge' => 'continue'])->addText(en2mm(++$count));
//             $table->addCell(2000, ['vMerge' => 'continue'])->addText(en2mm($month) . '/' . en2mm($year));
//             $table->addCell(2000, ['vMerge' => 'continue'])->addText('');
//             $table->addCell(2000, ['vMerge' => 'continue'])->addText(en2mm(getAddition($month, $year)));
//             $table->addCell(2000, ['vMerge' => 'continue'])->addText(en2mm(getDeductionInsurance($month, $year)));
//             $table->addCell(2000)->addText(en2mm(getLeveTypeone($month, $year)), ['alignment' => 'center']);
//             $table->addCell(2000)->addText(en2mm(getLeveTypeTwo($month, $year)), ['alignment' => 'center']);
//             $table->addCell(2000, ['vMerge' => 'continue'])->addText(en2mm(getDeductionTax($month, $year)));
//             $table->addCell(2000, ['vMerge' => 'continue'])->addText(en2mm(get2monthDeduction($month, $year)));
//             $table->addCell(2000, ['vMerge' => 'continue'])->addText(en2mm(getNetActualSalary($month, $year)));
//             $table->addCell(2000, ['vMerge' => 'continue']);
//         }
//     }
//     $fileName = 'finance_salary_list.docx';
//     $filePath = storage_path('app/' . $fileName);
//     $phpWord->save($filePath);
//     return response()->download($filePath)->deleteFileAfterSend(true);
// }





// public $staff_id, $staff;
//     public $selectedFinancialYear;
//     public $financialYears = [];

//     public function mount()
//     {
//         $this->generateFinancialYears();
//     }

//     private function generateFinancialYears()
//     {
//         for ($year = 2025; $year >= 2015; $year--) {
//             $this->financialYears[] = [
//                 'start' => "$year-04", // 2025-04
//                 'end'   => ($year + 1) . "-03", // 2026-03
//                 'display' => "$year - " . ($year + 1)
//             ];
//         }
//     }

//     public function render()
//     {
//         $query = Salary::with('staff', 'rank')
//             ->where('staff_id', $this->staff_id);

//         if ($this->selectedFinancialYear) {
//             $startYear = substr($this->selectedFinancialYear, 0, 4); // 2024 from "2024 - 2025"
//             $startDate = "$startYear-04-01"; // 2024-04-01
//             $endDate = ($startYear + 1) . "-03-31"; // 2025-03-31

//             $query->whereBetween('salary_month', [$startDate, $endDate]);
//         }

//         $salaries = $query->orderBy('salary_month')->get();
//         $this->staff = Staff::find($this->staff_id);

//         return view('livewire.investment-companies.finance-salary-list', [
//             'salaries' => $salaries,
//         ]);
//     }









// public $staff_id, $staff;
// public $selectedFinancialYear;
// public $financialYears = [];
// public $salariesByMonth = [];
// public function mount()
// {
//     $this->generateFinancialYears();
// }
// private function generateFinancialYears()
// {
//     for ($year = 2025; $year >= 2015; $year--) {
//         $this->financialYears[] = [
//             'start' => "$year-04", // 2025-04
//             'end'   => ($year + 1) . "-03", // 2026-03
//             'display' => "$year - " . ($year + 1)
//         ];
//     }
// }
// public function go_excel() 
// {
//     return Excel::download(new F15($this->selectedFinancialYear,$this->staff
//     ), 'F16.xlsx');
// }
// public function render()
// {
//     $query = Salary::with('staff', 'rank')
//         ->where('staff_id', $this->staff_id);

//     $salaries = [];

//     if ($this->selectedFinancialYear) {
//         $startYear = substr($this->selectedFinancialYear, 0, 4);
//         $startDate = "$startYear-04-01";
//         $endDate = ($startYear + 1) . "-03-31";

//         $query->whereBetween('salary_month', [$startDate, $endDate]);
//         $salaries = $query->orderBy('salary_month')->get();
//     }

//     $this->salariesByMonth = [];
//     foreach ($salaries as $salary) {
//         if ($salary->salary_month instanceof \Carbon\Carbon) {
//             $this->salariesByMonth[$salary->salary_month->format('Y-m')] = $salary;
//         }
//     }
//     $this->staff = Staff::find($this->staff_id);

//     return view('livewire.investment-companies.finance-salary-list',[
//         'staff' =>$this->staff,
//         'salariesByMonth' => $this->salariesByMonth,
//     ]);
// }


public $staff_id;
    public $staff;
    public $selectedFinancialYear;
    public $financialYears = [];
    public $salariesByMonth = [];

    public function mount($staff_id)
    {
        $this->staff_id = $staff_id;
        $this->staff = Staff::find($staff_id);
        $this->generateFinancialYears();
    }

    private function generateFinancialYears()
    {
        for ($year = 2025; $year >= 2015; $year--) {
            $this->financialYears[] = [
                'start' => "$year-04",
                'end' => ($year + 1) . "-03",
                'display' => "$year - " . ($year + 1),
            ];
        }
    }

    public function go_excel()
    {
        return Excel::download(new F15($this->selectedFinancialYear, $this->staff_id), 'F15.xlsx');
    }

    public function render()
    {
        $query = Salary::with('staff', 'rank')
            ->where('staff_id', $this->staff_id);

        $salaries = [];

        if ($this->selectedFinancialYear) {
            $startYear = substr($this->selectedFinancialYear, 0, 4);
            $startDate = "$startYear-04-01";
            $endDate = ($startYear + 1) . "-03-31";

            $query->whereBetween('salary_month', [$startDate, $endDate]);
            $salaries = $query->orderBy('salary_month')->get();
        }

        $this->salariesByMonth = [];
        foreach ($salaries as $salary) {
            if ($salary->salary_month instanceof \Carbon\Carbon) {
                $this->salariesByMonth[$salary->salary_month->format('Y-m')] = $salary;
            }
        }

        return view('livewire.investment-companies.finance-salary-list', [
            'staff' => $this->staff,
            'salariesByMonth' => $this->salariesByMonth,
            'selectedFinancialYear' => $this->selectedFinancialYear,
        ]);
    }
}
