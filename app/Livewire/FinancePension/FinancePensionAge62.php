<?php

namespace App\Livewire\FinancePension;

use App\Models\Staff;
use Carbon\Carbon;
use Livewire\Component;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;

class FinancePensionAge62 extends Component
{
    public $startDate, $endDate;
    public function go_pdf()
    {
        $staffs = Staff::get();
        $data = [
            'staffs' => $staffs,
        ];
        $pdf = PDF::loadView('pdf_reports.finance_pension_age62_report', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'finance_pension_age62_report_pdf.pdf');
    }
    public function go_word()
    {
        $cutoffDate = Carbon::now()->subYears(62)->toDateString();
        $staffs = Staff::where('dob', '<=', $cutoffDate)->get();

        $startDate = null;
        $endDate = null;

        if (is_numeric($this->startDate) && is_numeric($this->endDate)) {
            $startDate = Carbon::create($this->startDate, 4); // April of start year
            $endDate = Carbon::create($this->endDate, 3)->endOfMonth(); // End of March of end year

            // Calculate DOB range for people turning 62 during that period
            $fromDob = $startDate->copy()->subYears(62)->startOfMonth()->toDateString();
            $toDob = $endDate->copy()->subYears(62)->toDateString();
            $staffs = Staff::whereBetween('dob', [$fromDob, $toDob])->get();
        }
        $phpWord = new PhpWord();
        $section = $phpWord->addSection([
            'orientation' => 'portrait', // Portrait orientation
            'pageSizeW' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(8.5), // Width of Letter size in inches (8.5 x 11 inches)
            'pageSizeH' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(11), // Height of Letter size in inches
            'marginTop' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.75), // Top margin 0.75 inch
            'marginBottom' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(1.0), // Bottom margin 1 inch
            'marginLeft' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.62), // Left margin 0.62 inch
            'marginRight' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(1.0), // Right margin 1 inch
        ]);

        $section->addText('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန', ['bold' => true, 'size' => 14], ['align' => 'center', 'spaceAfter' => 0]);
        $section->addText(en2mm(Carbon::parse($startDate)->year) . '-' . en2mm(Carbon::parse($endDate)->year) . ' ဘဏ္ဍာရေးနှစ်တွင် အသက် (၆၂) ပြည့်ပင်စင်ခံစားမည့် ဝန်ထမ်းများစာရင်း', ['bold' => true, 'size' => 14], ['align' => 'center', 'spaceAfter' => 240]);
        $pStyle_1 = ['align' => 'right', 'spaceAfter' => 0, 'spaceBefore' => 0, 'right' => -0.75];
        $pStyle_2 = ['align' => 'center', 'spaceAfter' => 0, 'spaceBefore' => 0];
        $pStyle_3 = ['align' => 'left', 'spaceAfter' => 0, 'spaceBefore' => 0, 'indentation' => ['left' => 100]];
        $pStyle_6 = ['align' => 'center', 'spaceAfter' => 0, 'spaceBefore' => 0];
        $pStyle_right = ['align' => 'right'];
        $tableStyle = [
            'alignment' => Jc::END,
        ];
        $table = $section->addTable($tableStyle);
        // $table->addRow();
        // $table->addCell(17000)->addText('');
        // $table->addCell(3000)->addText(en2mm(Carbon::now()->format('d-m-Y'), null, $pStyle_1));
         $phpWord->addTitleStyle(3, ['bold' => false, 'font'=>'Pyidaungsu Number', 'size' => 13], ['alignment' => 'right']);
         $section->addTitle(formatDMYmm(Carbon::now()), 3);
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);
        $table->addRow();
        $table->addCell(2000)->addText('စဥ်', ['bold' => true], $pStyle_3);
        $table->addCell(5000)->addText('အမည်/ရာထူး', ['bold' => true], $pStyle_3);
        $table->addCell(4000)->addText('မွေးသက္ကရာဇ်', ['bold' => true], $pStyle_3);
        $table->addCell(4000)->addText("အလုပ်စတင်\nဝင်ရောက်သည့်\nနေ့စွဲ", ['bold' => true], $pStyle_2);
        $table->addCell(4500)->addText("ကြိုတင်\nပြင်ဆင်ခွင့်", ['bold' => true], $pStyle_2);
        $table->addCell(4000)->addText("ပင်စင်ပြည့်\nသည့်နေ့စွဲ", ['bold' => true], $pStyle_3);
        // Add data rows
        foreach ($staffs as $index => $staff) {
            $dob = \Carbon\Carbon::parse($staff->dob);
            $retire_start = $dob->copy()->addYears(62)->subMonths(4);
            $retire_end = $dob->copy()->addYears(62)->subDay();
            $retire_date = $dob->copy()->addYears(62);
            $table->addRow();
            $table->addCell(2000)->addText(en2mm($index + 1), null, ['align' => 'center']);
            $table->addCell(4000)->addText($staff->name, null . "\n" .  $staff->currentRank?->name, null, $pStyle_6);

            $table->addCell(4000)->addText(formatDMYmm($staff->dob),null, ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $table->addCell(4000)->addText(formatDMYmm($staff->government_staff_started_date),null, ['alignment' => 'center', 'spaceBefore'=> 50]);
            $table->addCell(4500)->addText(formatDMYmm($retire_start) . 'မှ' . "\n" . formatDMYmm($retire_end) . 'ထိ',null, ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $table->addCell(4000)->addText(formatDMYmm($retire_date),null, ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        }
        $fileName = 'finance_pension_age62_report.docx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $phpWord->save($tempFile, 'Word2007');

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function render()
    {
        $cutoffDate = Carbon::now()->subYears(62)->toDateString();
        $staffs = Staff::where('dob', '<=', $cutoffDate)->get();

        if (is_numeric($this->startDate) && is_numeric($this->endDate)) {
            $startDate = Carbon::create($this->startDate, 4); // April of start year
            $endDate = Carbon::create($this->endDate, 3)->endOfMonth(); // End of March of end year

            // Calculate DOB range for people turning 62 during that period
            $fromDob = $startDate->copy()->subYears(62)->startOfMonth()->toDateString();
            $toDob = $endDate->copy()->subYears(62)->toDateString();
            $staffs = Staff::whereBetween('dob', [$fromDob, $toDob])->get();
        }

        return view('livewire.finance-pension.finance-pension-age62', [
            'staffs' => $staffs,
        ]);
    }
}
