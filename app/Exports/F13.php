<?php

// app/Exports/F13.php

namespace App\Exports;

use App\Models\Leave;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Contracts\View\View;

class F13 implements FromView, WithStyles, WithHeadingRow
{
    protected $leaves;
    protected $from;
    protected $to;
    protected $salaryPerDay = [];

    public function __construct($leaves, $from, $to, $salaryPerDay)
    {
        $this->leaves = $leaves;
        $this->from = $from;
        $this->to = $to;
        $this->salaryPerDay = $salaryPerDay;
    }

    // Return the Blade view for the Excel file
    public function view(): View
    {
        return view('excel_reports.no_salary_leave_report', [
            'leaves' => $this->leaves,
            'from' => $this->from,
            'to' => $this->to,
            'salaryPerDay' => $this->salaryPerDay,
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

