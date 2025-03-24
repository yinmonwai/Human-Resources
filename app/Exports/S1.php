<?php

namespace App\Exports;

// use App\Models\S1;

use App\Models\Leave;
use App\Models\Staff;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
class S1 implements FromView ,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     return S1::all();
    // }
    public $staff_id, $monthsSelect;
    public $staffs, $staff;
    public $year, $month;
    public $totalPaidBeforePromotons;
    public function view(): View
    {
        $staffs = Staff::get();
        $promotionDate = Carbon::parse(
            $this->staff
                ?->promotion()
                ->whereMonth('created_at', $this->month)
                ->whereYear('created_at', $this->year)
                ->first()?->promotion_date
        );


        $dayPaidSalaryBeforePromotions = Carbon::parse($this->monthsSelect)
            ->startOfMonth()
            ->diffInDays($promotionDate, false) + 1;

        // leaves

        $specificDate = Carbon::parse($promotionDate); // Example specific date to check leaves before
        $monthStart = $specificDate->copy()->startOfMonth(); // Start of the month (e.g., 2024-10-01)

        // Query leaves that overlap with the month of the specific date
        $leaves = Leave::where('staff_id', $this->staff?->id)
            ->where(function ($query) use ($monthStart, $specificDate) {
                // Leave started before the specific date's month and ends after the month's start
                $query->where(function ($q) use ($monthStart) {
                    $q->where('from_date', '<=', $monthStart)
                        ->where('to_date', '>=', $monthStart);
                })
                    // Leave started within the same month and ends after a specific date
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

            // Calculate the actual end date for the leave period before the specific date
            $leaveEndDateForCalc = $toDate->greaterThan($specificDate) ? $specificDate->copy()->subDay() : $toDate;

            // Calculate the actual start date for the leave
            $leaveStartDateForCalc = $fromDate->lessThan($monthStart) ? $monthStart : $fromDate;

            // If the leave overlaps with the days before the specific date
            if ($leaveStartDateForCalc->lessThan($specificDate)) {
                $daysOfLeaveBeforeSpecificDate = $leaveStartDateForCalc->diffInDays($leaveEndDateForCalc) + 1; // Inclusive
                $totalLeaveDaysBeforeSpecificDate += $daysOfLeaveBeforeSpecificDate + 1;
            }
        }
        $monthEnd = $specificDate->copy()->endOfMonth();  // Example end: 31st October 2024

        $leaves = Leave::where('staff_id', $this->staff?->id)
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
                $daysOfLeaveAfterSpecificDate = $leaveStartDateForCalc->diffInDays($leaveEndDateForCalc) + 1; // Inclusive

                $totalLeaveDaysAfterSpecificDate += $daysOfLeaveAfterSpecificDate;
            }
        }
        //leaves 

        $dayPaidSalaryAfterPromotions = $promotionDate
            ->diffInDays(Carbon::parse($this->monthsSelect)->endOfMonth(), false);

        // Ensure these values are integers
        $dayPaidSalaryBeforePromotions = (int) $dayPaidSalaryBeforePromotions;
        $dayPaidSalaryAfterPromotions = (int) $dayPaidSalaryAfterPromotions;



        $lastMonthDate = Carbon::create($this->year, $this->month, 1)->subMonth();
        $lastActualSalary = $this->staff?->salaries()
            ->whereMonth('created_at', $lastMonthDate->month)
            ->whereYear('created_at', $lastMonthDate->year)
            ->orderBy('created_at', 'desc')
            ->first()?->current_salary;
        $newSalaryAfterPromotion = $this->staff?->currentRank->payscale?->min_salary;
        $totalPaidBeforePromotons = ($lastActualSalary / Carbon::parse($this->monthsSelect)->daysInMonth())  * ($dayPaidSalaryBeforePromotions - $totalLeaveDaysBeforeSpecificDate);
        $totalPaidAfterPromotion = ($newSalaryAfterPromotion /  Carbon::parse($this->monthsSelect)->daysInMonth())  * ($dayPaidSalaryAfterPromotions - $totalLeaveDaysAfterSpecificDate);



        $diffDays =  Carbon::parse($this->monthsSelect)->startOfMonth()?->diffInDays(Carbon::parse($this->staff?->promotion()->whereMonth('created_at', $this->month)->whereYear('created_at', $this->year)?->first()?->promotion_date));

        $data = [
            'staffs' => $this->staffs,
            'totalPaidBeforePromotons' => $totalPaidBeforePromotons,
            'totalPaidAfterPromotion' => $totalPaidAfterPromotion,
            'promotionDate'  => $this->staff?->promotion()->whereMonth('created_at', $this->month)->whereYear('created_at', $this->year)?->first()?->promotion_date,
            'diffDays' => $diffDays,
            'lastActualSalary' => $lastActualSalary,
            'lastDay' => Carbon::parse($this->monthsSelect)->endOfMonth()->format('Y-m-d'),

            'dayPaidSalaryBeforePromotions' => $dayPaidSalaryBeforePromotions,
            'dayPaidSalaryAfterPromotions' => $dayPaidSalaryAfterPromotions,
            'staff' => $this->staff,
            'year' => $this->year,
            'month' => $this->month,
            'monthsSelect' => $this->monthsSelect
        ];
        return view('excel_reports.march_salary_list',$data);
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
