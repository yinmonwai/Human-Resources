<?php

namespace App\Exports;

use App\Models\Payscale;
use App\Models\Rank;
use App\Models\Staff;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
class F03 implements FromView ,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     return F03::all();
    // }
    public function view(): View
    {
        $staffs = Staff::get();
        $payscales = Payscale::select('payscales.id', 'payscales.name', 'payscales.similiar_rank', 'payscales.staff_type_id')
            ->selectRaw('SUM(CASE WHEN salaries.addition_education > 0 THEN 1 ELSE 0 END) AS staff_count_addition_education') // a twin won
            ->selectRaw('SUM(CASE WHEN salaries.addition > 0 THEN 1 ELSE 0 END) AS staff_count_addition') // others
            ->selectRaw('SUM(CASE WHEN salaries.addition_ration > 0 THEN 1 ELSE 0 END) AS staff_count_addition_ration') // yeik khar
            ->selectRaw('SUM(salaries.addition_education) AS addition_education')
            ->selectRaw('SUM(salaries.addition) AS addition')
            ->selectRaw('SUM(salaries.addition_ration) AS addition_ration')
            ->leftJoin('ranks', 'ranks.payscale_id', '=', 'payscales.id') // Join ranks to get payscale_id
            ->leftJoin('salaries', 'salaries.rank_id', '=', 'ranks.id') // Join salaries with ranks using rank_id
            ->leftJoin('staff', 'salaries.staff_id', '=', 'staff.id') // Join staff table
            ->groupBy('payscales.id', 'payscales.name') // Group by payscale id and name
            ->get();

        $firstRanks = Rank::where('staff_type_id', 1)->get();
        $second_payscales = Payscale::where('staff_type_id', 2)->get();
        $data = [
            'staffs' => $staffs,
            'payscales' => $payscales,
            'firstRanks' => $firstRanks,
            'second_payscales' => $second_payscales,
        ];
        return view('excel_reports.staff_salary_list3', $data);
    }
    public function styles(Worksheet $sheet)
    {
        // Set paper size and orientation
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_LEGAL); // Set paper size to A4
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE); // Set 

        // Fit to page width
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);

        $sheet->getPageSetup()->setScale(70);

        $sheet->getPageMargins()->setTop(0.75);
        $sheet->getPageMargins()->setRight(0.18);
        $sheet->getPageMargins()->setLeft(0.7);
        $sheet ->getPageMargins()->setBottom(0.67);
        $sheet->getPageMargins()->setHeader(0.3);
        $sheet->getPageMargins()->setFooter(0.67);

        // Enable gridlines for unbordered areas
        $sheet->setShowGridlines(true);
        // $sheet->setPrintGridlines(true);

        // Dynamically calculate the highest row and column
        $highestRow = $sheet->getHighestRow()-1; // e.g. 19
        $highestColumn = $sheet->getHighestColumn(); // e.g. 'N'

        $sheet->getColumnDimension('A')->setWidth(5.64);
        $sheet->getColumnDimension('B')->setWidth(25.82);
        $sheet->getColumnDimension('C')->setWidth(30.09);
        $sheet->getColumnDimension('D')->setWidth(26.82);
        $sheet->getColumnDimension('E')->setWidth(14.64);
        $sheet->getColumnDimension('F')->setWidth(16.09);
        $sheet->getColumnDimension('G')->setWidth(13.82);
        $sheet->getColumnDimension('H')->setWidth(27.64);
        $sheet->getColumnDimension('I')->setWidth(36.18);
        $sheet->getColumnDimension('J')->setWidth(14.36);
        $sheet->getColumnDimension('K')->setWidth(20);
        $sheet->getColumnDimension('M')->setWidth(20);

        $sheet->getRowDimension(1)->setRowHeight(40);
        $sheet->getRowDimension(2)->setRowHeight(40);

        $sheet->getRowDimension(4)->setRowHeight(75);
        
        $sheet->removeRow(3);

        $sheet->getStyle('A1:A2')->applyFromArray([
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



        $sheet->getStyle("A3:$highestColumn$highestRow")->applyFromArray([
            'font' => [
                'name' => 'Pyidaungsu',
                'bold' =>true,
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
        $sheet->getStyle("A4:$highestColumn$highestRow")->applyFromArray([
            'font' => [
                'name' => 'Pyidaungsu',
                'bold' =>false,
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
