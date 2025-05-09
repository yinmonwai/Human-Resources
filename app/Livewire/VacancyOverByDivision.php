<?php

namespace App\Livewire;

use App\Models\Division;
use App\Models\LetterType;
use App\Models\Payscale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\SimpleType\Jc;

class VacancyOverByDivision extends Component
{
    public $letter_types;
    public $count = 0 ;
    public $divisionName;
    public $divisions ;
    public $selectedDivisionId ;
    public function mount($divisionName = null ){
        $this->letter_types  = LetterType::all();
        $this->divisions = Division::all();
        $this->divisionName = $divisionName;
        $this->selectedDivisionId=1;
        
    }
    public function go_pdf() {
       
        $first_payscales = Payscale::where('staff_type_id', 1)->get();
        $second_payscales = Payscale::where('staff_type_id', 2)->get();
        $total_allowed_qty = $first_payscales->sum('allowed_qty') + $second_payscales->sum('allowed_qty');
        $total_staff_count = $first_payscales->sum('staff_count') + $second_payscales->sum('staff_count');
        $total_vacant_positions = $first_payscales->sum('vacant_positions') + $second_payscales->sum('vacant_positions');
        $data = [
            'first_payscales' => $first_payscales,
            'second_payscales' => $second_payscales,
            'selectedDivisionId' => $this->selectedDivisionId,
            'total_allowed_qty' => $total_allowed_qty,
            'total_staff_count' => $total_staff_count,
            'total_vacant_positions' => $total_vacant_positions,
        ];
        $pdf = PDF::loadView('pdf_reports.vacancy_over_by_division', $data);
        return response()->streamDownload(function() use ($pdf) {
            echo $pdf->output();
        }, 'vacancy_over_by_division.pdf');
    }

