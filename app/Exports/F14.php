<?php

// app/Exports/F13.php

namespace App\Exports;

use App\Models\Leave;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Contracts\View\View;

class F14 implements FromView, WithStyles, WithHeadingRow
{
    protected $staff_id;
    protected $staff;
    protected $days;

    protected $salaries;
    protected $addition;
    protected $month;
    protected $monthName;
    public function __construct($staff_id, $staff, $salaries, $addition, $month, $monthName, $days)
    {
        $this->staff_id = $staff_id;
        $this->staff = $staff;
        $this->salaries = $salaries;
        $this->addition = $addition;
        $this->month = $month;
        $this->monthName = $monthName;
        $this->days = $days;
    }

    public function view(): View
    {
        return view('excel_reports.started_salary_list_report', [
          'staff_id' => $this->staff_id,
          'staff' => $this->staff,
          'salaries' => $this->salaries,
          'addition' => $this->addition,
          'month' => $this->month,
          'monthName' => $this->monthName,
          'days' => $this->days,
        ]);
    }

    // Apply custom styles to the sheet
    public function styles($sheet)
    {
        return [
            // Apply styles to the header row (first row)
            1    => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => 'center'],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['argb' => 'FFFF00']],
            ],
            // Apply styles to data rows (from row 2 onwards)
            'A2:F1000' => [
                'alignment' => ['horizontal' => 'left'],
            ],
        ];
    }
}

