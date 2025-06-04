<?php

namespace App\Livewire\StaffList;
use App\Exports\SSL02;
use App\Models\Rank;
use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PHPUnit\TextUI\Configuration\Php;

class StaffList3 extends Component
{
    public $count  = 0 ;
    public $printedDate;
    public function go_pdf(){
        $first_ranks = Rank::where('staff_type_id', 1)->withCount('staffs')->get();
        $second_ranks = Rank::where('staff_type_id', 2)->withCount('staffs')->get();
        $first_second_ranks = Rank::whereIn('staff_type_id', [1, 2])->withCount('staffs')->get();
        $third_ranks = Rank::where('staff_type_id', 3)->withCount('staffs')->get();
        $all_ranks = Rank::withCount('staffs')->get();
        $data = [
            'first_ranks' => $first_ranks,
            'second_ranks' => $second_ranks,
            'first_second_ranks' => $first_second_ranks,
            'third_ranks' => $third_ranks,
            'all_ranks' => $all_ranks,
            'count' => 0 ,
        ];
        $pdf = PDF::loadView('pdf_reports.staff_list_report_3', $data);
        return response()->streamDownload(function() use ($pdf) {
            echo $pdf->output();
        }, 'staff_list3_report.pdf'); 
    }
    public function go_excel() 
    {
        return Excel::download(new SSL02(
    ), 'SSL02.xlsx');
    }
    public function go_word()
    { 
        $phpWord = new PhpWord();
        $section = $phpWord->addSection([
            'orientation' => 'portrait',
            'marginLeft'  => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),    
            'marginRight' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.51),   
            'marginTop'   => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.23),  
            'marginBottom'=> \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),
        ]);

        $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 12], ['alignment' => 'center','spaceBefore' => 200]);
        $phpWord->addTitleStyle(2, ['bold' => false, 'size' => 12], ['alignment' => 'center']);
        $phpWord->addTitleStyle(3, ['bold' => false, 'font'=>'Pyidaungsu Number', 'size' => 13], ['alignment' => 'right']);
        $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုးဦးစီးဌာန', 1);
        $section->addTitle('အရာထမ်း၊ အမှုထမ်း ကျား/မ စာရင်း(အချုပ်)', 2);
        $section->addTitle(formatDMYmm(Carbon::now()), 3);

        
        $table = $section->addTable([
            'borderSize' => 6, 
            'borderColor' => '000000',
            'cellMargin' => 1
        ]);
        $pStyle_1 = [
            'indentation' => ['left' => 100],
            'alignment' => 'left',
            'spaceBefore' => 30,
            'spaceAfter' => 0,
        ];
        
    
        // Table header
        $table->addRow(50, ['tblHeader'=> true]);
        $table->addCell(700)->addText('စဥ်', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 50]);
        $table->addCell(5000)->addText('ရာထူးအမည်', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 50]);
        $table->addCell(2000)->addText('ကျား',['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 50]);
        $table->addCell(2000)->addText('မ',['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 50]);
        $table->addCell(2000)->addText('စုစုပေါင်း',['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 50]);
        $first_ranks = Rank::where('staff_type_id', 1)->where('is_dica', 1)->withCount('staffs')
        ->with(['staffs' => function ($query) {
            $query->whereNull('retire_type_id');
        }])
        ->get();
    
    $second_ranks = Rank::where('staff_type_id', 2)->where('is_dica', 1)->withCount('staffs')
        ->with(['staffs' => function ($query) {
            $query->whereNull('retire_type_id');
        }])
    ->get();
    
    $first_second_ranks = Rank::whereIn('staff_type_id', [1, 2])
        ->where('is_dica', 1)
        ->withCount('staffs')
        ->with(['staffs' => function ($query) {
            $query->whereNull('retire_type_id');
        }])
        ->get();
    
    $third_ranks = Rank::where('staff_type_id', 3)
        ->where('is_dica', 1)
        ->withCount('staffs')
        ->get();
    
    $all_ranks = Rank::where('is_dica', 1)
        ->withCount('staffs')
        ->get();
        $count = 1;
        foreach ($first_ranks as $index => $rank) {
           
            $table->addRow();
            $table->addCell(700)->addText(en2mm($count++),null,['alignment'=>'center','spaceBefore'=> 50,'spaceAfter'=>0]);
            $table->addCell(5000)->addText($rank->name,null,['alignment'=>'left','spaceBefore'=> 0,'spaceAfter'=>0,'indentation' => ['left' => 100]]);
            $firstOfficermaleStaff=$rank->staffs->where('gender_id', 1)->count();

            $table->addCell(2000)->addText($firstOfficermaleStaff ? en2mm($firstOfficermaleStaff) :'-',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
            $firstOfficerfemaleStaff = $rank->staffs->where('gender_id', 2)->count();
            $table->addCell(2000)->addText($firstOfficerfemaleStaff ? en2mm($firstOfficerfemaleStaff) :'-',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
            $firstOfficermalefemaleStaff = $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count();
            $table->addCell(2000)->addText($firstOfficermalefemaleStaff ? en2mm($firstOfficermalefemaleStaff): '-',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        }
        $table->addRow();
        $table->addCell(700)->addText('',['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0,'indentation' => ['left' => 100]]);
        $table->addCell(5000)->addText('အရာထမ်းပေါင်း',['bold'=>true],$pStyle_1);
        $totalfirstmaleStaff = $first_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count());
        $table->addCell(2000)->addText($totalfirstmaleStaff ? en2mm($totalfirstmaleStaff):'-', ['bold'=>true],['alignment'=>'center','spaceBefore'=> 50,'spaceAfter'=>0]);
        $totalfirstfemaleStaff = $first_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 2)->count());
        $table->addCell(2000)->addText($totalfirstfemaleStaff ? en2mm($totalfirstfemaleStaff): '-', ['bold'=>true],['alignment'=>'center','spaceBefore'=> 50,'spaceAfter'=>0]);
        $totalfirstmalefemaleStaff =$first_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count()); 
        $table->addCell(2000)->addText($totalfirstmalefemaleStaff ? en2mm($totalfirstmalefemaleStaff) :'-', ['bold'=>true],['alignment'=>'center','spaceBefore'=> 50,'spaceAfter'=>0]);
    
       
        foreach ($second_ranks as  $rank) {
            $table->addRow();
            $table->addCell(700)->addText(en2mm($count++),null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
            $table->addCell(5000)->addText($rank->name,null,['alignment'=>'left','spaceBefore'=> 0,'spaceAfter'=>0,'indentation' => ['left' => 100]]);
            $secondmaleStaff =$rank->staffs->where('gender_id', 1)->count(); 
            $table->addCell(2000)->addText($secondmaleStaff ? en2mm($secondmaleStaff):'-',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
            $secondfemaleStaff = $rank->staffs->where('gender_id', 2)->count();
            $table->addCell(2000)->addText($secondfemaleStaff ? en2mm($secondfemaleStaff):'-',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
            $secondmalefemaleStaff = $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count();
            $table->addCell(2000)->addText($secondmalefemaleStaff ? en2mm($secondmalefemaleStaff) : '-',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        }
        $table->addRow();
        $table->addCell(700)->addText('',null,['alignment'=>'center','spaceBefore'=> 50,'spaceAfter'=>0]);
        $table->addCell(5000)->addText('အမှုထမ်းပေါင်း',['bold'=>true],$pStyle_1);
        $totalsecondmaleStaff = $second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count());
        $table->addCell(2000)->addText($totalsecondmaleStaff ? en2mm($totalsecondmaleStaff):'-', ['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $totalsecondfemaleStaff = $second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 2)->count());
        $table->addCell(2000)->addText($totalsecondfemaleStaff ? en2mm($totalsecondfemaleStaff) :'-', ['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $totalsecondmalefemaleStaff = $second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count());
        $table->addCell(2000)->addText($totalsecondmalefemaleStaff ? en2mm($totalsecondmalefemaleStaff):'-', ['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addRow();
        $table->addCell(700)->addText('',['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $finalmaleStaff = $first_second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count());
        $table->addCell(5000)->addText('ပေါင်း', ['bold'=>true],$pStyle_1);
        $table->addCell(2000)->addText($finalmaleStaff ? en2mm($finalmaleStaff):'-', ['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $finalfemaleStaff = $first_second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 2)->count());
        $table->addCell(2000)->addText($finalfemaleStaff ? en2mm($finalfemaleStaff):'-', ['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $finalmalefemaleStaff = $first_second_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count());
        $table->addCell(2000)->addText($finalmalefemaleStaff ? en2mm($finalmalefemaleStaff):'-', ['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addRow();
        $table->addCell(700)->addText('',['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $labourmaleStaff = $third_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count());
        $table->addCell(5000)->addText('နေ့စား',['bold'=>true],$pStyle_1);
        $table->addCell(2000)->addText($labourmaleStaff ? en2mm($labourmaleStaff):'-', ['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $labourfemaleStaff = $third_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 2)->count());
        $table->addCell(2000)->addText($labourfemaleStaff ? en2mm($labourfemaleStaff):'-', ['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $labourmalefemaleStaff =$third_ranks->sum(fn($rank) => $rank->staffs->where('gender_id', 1)->count() + $rank->staffs->where('gender_id', 2)->count());
        $table->addCell(2000)->addText($labourmalefemaleStaff ? en2mm($labourmalefemaleStaff):'-', ['bold' => true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);

        $fileName = 'staff_list3_report.docx';
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
    
        return response()->stream(function () use ($objWriter) {
            $objWriter->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
    public function mount(){
        
        $this->printedDate =   explode('-',Carbon::now()->format('Y-m-d'));
        }

    public function render()
    {
        $staff = Staff::all();

        $first_ranks = Rank::where('staff_type_id', 1)
    ->where('is_dica', 1)
    ->withCount('staffs')
    ->get();

$second_ranks = Rank::where('staff_type_id', 2)
    ->where('is_dica', 1)
    ->withCount('staffs')
    ->get();

$first_second_ranks = Rank::whereIn('staff_type_id', [1, 2])
    ->where('is_dica', 1)
    ->withCount('staffs')
    ->get();

// $third_ranks = Rank::where('staff_type_id', 3)
//     ->where('is_dica', 1)
//     ->withCount('staffs')
//     ->get();

$third_ranks = Staff::whereHas('currentRank', function ($query) {
        $query->where('staff_type_id', 3);
    })
    ->get();

$all_ranks = Rank::where('is_dica', 1)
    ->withCount('staffs')
    ->get();

        return view('livewire.staff-list.staff-list3', [
            'first_ranks' => $first_ranks,
            'second_ranks' => $second_ranks,
            'first_second_ranks' => $first_second_ranks,
            'third_ranks' => $third_ranks,
            'all_ranks' => $all_ranks,
            'staff' => $staff,
        ]);
    }
}


