<?php

namespace App\Livewire\InvestmentCompanies;

use App\Exports\PA13;
use App\Models\Education;
use App\Models\EducationGroup;
use App\Models\EducationType;
use App\Models\Staff;
use App\Models\StaffEducation;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class InvestmentCompanies13 extends Component
{
    public $education_id , $education_type_id , $education_group_id ;
    public $education_types , $education_groups , $educations;
    public function mount(){
    $this->education_types = EducationType::all();
    $this->education_groups = EducationGroup::all();
    $this->educations = Education::all();
    }
    public function go_pdf(){
        $staffs = Staff::get();
        $data = [
            'staffs' => $staffs,
        ];
        $pdf = PDF::loadView('pdf_reports.investment_companies_report_13', $data);
        return response()->streamDownload(function() use ($pdf) {
            echo $pdf->output();
        }, 'investment_companies_report_pdf_13.pdf');
    }
    public function go_excel()
    {
        return Excel::download(new PA13(
    ), 'PA13.xlsx');
    }
    public function go_word()
{
    $staffs = Staff::where('current_rank_id', '!=', 23)
    ->whereNull('retire_type_id')
    ->whereNull('retire_date')
    ->whereHas('staff_educations')

    // Independent filters
    ->when($this->education_group_id, fn($query) =>
        $query->whereHas('staff_educations.education', fn($q) =>
            $q->where('education_group_id', $this->education_group_id)
        )
    )
    ->when($this->education_type_id, fn($query) =>
        $query->whereHas('staff_educations.education', fn($q) =>
            $q->where('education_type_id', $this->education_type_id)
        )
    )
    ->when($this->education_id, fn($query) =>
        $query->whereHas('staff_educations', fn($q) =>
            $q->where('education_id', $this->education_id)
        )
    )

    // Eager load relationships WITHOUT filters
    ->with([
        'current_rank',
        'staff_educations.country',
        'staff_educations.education',
    ])

    ->distinct()
    ->get();

    $phpWord = new PhpWord();
    //
    $section = $phpWord->addSection([
        'orientation' => 'portrait',
        'pageSizeW'   => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(8.5), // Legal width in inches
        'pageSizeH'   => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(14),  // Legal height in inches
        'marginLeft'  => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.3),     // 1 inch
        'marginRight' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.3),   // 0.5 inch
        'marginTop'   => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),   // 0.5 inch
        'marginBottom'=> \PhpOffice\PhpWord\Shared\Converter::inchToTwip(0.5),   // 0.5 inch
    ]);
    $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 13], ['alignment' => 'center','spaceBefore' => 200]);
    $phpWord->addTitleStyle(2, ['bold' => true, 'size' => 13], ['alignment' => 'center']);
    $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန', 1);
    $section->addTitle('ဘွဲ့ရရှိသူများစာရင်း', 2);
    $table = $section->addTable(['borderSize' => 8, 'cellMargin' => 4]);
    $table->addRow(50, ['tblHeader' => true]);
    $table->addCell(700)->addText('စဥ်', ['bold' => true],['alignment'=>'center','spaceBefore'=>100]);
    $table->addCell(3500)->addText('အမည်/ရာထူး', ['bold' => true],['alignment'=>'center','spaceBefore'=>100]);
    $table->addCell(3500)->addText('ရရှိသောဘွဲ့', ['bold' => true],['alignment'=>'center','spaceBefore'=>100]);
    $table->addCell(2000)->addText('ခုနှစ်', ['bold' => true],['alignment'=>'center','spaceBefore'=>100]);
    $table->addCell(2000)->addText('နိုင်ငံ', ['bold' => true],['alignment'=>'center','spaceBefore'=>100]);
    $table->addCell(1500)->addText('တက္ကသိုလ်/ကျောင်း', ['bold' => true],['alignment'=>'center','spaceBefore'=>100]);
    $serialNumber = 1;


    foreach ($staffs as $staff) {
    $educations = $staff->staff_educations;
    $schools = $staff->schools->where('education_type_id', '<', 11)->values(); // Reset keys

    $eduCount = $educations->count();
    $schoolCount = $schools->count();
    $maxRows = max($eduCount, $schoolCount);

    if ($maxRows === 0) {
        $table->addRow();
        $table->addCell(700)->addText(en2mm($serialNumber++));
        $table->addCell(3500)->addText($staff->name . "\n" . optional($staff->current_rank)->name);
        $table->addCell(3500)->addText('-');
        $table->addCell(2000)->addText('-');
        $table->addCell(2000)->addText('-');
        $table->addCell(2000)->addText('-');
        $table->addCell(1500)->addText('');
    } else {
        for ($i = 0; $i < $maxRows; $i++) {
            $table->addRow();

            // Merge Serial and Name columns
            if ($i === 0) {
                $table->addCell(700, ['vMerge' => 'restart'])->addText(en2mm($serialNumber++), ['alignment' => 'center']);
                $table->addCell(3500, ['vMerge' => 'restart'])->addText(
                    $staff->name . "\n" . optional($staff->current_rank)->name,
                    ['alignment' => 'center']
                );
            } else {
                $table->addCell(700, ['vMerge' => 'continue']);
                $table->addCell(3500, ['vMerge' => 'continue']);
            }

            // Date
            $schools = $staff->schools->where('education_type_id', '<', 11)->values(); // Reset keys

           
            // Education Info
            $education = $educations[$i] ?? null;
            $table->addCell(3500)->addText(optional($education?->education)->name ?? '', ['alignment' => 'center']);

             $schools = $schools[$i] ?? null;

            $toDate = optional($schools)->to_date ?? '';
            $table->addCell(2000)->addText(en2mm($toDate), ['alignment' => 'center']); 
            // $table->addCell(1500)->addText('');

            $table->addCell(2000)->addText(optional($education?->country)->name ?? '', ['alignment' => 'center']);

            $table->addCell(2000)->addText(optional($schools)->school_name ?? '', ['alignment' => 'center']);
        }
    }
}


    $writer = IOFactory::createWriter($phpWord, 'Word2007');
    return response()->streamDownload(function() use ($writer) {
        $writer->save('php://output');
    }, 'investment_companies_report_13.docx');
}
public function render()
{


    // $staffs = Staff::where('current_rank_id', '!=', 23)
    //     ->whereNull('retire_type_id')
    //     ->whereNull('retire_date')
    //     ->whereHas('staff_educations')
    //     ->when($this->education_group_id, fn($query) =>
    //         $query->whereHas('staff_educations.education', fn($q) =>
    //             $q->where('education_group_id', $this->education_group_id)
    //         )
    //     )
    //     ->when($this->education_type_id, fn($query) =>
    //         $query->whereHas('staff_educations.education', fn($q) =>
    //             $q->where('education_type_id', $this->education_type_id)
    //         )
    //     )
    //     ->when($this->education_id, function($query) {

    //         $currentSelectedEducation = Education::find($this->education_id);
    //         $this->education_group_id  = $currentSelectedEducation->education_group_id;
    //         $this->education_type_id = $currentSelectedEducation->education_type_id ;

    //       return   $query->whereHas('staff_educations', fn($q) =>
    //         $q->where('education_id', $this->education_id)
    //     );
    //     }


    //     )
    //     ->with([
    //         'current_rank',
    //         'staff_educations.education',
    //         'abroads.countries'
    //     ])
    //     ->distinct()
    //     ->get();
    $staffs = Staff::where('current_rank_id', '!=', 23)
    ->whereNull('retire_type_id')
    ->whereNull('retire_date')
    ->whereHas('staff_educations')

    ->when($this->education_group_id, fn($query) =>
        $query->whereHas('staff_educations.education', fn($q) =>
            $q->where('education_group_id', $this->education_group_id)
        )
    )

    ->when($this->education_type_id, fn($query) =>
        $query->whereHas('staff_educations.education', fn($q) =>
            $q->where('education_type_id', $this->education_type_id)
        )
    )

    ->when($this->education_id, fn($query) =>
        $query->whereHas('staff_educations', fn($q) =>
            $q->where('education_id', $this->education_id)
        )
    )

    ->with([
        'current_rank',
        'staff_educations.education',
        'abroads.countries'
    ])
    ->distinct()
    ->get();

    // $staff_ids = StaffEducation::with([
    //     'education',
    //     'staff'
    // ])
    // ->whereHas('staff')
    // ->whereHas('education', function($query) {
    //     $query->where('education_group_id', 1);
    // })
    // ->pluck('staff_id')
    // ->unique()
    // ->toArray();

    // dd($staff_ids);
    return view('livewire.investment-companies.investment-companies13', [
        'staffs' => $staffs,
    ]);
}


}
