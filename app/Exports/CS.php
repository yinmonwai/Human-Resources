<?php

namespace App\Exports;

// use App\Models\CS;

use App\Models\Promotion;
use App\Models\Staff;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class CS implements FromView ,WithStyles
{
    // /**
    // * @return \Illuminate\Support\Collection
    // */
    // // public function collection()
    // // {
    // //     return CS::all();
    // // }
    public $staff_id;
    public function __construct($staff_id = 0)
{
    $this->staff_id = $staff_id;
}

    private function promotion_stages($rank_id){
        return Promotion::where('rank_id', $rank_id)->where('staff_id', $this->staff_id)->first();
    }
    // private function calc_points($diff)
    // {
    //     $points = $diff->y; // Start with years
    
    //     if ($diff->m >= 6) {
    //         $points++; // Add 1 if months >= 6
    //     } else {
    //         return ['points' => $points, 'remaining_months' => $diff->m, 'remaining_days' => $diff->d];
    //     }
    
    //     return ['points' => $points, 'remaining_months' => 0, 'remaining_days' => 0];
    // }
    private function calc_points($diff) {
        $points = 0;
    
     
        if ($diff->y > 0) {
            $points += $diff->y;
        }
        if ($diff->m >= 6) {
            $points++;
        }
    
        return $points;
    }
    public function view(): View
    {
       
        $today = \Carbon\Carbon::now();
    $staff = Staff::where('id', $this->staff_id)->first();
    $promotions = Promotion::where('staff_id', $this->staff_id)->get();

    $promotion_chain = [];
    $current_rank_id = $staff->current_rank_id;

    while ($current_rank_id && count($promotion_chain) < 4) {
        $promotion = Promotion::where('staff_id', $this->staff_id)
                              ->where('rank_id', $current_rank_id)
                              ->first();

        if (!$promotion) break;

        $promotion_chain[] = $promotion;
        $current_rank_id = $promotion->previous_rank_id;
    }

    $points_segments = [];

    for ($i = 0; $i < count($promotion_chain); $i++) {
        $start = $promotion_chain[$i]->promotion_date;
        $end = $i === 0 
            ? $today 
            : \Carbon\Carbon::parse($promotion_chain[$i - 1]->promotion_date)->subDay();

        $points_segments[] = $this->calc_points(dateDiff($start, $end));
    }

    if (count($promotion_chain) < 4 && count($promotion_chain) > 0) {
        $last_promo_date = \Carbon\Carbon::parse(end($promotion_chain)->promotion_date)->subDay();
        $points_segments[] = $this->calc_points(
            dateDiff($staff->government_staff_started_date, $last_promo_date)
        );
    }

    while (count($points_segments) < 4) {
        $points_segments[] = 0;
    }

    $total_points = array_sum($points_segments);

        return view('excel_reports.calculation_system',[
            'staff' => $staff,
        'promotions' => $promotions,
        'today' => $today,
        'first_promotion' => $promotion_chain[0] ?? null,
        'second_promotion' => $promotion_chain[1] ?? null,
        'third_promotion' => $promotion_chain[2] ?? null,
        'fourth_promotion' => $promotion_chain[3] ?? null,
        'first_promotion_points' => $points_segments[0],
        'second_promotion_points' => $points_segments[1],
        'third_promotion_points' => $points_segments[2],
        'fourth_promotion_points' => $points_segments[3],
        'total_points' => $total_points,
        ]);
    }
    public function styles(Worksheet $sheet)
    {
        // Set paper size and orientation
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_LEGAL); // Set paper size to A4
        $sheet->getPageSetup()->setOrientation(PageSetUp::ORIENTATION_LANDSCAPE); // Set orientation to Landscape
        $sheet->getPageMargins()->setTop(0.75);
        $sheet->getPageMargins()->setHeader(0.3);
        $sheet->getPageMargins()->setLeft(0.7);
        $sheet->getPageMargins()->setRight(0.7);
        $sheet->getPageMargins()->setBottom(0.75);
        $sheet->getPageMargins()->setFooter(0.3);


        // Fit to page width
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);

        $sheet->getPageSetup()->setScale(60);

        // Enable gridlines for unbordered areas
        $sheet->setShowGridlines(true);
        // $sheet->setPrintGridlines(true);

        // Dynamically calculate the highest row and column
        $highestRow = $sheet->getHighestRow(); // e.g. 19
        $highestColumn = $sheet->getHighestColumn(); // e.g. 'N'

        $sheet->getColumnDimension('A')->setWidth(30);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(30);
        $sheet->getRowDimension(1)->setRowHeight(27);
        $sheet->getRowDimension(2)->setRowHeight(27);
        $sheet->getRowDimension(3)->setRowHeight(30);
        $sheet->getRowDimension(4)->setRowHeight(30);
        $sheet->getRowDimension(5)->setRowHeight(30);
        $sheet->getRowDimension(6)->setRowHeight(30);
        $sheet->getRowDimension(7)->setRowHeight(30);
        $sheet->getRowDimension(8)->setRowHeight(30);

        for ($row = 9; $row <= $highestRow + 1; $row++) {
            $sheet->getRowDimension($row)->setRowHeight(25.5);


        }
        // $sheet->removeRow(4);

        $sheet->getStyle('A1:A12')->applyFromArray([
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

        $sheet->getStyle('A5')->applyFromArray([
            'font' => [
                'name' => 'Pyidaungsu',
                'size' => 13,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE, // Default gridline
                ],
            ],
        ]);
        $sheet->getStyle("A5:$highestColumn$highestRow")->applyFromArray([
            'font' => [
                'name' => 'Pyidaungsu',
                'size' => 13,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
