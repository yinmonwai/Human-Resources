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
    public $country_filter = '';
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
    ->when($this->country_filter === 'local', function ($query) {
            $query->whereHas('staff_educations', function ($q) {
                $q->where('country_id', 28); // local
            });
        })
        ->when($this->country_filter === 'foreign', function ($query) {
            $query->whereHas('staff_educations', function ($q) {
                $q->where('country_id', '!=', 28); // foreign
            });
        })

    // Eager load relationships WITHOUT filters
    ->with([
        'current_rank',
        'staff_educations.country',
        'staff_educations.education',
    ])

    ->distinct()
    ->get();

    $educationGroup = EducationGroup::find($this->education_group_id);

    $group = $this->education_group_id ? $educationGroup->name : 'ဘွဲ့';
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
    $phpWord->addTitleStyle(2, ['bold' => true, 'size' => 13], ['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0, 'lineHeight' => 1.0]);
    $section->addTitle('ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန', 1);
    // $section->addTitle($group, 2);
    $section->addTitle($group.'ရရှိသူများစာရင်း', 2);
    $table = $section->addTable(['borderSize' => 8, 'cellMargin' => 4]);
    $table->addRow(50, ['tblHeader' => true]);
    $table->addCell(700)->addText('စဥ်', ['bold' => true],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0, 'lineHeight' => 1.0]);
    $table->addCell(4000)->addText('အမည်/ရာထူး', ['bold' => true],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0 , 'lineHeight' => 1.0]);
    $table->addCell(3500)->addText('ရရှိသောဘွဲ့', ['bold' => true],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0 , 'lineHeight' => 1.0]);
    $table->addCell(2000)->addText('ခုနှစ်', ['bold' => true],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0 , 'lineHeight' => 1.0]);
    $table->addCell(2000)->addText('နိုင်ငံ', ['bold' => true],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0 , 'lineHeight' => 1.0]);
    $table->addCell(1500)->addText('တက္ကသိုလ်/ကျောင်း', ['bold' => true],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0 , 'lineHeight' => 1.0]);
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
                $table->addCell(700, ['vMerge' => 'restart'])->addText(en2mm($serialNumber++), ['bold' => false],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0, 'lineHeight' => 1.0]);
                $table->addCell(3500, ['vMerge' => 'restart'])->addText(
                    $staff->name . "\n" . optional($staff->current_rank)->name,['bold' => false],
                    ['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0, 'lineHeight' => 1.0]
                );
            } else {
                $table->addCell(700, ['vMerge' => 'continue']);
                $table->addCell(3500, ['vMerge' => 'continue']);
            }

            // Date
            $schools = $staff->schools->where('education_type_id', '<', 11)->values(); // Reset keys

           
            // Education Info
            $education = $educations[$i] ?? null;
            $table->addCell(3500)->addText(optional($education?->education)->name ?? '', ['bold' => false],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0, 'lineHeight' => 1.0]);

             $schools = $schools[$i] ?? null;

            $toDate = optional($schools)->to_date ?? '';
            $table->addCell(2000)->addText(en2mm($toDate), ['bold' => false],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0, 'lineHeight' => 1.0]); 
            // $table->addCell(1500)->addText('');

            $table->addCell(2000)->addText(optional($education?->country)->name ?? '', ['bold' => false],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0, 'lineHeight' => 1.0]);

            $table->addCell(2000)->addText(optional($schools)->school_name ?? '', ['bold' => false],['alignment'=>'center','spaceBefore'=>0, 'spaceAfter'=>0, 'lineHeight' => 1.0]);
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
    $staffs = Staff::where('current_rank_id', '!=', 23)
        ->whereNull('retire_type_id')
        ->whereNull('retire_date')
        ->whereHas('staff_educations') // Must have at least one education

        // Filter by Education Group
        ->when($this->education_group_id, function ($query) {
            $query->whereHas('staff_educations.education', function ($q) {
                $q->where('education_group_id', $this->education_group_id);
            });
        })

        // Filter by Education Type
        ->when($this->education_type_id, function ($query) {
            $query->whereHas('staff_educations.education', function ($q) {
                $q->where('education_type_id', $this->education_type_id);
            });
        })

        // Filter by Specific Education
        ->when($this->education_id, function ($query) {
            $query->whereHas('staff_educations', function ($q) {
                $q->where('education_id', $this->education_id);
            });
        })

        // Filter by Country (local or foreign)
        ->when($this->country_filter === 'local', function ($query) {
            $query->whereHas('staff_educations', function ($q) {
                $q->where('country_id', 28); // local
            });
        })
        ->when($this->country_filter === 'foreign', function ($query) {
            $query->whereHas('staff_educations', function ($q) {
                $q->where('country_id', '!=', 28); // foreign
            });
        })

        ->with([
            'current_rank',
            'staff_educations.education',
            'staff_educations.country',
            'abroads.countries'
        ])
        ->distinct()
        ->get();
        $educationGroup = EducationGroup::find($this->education_group_id);
        $educationType = EducationType::find($this->education_type_id);
    return view('livewire.investment-companies.investment-companies13', [
        'staffs' => $staffs,
        'educationGroup' => $educationGroup,
        'educationType' => $educationType
    ]);
}


}