    public function go_word()
{
    $first_payscales = Payscale::where('staff_type_id', 1)->get();
    $second_payscales = Payscale::where('staff_type_id', 2)->get();
    
    $phpWord = new \PhpOffice\PhpWord\PhpWord();
  
    $section = $phpWord->addSection([
        'orientation' => 'portrait',
        'marginLeft'  => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(1),
        'marginRight' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.65),
        'marginTop'   => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),
        'marginBottom'=> \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.7),
    ]);
    
    if (!is_null($this->selectedDivisionId)) {
        $divisionName = getDivisionBy($this->selectedDivisionId)->name;
        $section->addText($divisionName, ['bold' => true, 'size' => 14], ['align' => 'center']);
    } else {
        $section->addText('', ['bold' => true, 'size' => 14], ['align' => 'center']);
    }

    $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 13], ['alignment' => 'center','spaceBefore' => 0,'spaceAfter'=>0]);
    $phpWord->addTitleStyle(2, ['bold' => false, 'size' => 13], ['alignment' => 'center']);
    $phpWord->addTitleStyle(3, ['bold' => false, 'font'=>'Pyidaungsu Number', 'size' => 13], ['alignment' => 'right']);
    $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုးဦးစီးဌာန', 1);
    $section->addTitle('ဖွဲ့စည်းပုံ ၊ ခွင့်ပြု ၊ လစ်လပ်အင်အားစာရင်း', 2);
    $section->addTitle(formatDMYmm(Carbon::now()), 3);
    
    $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000']);
    $table->addRow(50, ['tblHeader' => true]);
    $table->addCell(700, ['vMerge' => 'restart'])->addText('စဥ်', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=>0,'spaceAfter'=>0]);
    $table->addCell(5000)->addText('ရာထူးအမည်', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
    $table->addCell(3000)->addText('ဖွဲ့စည်းပုံ', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
    $table->addCell(4000)->addText('ခန့်ထားအင်အား',
 ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
    $table->addCell(4000)->addText('လစ်လပ်အင်အား',
 ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
    $table->addCell(2000)->addText('မှတ်ချက်',
 ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
    
    $count = 1; 

    foreach ($first_payscales as $payscale) {
        foreach($payscale->ranks->filter(function($rank) {
            return $rank->is_dica == 1 && ($this->selectedDivisionId == 1 || !in_array($rank->id, [1, 2]));
        }) as $rank) {
            $staff_count = $rank->staffs->filter(fn($staff) => $staff->current_division_id == $this->selectedDivisionId)->count();
            $allowed_qty = $rank->divisionRanks->where('division_id', $this->selectedDivisionId)->sum('allowed_qty');
            $vacant_positions = $allowed_qty - $staff_count;
    
            $table->addRow();
            $table->addCell(700)->addText(en2mm($count++),null, ['alignment' => 'center', 'spaceBefore'=> 50]);
            $table->addCell(5000)->addText($rank->name, null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $firstAllowedQty=$allowed_qty;
            $table->addCell(3000)->addText($firstAllowedQty ? en2mm($firstAllowedQty) :'-', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $firstStaffCount = $staff_count;
            $table->addCell(4000)->addText($firstStaffCount ? en2mm($firstStaffCount):'-', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $firstVacantPosition = $vacant_positions;
            $table->addCell(4000)->addText($firstVacantPosition ? en2mm($firstVacantPosition):'-', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $table->addCell(2000)->addText('');
        }
    }
    
    foreach ($second_payscales as $payscale) {
        foreach($payscale->ranks->filter(function($rank) {
            return $rank->is_dica == 1 && ($this->selectedDivisionId == 1 || !in_array($rank->id, [1, 2]));
        }) as $rank) {
            $staff_count = $rank->staffs->filter(fn($staff) => $staff->current_division_id == $this->selectedDivisionId)->count();
            $allowed_qty = $rank->divisionRanks->where('division_id', $this->selectedDivisionId)->sum('allowed_qty');
            $vacant_positions = $allowed_qty - $staff_count;
    
            $table->addRow();
            $table->addCell(700)->addText(en2mm($count++),null, ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $table->addCell(5000)->addText($rank->name, null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $secondAllowedQty = $allowed_qty;
            $table->addCell(3000)->addText($secondAllowedQty ? en2mm($secondAllowedQty):'-', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $secondStaffCount = $staff_count;
            $table->addCell(4000)->addText($secondStaffCount ? en2mm($secondStaffCount):'-', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $secondVacantPostion = $vacant_positions;
            $table->addCell(4000)->addText($secondVacantPostion ? en2mm($secondVacantPostion): '-', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
            $table->addCell(2000)->addText('');
        }
    }
    $total_allowed = $first_payscales->sum(function($payscale) {
        return $payscale->ranks->sum(function($rank) {
            return $rank->divisionRanks->where('division_id', $this->selectedDivisionId)->sum('allowed_qty');
        });
    }) + $second_payscales->sum(function($payscale) {
        return $payscale->ranks->sum(function($rank) {
            return $rank->divisionRanks->where('division_id', $this->selectedDivisionId)->sum('allowed_qty');
        });
    });
    
    $total_staff_count = $first_payscales->sum(function($payscale) {
        return $payscale->ranks->sum(function($rank) {
            return $rank->staffs->filter(fn($staff) => $staff->current_division_id == $this->selectedDivisionId)->count();
        });
    }) + $second_payscales->sum(function($payscale) {
        return $payscale->ranks->sum(function($rank) {
            return $rank->staffs->filter(fn($staff) => $staff->current_division_id == $this->selectedDivisionId)->count();
        });
    });
    
    $total_vacant_positions = $total_allowed - $total_staff_count;
    
    $table->addRow();
    $table->addCell(700)->addText('');
    $table->addCell(5000)->addText('ပေါင်း', null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 50]);

    $table->addCell(3000)->addText($total_allowed ? en2mm($total_allowed) :'-', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 50]);
    $table->addCell(4000)->addText($total_staff_count ? en2mm($total_staff_count):'-', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 50]);
    $table->addCell(4000)->addText($total_vacant_positions ? en2mm($total_vacant_positions): '-', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 50]);
    $table->addCell(2000)->addText('', ['bold' => true]);
    
    $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
    return response()->streamDownload(function () use ($writer) {
        $writer->save('php://output');
    }, 'vacancy_over_by_division_report.docx');
}


public function render()
    {

        $first_payscales = Payscale::where('staff_type_id', 1)->get();
        $second_payscales = Payscale::where('staff_type_id', 2)->get();
        return view('livewire.vacancy-over-by-division' ,
    [
        'first_payscales' => $first_payscales,
             'second_payscales' => $second_payscales,
    ]
    );
    }
}
