<?php

namespace App\Exports;

use App\Models\Staff;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use App\Models\Leave as ModelsLeave;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
class S2 implements FromView ,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     return S2::all();
    // }

    public $staffs, $staff, $staff_id;
    public $monthSelect;
    public $year, $month;
    public function view(): View
    {
        
        $this->staffs = Staff::all()->filter(fn($staff) => $staff->isPromotionThisMonth($this->monthSelect));

        [$this->year, $this->month]  =  explode('-', $this->monthSelect);
        $this->staffs = Staff::whereHas('increments', function ($q) {
            $q->whereMonth('increment_date', $this->month)
                ->whereYear('increment_date', $this->year);
        })
            ->with(['increments' => function ($q) {
                $q->whereMonth('increment_date', $this->month)
                    ->whereYear('increment_date', $this->year);
            }])
            ->get();

        if ($this->staff_id) {
            $this->staff = Staff::find($this->staff_id);
        } else {
            $this->staff = $this->staffs->first();
        }

        $daysCountBeforeIncrement = 0;
        $daysCountAfterIncrement = 0;
        $startDateOfMonth = Carbon::parse($this->monthSelect)->startOfMonth()->toDateString();
        $endtDateOfMonth = Carbon::parse($this->monthSelect)->endOfMonth()->toDateString();
        $incrementedDate = $this->staff->increments->first()?->increment_date;
        $diffDaysFromStart = Carbon::parse($startDateOfMonth)->diffInDays(Carbon::parse($incrementedDate));
        $lastMonthDate = Carbon::create($this->year, $this->month, 1)->subMonth();

        $lastActualSalary = $this->staff?->salaries()
            ->whereMonth('created_at', $lastMonthDate->month)
            ->whereYear('created_at', $lastMonthDate->year)
            ->orderBy('created_at', 'desc')
            ->first()?->current_salary;
        $specificDate = Carbon::parse($incrementedDate); 
        $monthStart = $specificDate->copy()->startOfMonth(); 
        $leaves = ModelsLeave::where('staff_id', $this->staff?->id)
            ->where(function ($query) use ($monthStart, $specificDate) {
                
                $query->where(function ($q) use ($monthStart) {
                    $q->where('from_date', '<=', $monthStart)
                        ->where('to_date', '>=', $monthStart);
                })
                    
                    ->orWhere(function ($q) use ($specificDate) {
                        $q->where('from_date', '<=', $specificDate)
                            ->where('to_date', '>=', $specificDate);
                    });
            })
            ->get();
        $totalLeaveDaysBeforeSpecificDate = 0;

        foreach ($leaves as $leave) {
            $fromDate = Carbon::parse($leave->from_date);
            $toDate = Carbon::parse($leave->to_date);
            $leaveEndDateForCalc = $toDate->greaterThan($specificDate) ? $specificDate->copy()->subDay() : $toDate;
            $leaveStartDateForCalc = $fromDate->lessThan($monthStart) ? $monthStart : $fromDate;
            if ($leaveStartDateForCalc->lessThan($specificDate)) {
                $daysOfLeaveBeforeSpecificDate = $leaveStartDateForCalc->diffInDays($leaveEndDateForCalc) + 1; // 
                $totalLeaveDaysBeforeSpecificDate += $daysOfLeaveBeforeSpecificDate + 1;
            }
        }
        $monthEnd = $specificDate->copy()->endOfMonth();  

        $leaves = ModelsLeave::where('staff_id', $this->staff?->id)
            ->where(function ($query) use ($specificDate) {
                $query->where(function ($q) use ($specificDate) {
                    $q->where('from_date', '>=', $specificDate)
                        ->where('to_date', '>=', $specificDate);
                })
                    ->orWhere(function ($q) use ($specificDate) {
                        $q->where('from_date', '<=', $specificDate)
                            ->where('to_date', '>=', $specificDate);
                    });
            })
            ->get();

        $totalLeaveDaysAfterSpecificDate = 0;

        foreach ($leaves as $leave) {
            $fromDate = Carbon::parse($leave->from_date);
            $toDate = Carbon::parse($leave->to_date);
            $leaveStartDateForCalc = $fromDate->greaterThan($specificDate) ? $fromDate : $specificDate->copy()->addDay();
            $leaveEndDateForCalc = $toDate->lessThan($monthEnd) ? $toDate : $monthEnd;
            if ($leaveStartDateForCalc->lessThanOrEqualTo($leaveEndDateForCalc)) {
                $daysOfLeaveAfterSpecificDate = $leaveStartDateForCalc->diffInDays($leaveEndDateForCalc) + 1; 
                $totalLeaveDaysAfterSpecificDate += $daysOfLeaveAfterSpecificDate;
            }
        }
        $salaryRatePerDayBeforeIncrement = ($lastActualSalary / Carbon::parse($this->monthSelect)->daysInMonth())  * ($diffDaysFromStart - $totalLeaveDaysBeforeSpecificDate);
       
        $dayPaidSalaryAfterIncrement = Carbon::parse($incrementedDate)
            ->diffInDays(Carbon::parse($this->monthSelect)->endOfMonth(), false);
        $newSalaryAfterIncrement = $this->staff?->currentRank?->payscale->min_salary;
        $totalPaidAfterIncrement = ($newSalaryAfterIncrement /  Carbon::now()->daysInMonth())  * ($dayPaidSalaryAfterIncrement - $totalLeaveDaysAfterSpecificDate);
        $staffs = Staff::get();
        $data = [
            'staffs' => $staffs,
            'staff' => $this->staff,
            'daysCountBeforeIncrement' => $daysCountBeforeIncrement,
            'daysCountAfterIncrement' => $daysCountAfterIncrement,
            'startDateOfMonth' => $startDateOfMonth,
            'endtDateOfMonth' => $endtDateOfMonth,
            'diffDaysFromStart' => $diffDaysFromStart,
            'salaryRatePerDayBeforeIncrement' => $salaryRatePerDayBeforeIncrement,
            'lastActualSalary' => $lastActualSalary,
            'incrementedDate' => Carbon::parse($incrementedDate),
            'monthEnd' => $monthEnd,
            'totalPaidAfterIncrement' => $totalPaidAfterIncrement
        ];
        return view('excel_reports.october_salary_list',$data);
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

    $sheet->getColumnDimension('A')->setWidth(40);
    $sheet->getColumnDimension('B')->setWidth(20);
    $sheet->getColumnDimension('C')->setWidth(15);
    $sheet->getColumnDimension('D')->setWidth(15);
    $sheet->getColumnDimension('E')->setWidth(15);
    $sheet->getColumnDimension('F')->setWidth(15);
    $sheet->getColumnDimension('G')->setWidth(15);
    $sheet->getColumnDimension('H')->setWidth(15);
    $sheet->getColumnDimension('I')->setWidth(15);
    $sheet->getColumnDimension('J')->setWidth(15);
   
   
   
    

    $sheet->getRowDimension(1)->setRowHeight(40);
    // $sheet->getRowDimension(2)->setRowHeight(20);
    $sheet->getRowDimension(3)->setRowHeight(40);
    $sheet->getRowDimension(4)->setRowHeight(30);
    $sheet->getRowDimension(5)->setRowHeight(30);
    $sheet->getRowDimension(6)->setRowHeight(30);
    $sheet->getRowDimension(7)->setRowHeight(30);
    $sheet->getRowDimension(8)->setRowHeight(30);
   


    $sheet->removeRow(2);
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
    $sheet->getStyle('A2')->applyFromArray([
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
    $sheet->getStyle("A2:$highestColumn$highestRow")->applyFromArray([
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
