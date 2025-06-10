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
        'marginLeft' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(1),
        'marginRight' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.65),
        'marginTop' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),
        'marginBottom' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.7),
    ]);

    $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 13], ['alignment' => 'center']);
    $phpWord->addTitleStyle(2, ['bold' => false, 'size' => 13], ['alignment' => 'center']);
    $phpWord->addTitleStyle(3, ['bold' => false, 'font' => 'Pyidaungsu Number', 'size' => 13], ['alignment' => 'right']);
    $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုးဦးစီးဌာန', 1);
    if (!is_null($this->selectedDivisionId)) {
        $divisionName = getDivisionBy($this->selectedDivisionId)->name;
        $section->addText($divisionName, ['bold' => true, 'size' => 13], ['align' => 'center']);
    }
    $section->addTitle('ဖွဲ့စည်းပုံ ၊ ခွင့်ပြု ၊ လစ်လပ်အင်အားစာရင်း', 2);
    $section->addTitle(formatDMYmm(Carbon::now()), 3);

    $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000']);
    $table->addRow();
    $table->addCell(700)->addText('စဥ်', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=>0,'spaceAfter'=>0]);
    $table->addCell(5000)->addText('ရာထူးအမည်', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=>0,'spaceAfter'=>0]);
    $table->addCell(3000)->addText('ဖွဲ့စည်းပုံ', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=>0,'spaceAfter'=>0]);
    $table->addCell(4000)->addText('ခန့်ထားအင်အား', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=>0,'spaceAfter'=>0]);
    $table->addCell(4000)->addText('လစ်လပ်အင်အား', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=>0,'spaceAfter'=>0]);
    $table->addCell(2000)->addText('မှတ်ချက်', ['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=>0,'spaceAfter'=>0]);

    $index = 1;
    $totalAllowed = 0;
    $totalStaff = 0;

    foreach ([$first_payscales, $second_payscales] as $payscales) {
        foreach ($payscales as $payscale) {
            foreach ($payscale->ranks->filter(function ($rank) {
                return $rank->is_dica == 1 && ($this->selectedDivisionId == 1 || !in_array($rank->id, [1, 2]));
            }) as $rank) {
                $allowed = $rank->divisionRanks->where('division_id', $this->selectedDivisionId)->sum('allowed_qty');
                $count = $rank->staffs->where('current_division_id', $this->selectedDivisionId)->count();
                $diff = $count-$allowed;

                if ($allowed || $count) {
                    $table->addRow();
                    $table->addCell(700)->addText(en2mm($index++),null, ['alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                    $table->addCell(5000)->addText($rank->name, null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                    $table->addCell(3000)->addText($allowed ? en2mm($allowed) : '-', null, ['indentation' => ['center' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                    $table->addCell(4000)->addText($count ? en2mm($count) : '-', null, ['indentation' => ['center' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                    $table->addCell(4000)->addText($diff ?$diff > 0? '(+)'.en2mm($diff):en2mm($diff) :'-', null, ['indentation' => ['center' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                    $table->addCell(2000)->addText('', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
                }

                $totalAllowed += $allowed;
                $totalStaff += $count;
            }
        }
    }

    // Totals Row
    $table->addRow();
    $table->addCell(700)->addText('', null, ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
    $table->addCell(5000)->addText('ပေါင်း', ['bold' => true], ['indentation' => ['left' => 100], 'alignment' => 'left', 'spaceBefore'=> 0,'spaceAfter'=>0]);
    $table->addCell(3000)->addText(en2mm($totalAllowed), ['bold' => true],['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
    $table->addCell(4000)->addText(en2mm($totalStaff), ['bold' => true],['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
    $table->addCell(4000)->addText(en2mm($totalStaff - $totalAllowed), ['bold' => true], ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);
    $table->addCell(2000)->addText('', null, ['indentation' => ['left' => 100], 'alignment' => 'center', 'spaceBefore'=> 0,'spaceAfter'=>0]);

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
