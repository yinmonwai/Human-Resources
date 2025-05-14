<?php

namespace App\Exports;

use App\Models\Staff;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;

use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PA12 implements FromView ,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     return PA12::all();
    // }
    // public $filterRange;
    // public $year;
    // public $month;
    // public $date;


    // public function __construct($filterRange ,$year ,$month,$date)
    // {
    //     $this->filterRange = $filterRange ;
    //     $this->year  =  $year;
    //      $this->month  =  $month;
    //      $this->date  =  $date;

    // }
    public $filterRange , $filterRangeTo;
   public $year ,$month ,$day ,$toDay ,$Tomonth ,$Toyear;


    public function __construct($filterRange , $filterRangeTo ,
    $year ,
    $month,
    $day,
    $toDay,
    $Tomonth,
    $Toyear
    )
    {
        $this->filterRange = $filterRange ;
        $this->filterRangeTo = $filterRangeTo;
        $this->year  =  $year;
         $this->month  =  $month;
         $this->day  =  $day;
         $this->toDay  =  $toDay;
         $this->Tomonth  =  $Tomonth;
         $this->Toyear = $Toyear;

    }
    
    public function view(): View
    {

        
         [$year, $month, $day] = explode('-', $this->filterRange);
    $this->year = $year;
    $this->month = $month;
    $this->day = $day;

    [$Toyear, $Tomonth, $day] = explode('-', $this->filterRangeTo);
    $this->Toyear = $Toyear;
    $this->Tomonth = $Tomonth;
    $this->toDay = $day;

    $date_limit = $this->filterRange;
    $_date_limit = $this->filterRangeTo;

    $ten_years_ago = Carbon::now()->subYears(10);

    $date_limit_carbon = Carbon::parse($date_limit);
    $_date_limit_carbon = Carbon::parse($_date_limit);

    $date_limit_ten_years_ago = $date_limit_carbon->subYears(10);
    $_date_limit_ten_years_ago = $_date_limit_carbon->subYears(10);

    //over 10 years
    $date_limit_query = Staff::where('join_date', '<=', $date_limit)->where('join_date', '<', $ten_years_ago);
    $high_q = Staff::where('join_date', '<', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1));
    // $low_q = Staff::where('join_date', '<', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]));
     $low_q = Staff::where('join_date', '<', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2));
    $high_dlimit_staffs = $date_limit_query->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    // $low_dlimit_staffs = $date_limit_query->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();
    $low_dlimit_staffs = $date_limit_query->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->count();

    $new_query = Staff::where('join_date', '>', $date_limit)->where('join_date', '<=', $ten_years_ago);
    $high_new_staffs = $new_query->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    // $low_new_staffs = $new_query->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();
     $low_new_staffs = $new_query->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->count();

    // $high_transfer_new_staffs = $high_q
    //     ->where('is_newly_appointed', false)
    //     ->where('join_date', '<=', $ten_years_ago)->count();
    $high_transfer_new_staffs = $high_q->where('is_newly_appointed', false)->whereDate('join_date', '<=', $ten_years_ago)->whereYear('join_date', $year)->whereMonth('join_date', $month)->count();
    // $low_transfer_new_staffs = $low_q
    //     ->where('is_newly_appointed', false)
    //     ->where('join_date', '<=', $ten_years_ago)->count();
    $low_transfer_new_staffs = $low_q->where('is_newly_appointed', false)->whereDate('join_date', '<=', $ten_years_ago)->whereYear('join_date', $year)->whereMonth('join_date', $month)->count();

    $high_leave_staffs = $high_q
        ->where('retire_type_id', 6)
        ->where('join_date', '<=', $ten_years_ago)->count();
    $low_leave_staffs = $low_q
        ->where('retire_type_id', 6)
        ->where('join_date', '<=', $ten_years_ago)->count();

    $_date_limit_query = Staff::where('join_date', '<=', $_date_limit);
    $high_dlimit2_staffs = $_date_limit_query->where('join_date', '<=', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    $low_dlimit2_staffs = $_date_limit_query->where('join_date', '<=', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();

    //below 10 years 
    $date_limit_query2 = Staff::where('join_date', '<=', $date_limit)->where('join_date', '>', $ten_years_ago);
    $high_q2 =  Staff::where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1));
    // $low_q2 =  Staff::where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]));
    $low_q2 =  Staff::where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2));
    $high_dlimit_staffs2 = $date_limit_query2->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    // $low_dlimit_staffs2 = $date_limit_query2->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();
     $low_dlimit_staffs2 = $date_limit_query2->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->count();

    $new_query2 = Staff::where('join_date', '>', $date_limit)->where('join_date', '>', $ten_years_ago);
    $high_new_staffs2 = $new_query2->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    // $low_new_staffs2 = $new_query2->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();
    $low_new_staffs2 = $new_query2->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->count();

    // $high_transfer_new_staffs2 = $high_q2
    //     ->where('is_newly_appointed', false)
    //     ->where('join_date', '>', $ten_years_ago)->count();
     $high_transfer_new_staffs2 = $high_q2->where('is_newly_appointed', false)->whereDate('join_date', '<=', $ten_years_ago)->whereYear('join_date', $year)->whereMonth('join_date', $month)->count();
     $low_transfer_new_staffs2 = $low_q2->where('is_newly_appointed', false)->whereDate('join_date', '<=', $ten_years_ago)->whereYear('join_date', $year)->whereMonth('join_date', $month)->count();

    // $low_transfer_new_staffs2 = $low_q2
    //     ->where('is_newly_appointed', false)
    //     ->where('join_date', '>', $ten_years_ago)->count();

    $high_leave_staffs2 = $high_q2
        ->where('retire_type_id', 6)
        ->where('join_date', '>', $ten_years_ago)->count();
    $low_leave_staffs2 = $low_q2
        ->where('retire_type_id', 6)
        ->where('join_date', '>', $ten_years_ago)->count();

    $high_dlimit2_staffs2 = $_date_limit_query->where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 1))->count();
    // $low_dlimit2_staffs2 = $_date_limit_query->where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->whereIn('staff_type_id', [2, 3]))->count();
     $low_dlimit2_staffs2 = $_date_limit_query->where('join_date', '>', $ten_years_ago)->whereHas('currentRank', fn($q) => $q->where('staff_type_id', 2))->count();

        $data = [
           'high_dlimit_staffs' => $high_dlimit_staffs,
            'low_dlimit_staffs' => $low_dlimit_staffs,
            'high_new_staffs' => $high_new_staffs,
            'low_new_staffs' => $low_new_staffs,
            'high_transfer_new_staffs' => $high_transfer_new_staffs,
            'low_transfer_new_staffs' => $low_transfer_new_staffs,
            'high_leave_staffs' => $high_leave_staffs,
            'low_leave_staffs' => $low_leave_staffs,
            'high_q' => $high_q,
            'low_q' => $low_q,
            'high_dlimit_staffs2' => $high_dlimit_staffs2,
            'low_dlimit_staffs2' => $low_dlimit_staffs2,
            'high_dlimit2_staffs' => $high_dlimit2_staffs,
            'low_dlimit2_staffs' => $low_dlimit2_staffs,
            'high_new_staffs2' => $high_new_staffs2,
            'low_new_staffs2' => $low_new_staffs2,
            'high_transfer_new_staffs2' => $high_transfer_new_staffs2,
            'low_transfer_new_staffs2' => $low_transfer_new_staffs2,
            'high_leave_staffs2' => $high_leave_staffs2,
            'low_leave_staffs2' => $low_leave_staffs2,
            'high_q2' => $high_q2,
            'low_q2' => $low_q2,
            'high_dlimit2_staffs2' => $high_dlimit2_staffs2,
            'low_dlimit2_staffs2' => $low_dlimit2_staffs2,
             'year' => $this->year ,
             'month' => $this->month,
             'day' => $this->day,
             'toDay' => $this->toDay,
             'Tomonth' => $this->Tomonth,
             'Toyear' => $this->Toyear

        ];


        return view('excel_reports.investment_companies_report_12', $data);
    }

    public function styles(Worksheet $sheet)
{
    $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
    $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

    $sheet->getPageSetup()->setFitToWidth(1);
    $sheet->getPageSetup()->setFitToHeight(0);

    $margins = $sheet->getPageMargins();
    $margins->setTop(0.75);
    $margins->setHeader(0.3);
    $margins->setLeft(0.7);
    $margins->setRight(0.7);
    $margins->setBottom(0.75);
    $margins->setFooter(0.3);
    $sheet->getPageSetup()->setScale(80);


    $sheet->getColumnDimension('A')->setWidth(8.91);
    $sheet->getColumnDimension('B')->setWidth(4.64);
    $sheet->getColumnDimension('C')->setWidth(4.91);
    $sheet->getColumnDimension('D')->setWidth(5.55);
    $sheet->getColumnDimension('E')->setWidth(6.20);
    $sheet->getColumnDimension('F')->setWidth(6.20);
    $sheet->getColumnDimension('G')->setWidth(5.82);
    $sheet->getColumnDimension('H')->setWidth(5.82);
    $sheet->getColumnDimension('I')->setWidth(5.82);
    $sheet->getColumnDimension('J')->setWidth(8.91);
    $sheet->getColumnDimension('K')->setWidth(7.18);
    $sheet->getColumnDimension('L')->setWidth(7.18);
    $sheet->getColumnDimension('M')->setWidth(7.09);
    $sheet->getColumnDimension('N')->setWidth(7.09);
    $sheet->getColumnDimension('O')->setWidth(7.18);
    $sheet->getColumnDimension('P')->setWidth(9.18);
    $sheet->getColumnDimension('Q')->setWidth(7.55);
    $sheet->getColumnDimension('R')->setWidth(6.91);
    $sheet->getColumnDimension('S')->setWidth(6.82);
    $sheet->getColumnDimension('T')->setWidth(6.09);
    $sheet->getColumnDimension('U')->setWidth(8.82);
    $sheet->getColumnDimension('V')->setWidth(8.64);





    $sheet->getRowDimension(1)->setRowHeight(25.5);
    $sheet->getRowDimension(2)->setRowHeight(30);
    $sheet->getRowDimension(3)->setRowHeight(50.2);
    $sheet->getRowDimension(4)->setRowHeight(50.2);
    $sheet->getRowDimension(5)->setRowHeight(50.2);
    $sheet->getRowDimension(6)->setRowHeight(50.2);
    // $sheet->getRowDimension(7)->setRowHeight(50.2);


    // Merge and Style Main Title
    $sheet->mergeCells('A1:V1');
    $sheet->setCellValue('A1', 'ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန');
    $sheet->getStyle('A1:V1')->applyFromArray([
        'font' => [
            'name' => 'Pyidaungsu',
            'size' => 13,
            'bold' => true,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        ],
    ]);
    $sheet->mergeCells('A2:V2');
    $sheet->setCellValue('A2', 'ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန၏ ဝန်ထမ်းအင်အားပြုန်းတီးမှုအခြေအနေနှင့်  ဝန်ထမ်းအင်အားစာရင်းချုပ်');
    $sheet->getStyle('A2:V2')->applyFromArray([
        'font' => [
            'name' => 'Pyidaungsu',
            'size' => 13,
            'bold' => true,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        ],
    ]);

    // Additional Style for Rows 3 to 5
    $sheet->getStyle('A3:A6')->applyFromArray([
        'font' => [
            'name' => 'Pyidaungsu',
            'size' => 13,
            'bold' => true,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            'wrapText' => true,
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['argb' => 'FF000000'], // Black border
            ],
        ],
    ]);

    // Apply General Styling
    $highestRow = $sheet->getHighestRow();
    $highestColumn = $sheet->getHighestColumn();


    $sheet->getStyle("A3:$highestColumn$highestRow")->applyFromArray([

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
                'color' => ['argb' => 'FF000000'],
            ],
        ],
    ]);
}
}
