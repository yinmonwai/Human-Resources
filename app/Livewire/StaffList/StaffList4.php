<?php

namespace App\Livewire\StaffList;
use App\Exports\SSL03;
use App\Models\Rank;
use App\Models\Staff;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;

class StaffList4 extends Component
{
    use WithPagination;
    public $ranks;
    public $posting;
    public $selectedRankId;
    public function mount()
    {
        $this->ranks = (new Rank())->isDicaAll();
    }
    public function go_pdf()
    {
        $staffs = Staff::with('postings', 'currentRank')->get();
        $data = ['staffs' => $staffs];
        $pdf = PDF::loadView('pdf_reports.staff_list_report_4', $data);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'staff_list_report_pdf_4.pdf');
    }
    public function go_excel()
    {
        return Excel::download(new SSL03(), 'SSL03.xlsx');
    }
    public function go_word()
    {
        $staffs = Staff::with(['postings.department', 'postings.division', 'currentRank'])
            ->when($this->selectedRankId, function ($query) {
                $query->where('current_rank_id', $this->selectedRankId);
            })
            ->get();

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontSize(12);
        $pStyle_7=array('align' => 'center', 'spaceAfter' => 0, 'spaceBefore' => 0);
        // $pStyle_8=array('align' => 'left', 'spaceAfter' => 0, 'spaceBefore' => 0);
        $pStyle_8 = ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::START,
    'spaceAfter' => 0,
    'spaceBefore' => 0,
    'indentation' => ['left' => 100], // Indentation in twips (1/20 of a point)
];

        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'pageSizeW' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(11.69), // A4 Landscape width (11.69 inches)
            'pageSizeH' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(8.27), // A4 Landscape height (8.27 inches)
            'marginLeft' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5), // 0.5 inch
            'marginRight' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.51), // 0.51 inch
            'marginTop' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.23), // 0.23 inch
            'marginBottom' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5), // 0.5 inch
        ]);

        $section->addText('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန', ['bold' => true, 'size' => 12], ['align' => 'center']);
        if (!is_null($this->selectedRankId)) {
            $rankName = getRankById($this->selectedRankId)->name;

            $section->addText($rankName, ['bold' => true, 'size' => 12], ['align' => 'center']);
        } else {
            $section->addText('ဝန်ထမ်းများစာရင်း', ['bold' => true, 'size' => 12], ['align' => 'center']);
        }
        $pStyle_right = ['align' => 'right'];
        $tableStyle = [
            'alignment' => Jc::END,
        ];

        $section->addText('ရက်စွဲ ' . mmDateFormatYearMonthDay(\Carbon\Carbon::now()->year, \Carbon\Carbon::now()->month, en2mm(\Carbon\Carbon::now()->day)), [], ['alignment' => 'right']);

        $table = $section->addTable(['borderSize' => 8, 'cellMargin' => 4]);
        $table->addRow(50, ['tblHeader' => true]); // Set
        $table->addCell(1000)->addText('စဥ်', ['bold' => true, 'size' => 12], ['align' => 'center']);
        $table->addCell(4000)->addText('အမည်/ရာထူး', ['bold' => true],$pStyle_7);
        $table->addCell(3000)->addText('မူလဌာန', ['bold' => true],$pStyle_7);
        $table->addCell(2500)->addText("ခုနှစ်\nမှ-ထိ", ['bold' => true],$pStyle_7);
        $table->addCell(4000)->addText('ပြောင်းရွေ့ဌာန', ['bold' => true],$pStyle_7);
        $table->addCell(2500)->addText("ခုနှစ်\nမှ-ထိ", ['bold' => true],$pStyle_7);
        $table->addCell(2500)->addText("လက်ရှိဌာန\nရောက်ရှိရက်စွဲ", ['bold' => true],$pStyle_7);
        $table->addCell(1500)->addText('မှတ်ချက်', ['bold' => true],$pStyle_7);

        foreach ($staffs as $index => $staff) {
            $table->addRow(50);
            $table->addCell(1000)->addText(en2mm($index + 1),null,$pStyle_7);
            $table->addCell(4000)->addText($staff->name . " \n " . ($staff->currentRank?->name ?? ''), null,$pStyle_8);

            $table->addCell(3000)->addText($staff->working_departments->first()?->department_name ?? '',null,$pStyle_8);
            $fromToText = ' ';
            if ($staff->working_departments->isNotEmpty()) {
                $firstWorkingDepartment = $staff->working_departments->first();
                $from = formatDMYmm($firstWorkingDepartment->from_date);
                $to = formatDMYmm($firstWorkingDepartment->to_date);
                $fromToText = $from . 'မှ'."\n". $to . ' ထိ';
            }
            $table->addCell(2500)->addText($fromToText,null,$pStyle_8);
            $departments = $staff->working_departments;
            $count = $departments->count();
            $middleDepartmentsText = '';

            if ($count > 2) {
                $middleDepartments = $departments->slice(1, $count - 2);
                foreach ($middleDepartments as $index => $middlePost) {
                    $middleDepartmentsText .= $middlePost->department_name ?? '';
                    if ($index < $middleDepartments->count() - 1) {
                        $middleDepartmentsText .= "\n";
                    }
                }
            } else {
                $middleDepartmentsText = '';
            }
            $table->addCell(4000)->addText($middleDepartmentsText, null,$pStyle_8);
            $latestDepartment = $staff->working_departments->sortByDesc('from_date')->first();
            $departments = $staff->working_departments;
            $count = $departments->count();
            $oldPostsText = '';

            if ($count > 2) {
                $oldPosts = $departments->slice(1, $count - 2);
                foreach ($oldPosts as $oldPost) {
                    $from = $oldPost->from_date ? formatDMYmm($oldPost->from_date) : '';
                    $to = $oldPost->to_date ? formatDMYmm($oldPost->to_date) : '';
                    $oldPostsText .= $from . ' မှ' . "\n" . $to . ' ထိ' . "\n";
                }
            } else {
                $oldPostsText = '-';
            }

            $table->addCell(2500)->addText($oldPostsText,null,$pStyle_8);

            $latestDepartment = $staff->working_departments->sortByDesc('from_date')->first();

            $table->addCell(2500)->addText(($latestDepartment->department_name ?? ''). "\n" . formatDMYmm($latestDepartment?->from_date), null,$pStyle_8);
            $table->addCell(1500)->addText('', null,$pStyle_8);
        }

        $fileName = 'staff_list_report_4.docx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $phpWord->save($tempFile, 'Word2007');

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function render()
    {
        $staffs = Staff::when($this->selectedRankId, function ($q) {
            return $q->where('current_rank_id', $this->selectedRankId);
        })->paginate(20);
        $currentPage = $staffs->currentPage();
        $perPage = $staffs->perPage();
        $start = ($currentPage - 1) * $perPage + 1;
        return view('livewire.staff-list.staff-list4', [
            'staffs' => $staffs,
            'start' => $start,
        ]);
    }
}
