<?php
namespace App\Livewire\LocalTrainingReport;
use App\Models\LetterType;
use App\Models\Staff;
use App\Models\Training;
use Livewire\Component;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
class LocalTrainingReport2 extends Component
{
    public $trainingLocation =3 ;

    public $nameSearch, $staffs;
    public $count=0;
    public function go_pdf()
    {
        $staffs = Staff::get();


        $data = [
            'staffs' => $staffs,
        ];
        $pdf = PDF::loadView('pdf_reports.local_training_report_2', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'local_training_report2_pdf.pdf');
    }

    public function go_word()
    {
         $staffs = Staff::where('name', 'like', '%' . $this->nameSearch . '%')->whereHas('trainings', function ($query) {
        if ($this->trainingLocation == 3) {
            $query->whereIn('training_location_id', [1, 2]);
        } elseif (!empty($this->trainingLocation)) {
            $query->where('training_location_id', $this->trainingLocation);
        }
       })->with('trainings') ->get();
        $phpWord = new PhpWord();
    
            $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'marginLeft'  => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),     // 1 inch
            'marginRight' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),   // 0.5 inch
            'marginTop'   => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),   // 0.5 inch
            'marginBottom'=> \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),   // 0.5 inch
        ]);
        $phpWord->setDefaultFontSize(13);
        $pStyle_7=array('align' => 'center', 'spaceAfter' => 0, 'spaceBefore' => 0);
        $pStyle_8=array('align' => 'left', 'spaceAfter' => 0, 'spaceBefore' => 0);

        $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 13], ['alignment' => 'center','spaceBefore' => 200]);
        $phpWord->addTitleStyle(2, ['bold' => true, 'size' => 13], ['alignment' => 'center']);
        $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန', 1);
        $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန', 1);
        $section->addTitle('ပြည်တွင်းသင်တန်းများတတ်ရောက်မှု', 1);
        // $section->addTitle($this->trainingLocation==1? 'ပြည်တွင်းသင်တန်းများတတ်ရောက်မှု' : 'ပြည်ပသင်တန်းများတတ်ရောက်မှု', 2);
    
        $table = $section->addTable(['borderSize' => 6, 'cellMargin' => 4]);
        $table->addRow(50,array('tblHeader' => true));
        $table->addCell(1000)->addText('စဉ်', ['bold'=>true], ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(6500)->addText("အမည်/ရာထူး", ['bold'=>true], ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(4500)->addText('ပညာအရည်အချင်း', ['bold'=>true], ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(4000)->addText('သင်တန်းအမည်', ['bold'=>true], ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(4500)->addText("သင်တန်း\nကာလ(မှ)", ['bold'=>true], ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(4500)->addText("သင်တန်း\nကာလ(အထိ)", ['bold'=>true], ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(3000)->addText('သင်တန်းနေရာ/ဒေသ', ['bold'=>true], ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(3000)->addText("ရရှိခဲ့သည့်\nအဆင့်", ['bold'=>true], ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
       $count = 1;
        foreach ($this->staffs as  $staff) {
            
            $isFirstTraining = true;
    
            foreach ($staff->trainings as  $training) {
                $table->addRow();
    
                if ($isFirstTraining) {
                    $table->addCell(1000, ['vMerge' => 'restart'])->addText(en2mm($count++),null, ['alignment' => 'center', 'spaceBefore'=> 50]);
                    $table->addCell(5000, ['vMerge' => 'restart'])->addText($staff->name."\n".$staff->currentRank?->name,null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                    $educations = collect($staff->staff_educations)
                    ->map(fn($edu) => $edu->education?->name ?? '')
                    ->filter()->implode(', ');
                    $table->addCell(4000, ['vMerge' => 'restart'])->addText($educations,null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                    $isFirstTraining = false;
                } else {
                    $table->addCell(1000, ['vMerge' => 'continue']);
                    $table->addCell(5000, ['vMerge' => 'continue']);
                    $table->addCell(4000, ['vMerge' => 'continue']);
                }
                $table->addCell(4000)->addText($training->training_type->name == 'အခြား' ? $training->diploma_name : $training->training_type->name,null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                $table->addCell(2500)->addText(formatDMYmm($training->from_date),null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                $table->addCell(2500)->addText(formatDMYmm($training->to_date),null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                $table->addCell(3000)->addText($training->location,null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                $table->addCell(3000)->addText($training->remark,null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            }
        }
        $fileName = 'local_training_report2.docx';
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);
        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }
    public function render()
    {
        $staffQuery  = Staff::query();
        if ($this->nameSearch) {
            $staffQuery->where('name', 'like', '%' . $this->nameSearch . '%');
        }
        $this->staffs = $staffQuery->get();
        $letter_types=LetterType::all();
        return view('livewire.local-training-report.local-training-report2', [
            'staffs' => $this->staffs,
            'letter_types'=>$letter_types,
            'count'=>$this->count,
            'trainingLocation'=>$this->trainingLocation,
        ]);
    }

}
