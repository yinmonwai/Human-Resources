<?php

namespace App\Livewire\InvestmentCompanies;
use App\Exports\F17;
use App\Models\Payscale;
use App\Models\Staff;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class InformationList extends Component
{
    public function go_pdf()
    {
        $staffs = Staff::get();
        $payscales = Payscale::get();
        $data = [
            'staffs' => $staffs,
            'payscales' => $payscales,
        ];
        $pdf = PDF::loadView('pdf_reports.information_list_report', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'information_list_report_pdf.pdf');
    }
    public function go_excel() 
    {
        return Excel::download(new F17(
    ), 'F17.xlsx');
    }
  
    public function go_word()
    {
        // $payscales = Payscale::with('ranks', 'staff')->get();

        // $staffs = Staff::get();
        $payscales = Payscale::with(['staff' => function ($query) {
            $query->whereNull('retire_type_id');
        }])->get();

        $phpWord = new PhpWord();
        // $section = $phpWord->addSection(['orientation' => 'landscape', 'margin' => 600]);
        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'size' =>'A4',
            'marginLeft' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(1), // 1 inch
            'marginRight' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.9), // 0.5 inch
            'marginTop' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.19), // 0.5 inch
            'marginBottom' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.25), // 0.5 inch
        ]);
        $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 13], ['alignment' => 'center']);
        $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန', 1);
        $section->addTitle('ရာထူးအလိုက် အသက်အုပ်စုစာရင်း', 1 );
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'align' => 'center'
        ]);
         $table->addRow(50, array('tblHeader' => true));
        $table->addCell(700, ['vMerge' => 'restart'])->addText('စဉ်', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0] );
        $table->addCell(3500, ['vMerge' => 'restart'])->addText('ရာထူး',  ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(2500, ['vMerge' => 'restart'])->addText('ခန့်ပြီးအင်အား', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0] );
        $table->addCell(1000, ['vMerge' => 'restart'])->addText('ကျား', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(1000, ['vMerge' => 'restart'])->addText('မ', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0] );

        $table->addCell(8000, ['gridSpan' => 5])->addText('အသက်အုပ်စု', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0] );
        $table->addCell(2000, ['gridSpan' => 2])->addText('မသန်စွမ်း', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0] );

      
         $table->addRow(50, array('tblHeader' => true));
        $table->addCell(null, ['vMerge' => 'continue']);
        $table->addCell(null, ['vMerge' => 'continue']);
        $table->addCell(null, ['vMerge' => 'continue']);
        $table->addCell(null, ['vMerge' => 'continue']);
        $table->addCell(null, ['vMerge' => 'continue']);
        $table->addCell(1500)->addText('၁၈ - ၃၀', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0] );
        $table->addCell(1500)->addText('၃၁ - ၄၀',  ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(1500)->addText('၄၁ - ၅၀',  ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(1500)->addText('၅၁ - ၆၀', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0] );
        $table->addCell(2000)->addText('၆၁အထက်', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0] );
        $table->addCell(1000)->addText('ကျား', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0] );
        $table->addCell(1000)->addText('မ',  ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);

        foreach ($payscales as $index => $payscale) {
            $table->addRow();
            $table->addCell(700)->addText(en2mm($index + 1),null, ['alignment' => 'center', 'spaceBefore'=> 0]);
            $table->addCell(3500)->addText(en2mm($payscale->ranks[0]->name ) ,null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $table->addCell(2500)->addText(en2mm($payscale->staff->count()),null, ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);

            $maleCount = $payscale->staff->where('gender_id', 1)->count();
            $femaleCount = $payscale->staff->where('gender_id', 2)->count();

            $table->addCell(1000)->addText(en2mm($maleCount),null, ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $table->addCell(1000)->addText(en2mm($femaleCount),null, ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);

            $ageGroups = [
                '18 - 30' => $payscale->staff->filter(fn($staff) => \Carbon\Carbon::parse($staff->dob)->age >= 18 && \Carbon\Carbon::parse($staff->dob)->age <= 30)->count(),
                '31 - 40' => $payscale->staff->filter(fn($staff) => \Carbon\Carbon::parse($staff->dob)->age >= 31 && \Carbon\Carbon::parse($staff->dob)->age <= 40)->count(),
                '41 - 50' => $payscale->staff->filter(fn($staff) => \Carbon\Carbon::parse($staff->dob)->age >= 41 && \Carbon\Carbon::parse($staff->dob)->age <= 50)->count(),
                '51 - 60' => $payscale->staff->filter(fn($staff) => \Carbon\Carbon::parse($staff->dob)->age >= 51 && \Carbon\Carbon::parse($staff->dob)->age <= 60)->count(),
                '61 Above' => $payscale->staff->filter(fn($staff) => \Carbon\Carbon::parse($staff->dob)->age >= 61)->count(),
            ];

            // Add age group data to the table
            foreach ($ageGroups as $ageGroupCount) {
                $table->addCell(1500)->addText(en2mm($ageGroupCount),null, ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            }
            $table->addCell(1000)->addText('',null, ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $table->addCell(1000)->addText('',null, ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        }
        $table->addRow();
        $table->addCell(4700, ['gridSpan' => 2])->addText('စုစုပေါင်း',['bold'=>true], ['alignment' => 'center', 'spaceBefore'=> 0]);
        $table->addCell(2000)->addText(en2mm($payscales->sum(fn($payscale) => $payscale->staff->count())),['bold'=>true], ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(1000)->addText(en2mm($payscales->sum(fn($payscale) => $payscale->staff->where('gender_id', 1)->count())),['bold'=>true], ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(1000)->addText(en2mm($payscales->sum(fn($payscale) => $payscale->staff->where('gender_id', 2)->count())),['bold'=>true], ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        foreach (['18 - 30', '31 - 40', '41 - 50', '51 - 60', '61 Above'] as $ageGroup) {
            $ageTotal = $payscales->sum(fn($payscale) => $payscale->staff->filter(fn($staff) => \Carbon\Carbon::parse($staff->dob)->age >= explode(' - ', $ageGroup)[0] && \Carbon\Carbon::parse($staff->dob)->age <= (explode(' - ', $ageGroup)[1] ?? PHP_INT_MAX))->count());
            $table->addCell(1000)->addText(en2mm($ageTotal),['bold'=>true], ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        }
        $table->addCell(1000)->addText('',['bold'=>true], ['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(1000)->addText('',['bold'=>true],['indentation' => ['right' => 100],'alignment' => 'right', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $fileName = 'information_list_report.docx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);
        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function render()
    {
        $staffs = Staff::get();
        // $payscales = Payscale::get();
        $payscales = Payscale::with(['staff' => function ($query) {
            $query->whereNull('retire_type_id');
        }])->get();
        return view('livewire.investment-companies.information-list', [
            'staffs' => $staffs,
            'payscales' => $payscales,
        ]);
    }
}
