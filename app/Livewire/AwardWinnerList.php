<?php

namespace App\Livewire;

use App\Models\Staff;
use Livewire\Component;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;

class AwardWinnerList extends Component
{

public $staffs = [];


public function mount()
{
    $this->staffs = Staff::with(['trainings.training_type', 'trainings.training_location', 'currentRank'])->get();
}
public function go_word()
{
    if (empty($this->staffs)) {
        session()->flash('error', 'No staff data available.');
        return;
    }
    $counter = 1;

    $phpWord = new PhpWord();
    $section = $phpWord->addSection([
        'orientation'  => 'portrait',
        'pageSizeW'    => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(8.27),  // A4 width
        'pageSizeH'    => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(11.69), // A4 height
        'marginTop'    => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.7),
        'marginBottom' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(1),
        'marginLeft'   => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.7),
        'marginRight'  => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),
    ]);
    
    $phpWord->setDefaultFontSize(12);
    $pStyle_7 = ['align' => 'center', 'spaceAfter' => 0, 'spaceBefore' => 0];

    $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 12], ['alignment' => 'center', 'spaceBefore' => 200]);
    $phpWord->addTitleStyle(2, ['bold' => true, 'size' => 12], ['alignment' => 'center']);

    $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန', 1);
    $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန', 1);
    $section->addTitle('ထူးချွန်ဆုရရှိသူများစာရင်း', 2);

    $table = $section->addTable(['borderSize' => 6, 'cellMargin' => 4]);
    $table->addRow(50, ['tblHeader' => true]);
    $table->addCell(700)->addText('စဉ်', ['bold' => true], $pStyle_7);
    $table->addCell(5000)->addText("အမည်/ရာထူး", ['bold' => true], $pStyle_7);
    $table->addCell(4500)->addText('ဌာနခွဲ', ['bold' => true], $pStyle_7);
    $table->addCell(3000)->addText("မှ", ['bold' => true], $pStyle_7);
    $table->addCell(3000)->addText("ထိ", ['bold' => true], $pStyle_7);
    $table->addCell(3000)->addText('သင်တန်းအမှတ်စဉ်', ['bold' => true], $pStyle_7);
    $table->addCell(3000)->addText('အဆင့်', ['bold' => true], $pStyle_7);

    foreach ($this->staffs as $index => $staff) {
        if (!isset($staff->trainings) || !is_iterable($staff->trainings)) {
            continue;
        }

        $isFirstTraining = true;
        foreach ($staff->trainings as $training) {
            $table->addRow();

            if ($isFirstTraining) {
                $table->addCell(700, ['vMerge' => 'restart'])->addText(en2mm($index + 1), null, $pStyle_7);
                $table->addCell(5000, ['vMerge' => 'restart'])->addText($staff->name?? ""."\n".$staff->currentRank->name ?? '', null, $pStyle_7);
                $table->addCell(4000, ['vMerge' => 'restart'])->addText($staff->current_division->name ?? '', null, $pStyle_7);
                $isFirstTraining = false;
            } else {
                $table->addCell(700, ['vMerge' => 'continue']);
                $table->addCell(5000, ['vMerge' => 'continue']);
                $table->addCell(4000, ['vMerge' => 'continue']);
            }

            
            $table->addCell(2500)->addText(formatDMYmm($training->from_date), null, $pStyle_7);
            $table->addCell(2500)->addText(formatDMYmm($training->to_date), null, $pStyle_7);
            $table->addCell(3000)->addText($training->batch, null, $pStyle_7);
            $table->addCell(3000)->addText($training->remark ?? '', null, $pStyle_7);
        }
    }

    $fileName = 'E11.docx';
    $tempFile = tempnam(sys_get_temp_dir(), 'word');
    $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
    $objWriter->save($tempFile);

    return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
}

public function render()
{
   
    return view('livewire.award-winner-list', [
        'staffs' => $this->staffs,
        
    ]);
}

}
