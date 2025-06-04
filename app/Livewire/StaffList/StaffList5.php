<?php

namespace App\Livewire\StaffList;
use App\Models\Division;
use App\Models\Rank;
use App\Models\Staff;
use Livewire\Component;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use Carbon\Carbon;

class StaffList5 extends Component
{
    public $divisions, $selectedDivisionId;
    public function go_pdf()
    {
        $first_ranks = Rank::where('staff_type_id', 1)->withCount('staffs')->get();
        $second_ranks = Rank::where('staff_type_id', 2)->withCount('staffs')->get();
        $first_second_ranks = Rank::whereIn('staff_type_id', [1, 2])
            ->withCount('staffs')
            ->get();
        $third_ranks = Rank::where('staff_type_id', 3)->withCount('staffs')->get();
        $all_ranks = Rank::withCount('staffs')->get();
        $data = [
            'first_ranks' => $first_ranks,
            'second_ranks' => $second_ranks,
            'first_second_ranks' => $first_second_ranks,
            'third_ranks' => $third_ranks,
            'all_ranks' => $all_ranks,
        ];
        $pdf = PDF::loadView('pdf_reports.staff_list_report_5', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'staff_list_pdf_5.pdf');
    }

    public function go_word()
    {
        $first_ranks = Rank::where('staff_type_id', 1)->where('is_dica', 1)->get();
        $second_ranks = Rank::where('staff_type_id', 2)->where('is_dica',1)->get();
        $first_second_ranks = Rank::whereIn('staff_type_id', [1, 2,3])->where('is_dica',1)->get();
        $third_ranks = Rank::where('staff_type_id', 3)->withCount('staffs')->get();
        $phpWord = new PhpWord();
        $section = $phpWord->addSection([
            'orientation' => 'portrait',
            'marginLeft' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.6),
            'marginRight' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),
            'marginTop' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.51),
            'marginBottom' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),
        ]);

        $phpWord->addTitleStyle(2, ['bold' => true, 'size' => 13], ['alignment' => 'center', 'lineHeight' => 1]);
        $phpWord->addTitleStyle(3, ['bold' => false, 'font' => 'Pyidaungsu Number', 'size' => 13], ['alignment' => 'right', 'indentation' => ['left' => 960, 'right' => 143]]);
        $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန', 2);
        $division = getDivisionBy($this->selectedDivisionId);
        $section->addTitle($division ? $division->name : 'Unknown Division', 2);
        $section->addTitle('ကျားမအင်အားစာရင်း', 2);

        $section->addTitle(formatDMYmm(Carbon::now()), 3);

        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 5,
        ]);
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
        // Table headers
        $table->addRow(50, ['tblHeader' => true]);
        $table->addCell(700)->addText('စဥ်',['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 50]);
        $table->addCell(3000)->addText('ရာထူးအမည်',['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 50]);
        $table->addCell(2000)->addText('ကျား',['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 50]);
        $table->addCell(2000)->addText('မ',['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 50]);
        $table->addCell(2000)->addText('စုစုပေါင်း',['bold' => true, 'size' => 13],['alignment' => 'center', 'spaceBefore'=> 50]);
        $count = 1;
        foreach ($first_ranks as $index => $rank) {
            $male = $rank->staffs->where('current_division_id', $this->selectedDivisionId)->where('gender_id', 1)->whereNull('retire_type_id')->count();
            $female = $rank->staffs->where('current_division_id', $this->selectedDivisionId)->where('gender_id', 2)->whereNull('retire_type_id')->count();
            $total = $male + $female;

            $includefirstRank = false;
            if ($this->selectedDivisionId == 1) {
                $includefirstRank = true;
            } elseif ($rank->staffs->whereNull('retire_type_id')->whereNotIn('current_rank_id', [1, 2])->isNotEmpty()) {
                $includefirstRank = true;
            }

            if ($includefirstRank) {
                $table->addRow();
                $table->addCell(700)->addText(en2mm($count++),null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
                $table->addCell(3000)->addText($rank->name, null, [
                    'indentation' => ['left' => 100],
                    'alignment' => 'left',
                    'spaceBefore' => 0,
                    'spaceAfter'=>0,
                ]);
                $table->addCell(2000)->addText($male ? en2mm($male) : '-', null, [
                    'alignment' => 'center',
                    'spaceBefore' => 0,
                    'spaceAfter'=>0,
                ]);
                $table->addCell(2000)->addText($female ? en2mm($female) : '-', null, [
                    'alignment' => 'center',
                    'spaceBefore' => 0,
                    'spaceAfter'=>0,
                ]);
                $table->addCell(2000)->addText($total ? en2mm($total) : '-', null, [
                    'alignment' => 'center',
                    'spaceBefore' => 0,
                    'spaceAfter'=>0,
                ]);
            }
        }
        $OfficerMaleStaff = $first_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $this->selectedDivisionId)->where('gender_id', 1)->whereNull('retire_type_id')->count());
        $OfficerFemaleStaff = $first_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $this->selectedDivisionId)->where('gender_id', 2)->whereNull('retire_type_id')->count());
        $OfficerMaleFemaleStaff =$first_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $this->selectedDivisionId)->whereIn('gender_id', [1, 2])->whereNull('retire_type_id')->count()); 

       $table->addRow();
        $table->addCell(700)->addText('',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(3500)->addText('စုစုပေါင်း အရာထမ်း',['bold'=>true],$pStyle_1);
        $table->addCell(1500)->addText($OfficerMaleStaff ? en2mm($OfficerMaleStaff):'-',['bold'=>true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(1500)->addText($OfficerFemaleStaff ? en2mm($OfficerFemaleStaff):'-',['bold'=>true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(2000)->addText($OfficerMaleFemaleStaff ? en2mm($OfficerMaleFemaleStaff):'-',['bold'=>true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);


        $index = 1;
        foreach ($second_ranks as  $rank) {
            $male = $rank->staffs->where('current_division_id', $this->selectedDivisionId)->where('gender_id', 1)->whereNull('retire_type_id')->count();
            $female = $rank->staffs->where('current_division_id', $this->selectedDivisionId)->where('gender_id', 2)->whereNull('retire_type_id')->count();
            $total = $male + $female;

            $includesecondRank = false;
            if ($this->selectedDivisionId == 1) {
                $includesecondRank = true;
            } elseif ($rank->staffs->whereNull('retire_type_id')->whereNotIn('current_rank_id', [1, 2])->isNotEmpty()) {
                $includesecondRank = true;
            }

            if ($includesecondRank) {
                $table->addRow();
                $table->addCell(700)->addText(en2mm($index++), null, [
                    'alignment' => 'center',
                    'spaceBefore' => 0,
                    'spaceAfter'=>0,
                ]);
                $table->addCell(3000)->addText($rank->name, null, [
                    'indentation' => ['left' => 100],
                    'alignment' => 'left',
                    'spaceBefore' => 0,
                    'spaceAfter'=>0,
                ]);
                $table->addCell(2000)->addText($male ? en2mm($male) : '-', null, [
                    'alignment' => 'center',
                    'spaceBefore' => 0,
                    'spaceAfter'=>0,
                ]);
                $table->addCell(2000)->addText($female ? en2mm($female) : '-', null, [
                    'alignment' => 'center',
                    'spaceBefore' => 0,
                    'spaceAfter'=>0,
                ]);
                $table->addCell(2000)->addText($total ? en2mm($total) : '-', null, [
                    'alignment' => 'center',
                    'spaceBefore' => 0,
                    'spaceAfter'=>0,
                ]);
            }
        }
         $EmployeeMaleStaff = $second_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $this->selectedDivisionId)->where('gender_id', 1)->whereNull('retire_type_id')->count());
        $EmployeeFemaleStaff = $second_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $this->selectedDivisionId)->where('gender_id', 2)->whereNull('retire_type_id')->count());
        $EmployeeMaleFemaleStaff =$second_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $this->selectedDivisionId)->whereIn('gender_id', [1, 2])->whereNull('retire_type_id')->count()); 
        
        $table->addRow();
        $table->addCell(700)->addText('',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(3500)->addText('စုစုပေါင်း အမှုထမ်း',['bold'=>true],$pStyle_1);
        $table->addCell(1500)->addText($EmployeeMaleStaff ? en2mm($EmployeeMaleStaff):'-', ['bold'=>true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(1500)->addText($EmployeeFemaleStaff ? en2mm($EmployeeFemaleStaff): '-', ['bold'=>true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(2000)->addText( $EmployeeMaleFemaleStaff ? en2mm($EmployeeMaleFemaleStaff):'-' ,['bold'=>true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
         
        $male = $third_ranks->sum(
                            fn($rank) => $rank->staffs
                                ->where('current_division_id', $this->selectedDivisionId)
                                ->where('gender_id', 1)
                                ->whereNull('retire_type_id')
                                ->count(),
                        );
                        $female = $third_ranks->sum(
                            fn($rank) => $rank->staffs
                                ->where('current_division_id', $this->selectedDivisionId)
                                ->where('gender_id', 2)
                                ->whereNull('retire_type_id')
                                ->count(),
                        );
                        $Labourtotal = $male + $female;
                        if($Labourtotal>0){
        $table->addRow();
        $table->addCell(700)->addText('၁',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(3500)->addText('နေ့စား', null,$pStyle_1);
        $table->addCell(1500)->addText($male ? en2mm($male) :'-', null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(1500)->addText($female ? en2mm($female):'-', null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(2000)->addText($Labourtotal ? en2mm($Labourtotal) :'-', null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        }
        $table->addRow();
        $table->addCell(700)->addText('၂',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(3000)->addText('လုပ်အားပေး',null,$pStyle_1);
        $table->addCell(2000)->addText('-', null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(2000)->addText('-', null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(2000)->addText('-', null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
         $male = $first_second_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $this->selectedDivisionId)->where('gender_id', 1)->whereNull('retire_type_id')->count(),);
        $female = $first_second_ranks->sum(fn($rank) => $rank->staffs->where('current_division_id', $this->selectedDivisionId)->where('gender_id', 2)->whereNull('retire_type_id')->count(),);
        $total = $male + $female;
        if ($total > 0){
        $table->addRow();
        $table->addCell(700)->addText('',null,['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(3000)->addText('စုစုပေါင်း ဝန်ထမ်းဦးရေ',['bold'=>true],$pStyle_1);
        $table->addCell(2000)->addText($male ? en2mm($male) : '-',['bold'=>true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(2000)->addText($female ? en2mm($female):'-',['bold'=>true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        $table->addCell(2000)->addText($total ? en2mm($total):'-',['bold'=>true],['alignment'=>'center','spaceBefore'=> 0,'spaceAfter'=>0]);
        }
        $fileName = 'staff_list.docx';
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');

        return response()->stream(
            function () use ($objWriter) {
                $objWriter->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ],
        );
    }
    public function render()
    {
        $first_ranks = Rank::where('staff_type_id', 1)->where('is_dica', 1)->get();
        $second_ranks = Rank::where('staff_type_id', 2)->where('is_dica', 1)->get();

        $first_second_ranks = Rank::whereIn('staff_type_id', [1, 2, 3])
            ->where('is_dica', 1)
            ->get();
        $third_ranks = Rank::where('staff_type_id', 3)->where('is_dica', 1)->get();
        $all_ranks = Rank::withCount('staffs')->get();
        return view('livewire.staff-list.staff-list5', [
            'first_ranks' => $first_ranks,
            'second_ranks' => $second_ranks,
            'first_second_ranks' => $first_second_ranks,
            'third_ranks' => $third_ranks,
            'all_ranks' => $all_ranks,
        ]);
    }
    public function mount()
    {
        $this->divisions = Division::all();
        $this->selectedDivisionId = getFirstOf('Division')->id;
    }
}
