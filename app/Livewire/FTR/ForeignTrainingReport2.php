<?php

namespace App\Livewire\FTR;

use App\Models\Staff;
use Livewire\Component;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\IOFactory;

class ForeignTrainingReport2 extends Component
{
    public $staffs, $nameSearch;

    public function go_pdf()
    {

        $staffQuery  = Staff::query();
        if ($this->nameSearch) {
            $staffQuery->where('name', 'like', '%' . $this->nameSearch . '%');
        }
        $this->staffs = $staffQuery->get();
        $data = [
            'staffs' => $this->staffs,
        ];

        $pdf = PDF::loadView('pdf_reports.foreign_training_report', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'foreign_training_report_pdf.pdf');
    }

public function go_word()
{
    $staffs = Staff::with('abroads.abroadCountries.country')->get();

    
    $phpWord = new PhpWord();
    $section = $phpWord->addSection([
        'orientation'   => 'landscape',
        'marginLeft'    => Converter::inchToTwip(0.5),
        'marginRight'   => Converter::inchToTwip(0.5),
        'marginTop'     => Converter::inchToTwip(0.5),
        'marginBottom'  => Converter::inchToTwip(0.5),
    ]);

    // Title
    $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 13], ['alignment' => 'center']);
    $section->addTitle('Foreign Training Report', 1);

    // Table setup
    $table = $section->addTable(['borderSize' => 6, 'cellMargin' => 50]);

    // Header Rows
    $table->addRow();

    $table->addCell(700, ['vMerge' => 'restart'])->addText('စဥ်', ['bold' => true], ['alignment' => 'center']);
    $table->addCell(1500, ['vMerge' => 'restart'])->addText('အမည်', ['bold' => true], ['alignment' => 'center']);
    $table->addCell(2500, ['vMerge' => 'restart'])->addText('ရာထူး', ['bold' => true], ['alignment' => 'center']);
    $table->addCell(2000, ['gridSpan' => 2, 'valign' => 'center'])->addText('သွားရောက်သည့်ကာလ', ['bold' => true], ['alignment' => 'center']);
    $table->addCell(2000, ['vMerge' => 'restart'])->addText('သွားရောက်သည့်နိုင်ငံ', ['bold' => true], ['alignment' => 'center']);
    $table->addCell(3000, ['vMerge' => 'restart'])->addText('ပြည်ပသို့သွားရောက်ခဲ့သောအကြောင်းအရာ', ['bold' => true], ['alignment' => 'center']);
    $table->addCell(1500, ['vMerge' => 'restart'])->addText('သွားရောက်ခဲ့သည့်အကြိမ်အရေအတွက်', ['bold' => true], ['alignment' => 'center']);
    $table->addCell(2000, ['vMerge' => 'restart'])->addText('ထောက်ပံ့သည့်အဖွဲ့အစည်း', ['bold' => true], ['alignment' => 'center']);
    $table->addCell(1000, ['vMerge' => 'restart'])->addText('မှတ်ချက်', ['bold' => true], ['alignment' => 'center']);

    // Sub header row (for date range)
    $table->addRow();
    $table->addCell(700, ['vMerge' => 'continue']);
    $table->addCell(1500, ['vMerge' => 'continue']);
    $table->addCell(1500, ['vMerge' => 'continue']);
    $table->addCell(1000)->addText('မှ', ['bold' => true], ['alignment' => 'center']);
    $table->addCell(1000)->addText('ထိ', ['bold' => true], ['alignment' => 'center']);
    $table->addCell(2000, ['vMerge' => 'continue']);
    $table->addCell(3000, ['vMerge' => 'continue']);
    $table->addCell(1500, ['vMerge' => 'continue']);
    $table->addCell(2000, ['vMerge' => 'continue']);
    $table->addCell(1000, ['vMerge' => 'continue']);

    $serialNumber = 1;

    foreach ($staffs as $staff) {
        if ($staff->abroads->isNotEmpty()) {
            $travelCount = 1;

            foreach ($staff->abroads as $index => $abroad) {
                $table->addRow();

                if ($index == 0) {
                    $table->addCell(700)->addText(en2mm($serialNumber++), null, ['alignment' => 'center']);
                    $table->addCell(1500)->addText($staff->name, null, ['alignment' => 'left']);
                    $table->addCell(2500)->addText($staff->current_rank?->name, null, ['alignment' => 'left']);
                } else {
                    $table->addCell(700);
                    $table->addCell(1500);
                    $table->addCell(2500);
                }

                $table->addCell(1000)->addText(formatDMYmm($abroad->from_date), null, ['alignment' => 'center']);
                $table->addCell(1000)->addText(formatDMYmm($abroad->to_date), null, ['alignment' => 'center']);
                // $table->addCell(2000)->addText($abroad->country?->name, null, ['alignment' => 'left']);
                
                $countryNames = $abroad->abroadCountries->map(function ($ac) {
                    return $ac->country->name ?? '';
                })->filter()->implode(', ');

                $table->addCell(2000)->addText($countryNames, null, ['alignment' => 'left']);


                $table->addCell(3000)->addText($abroad->particular, null, ['alignment' => 'left']);
                $table->addCell(1500)->addText(en2mm($travelCount++), null, ['alignment' => 'center']);
                $table->addCell(2000)->addText('', null);
                $table->addCell(1000)->addText('');
            }
        }
    }

    $fileName = 'foreign_training_report.docx';
    $filePath = storage_path("app/{$fileName}");
    IOFactory::createWriter($phpWord, 'Word2007')->save($filePath);

    return response()->download($filePath)->deleteFileAfterSend(true);
}

    public function render()
    {
        $staffQuery  = Staff::query();
        if ($this->nameSearch) {
            $staffQuery->where('name', 'like', '%' . $this->nameSearch . '%');
        }
        $this->staffs = $staffQuery->get();


        return view('livewire.f-t-r.foreign-training-report2', [
            'staffs' => $this->staffs,
        ]);
    }
}
