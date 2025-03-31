<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Payscale;
use Livewire\WithPagination;
use App\Models\OfficeSalary as ModalOffice;
use Livewire\Attributes\On;

class OfficeSalary extends Component
{
    use WithPagination;
    public $confirm_delete = false;
    public $confirm_edit = false;
    public $view_modal = false;
    public $confirm_add = false;
    public $open_staff_report = false;
    public $message = null;
    public $selectedComment,$payscale_id, $salary_date;    

    public $office_salary_search,
    $office_salary_id;

    public $total_salary=0;
    public $modal_title, $submit_button_text, $cancel_action, $submit_form;
    public $status, $payscales, $payscale,$salaries;

    public $ho = null;
    public $yangon = null;
    public $npt = null;
    public $mdy = null;
    public $shan = null;
    public $mon = null;
    public $aya = null;
    public $sagaing = null;
    public $tanintharyi = null;
    public $kayin = null;
    public $bago = null;
    public $magway = null;
    public $kayar = null;
    public $kachin = null;
    public $rakhine = null;
    public $chin = null;

    
    protected $rules = [
        'payscale_id'=> 'required|exists:payscales,id',
        'salary_date' => 'required',
    ];
    public function add_new()
    {
        
        $this->resetValidation();
        $this->reset([
            'payscale_id',
            'salary_date',
            'yangon',
            'npt',
            'mdy',
            'shan',
            'mon',
            'aya',
            'sagaing',
            'tanintharyi',
            'kayin',
            'bago',
            'magway',
            'kayar',
            'kachin',
            'rakhine',
            'chin',
            'ho'
        ]);
        $this->confirm_add = true;
        $this->confirm_edit = false;
        $this->views_modal = false;
    }

    public function submitForm()
    {
        if ($this->confirm_add) {
            $this->createOfficeSalary();
        } else {
            $this->updateOfficeSalary();
        }
    }

    public function createOfficeSalary()
    {
        $this->validate();
        ModalOffice::create([
            'payscale_id' => $this->payscale_id,
            'salary_date' => $this->salary_date . '-01',
            'yangon' => $this->yangon,
            'npt' => $this->npt,
            'mdy' => $this->mdy,
            'shan' => $this->shan,
            'mon' => $this->mon,
            'aya' => $this->aya,
            'sagaing' => $this->sagaing,
            'tanintharyi' => $this->tanintharyi,
            'kayin' => $this->kayin,
            'bago' => $this->bago,
            'magway' => $this->magway,
            'kayar' => $this->kayar,
            'kachin' => $this->kachin,
            'rakhine' => $this->rakhine,
            'chin' => $this->chin,
            'ho'=>$this->ho

        ]);
        $this->message = 'Created successfully.';
        $this->close_modal();
    }

    public function close_modal()
    {
        $this->resetValidation();
        $this->reset([
            'payscale_id',
            'salary_date',
            'yangon',
            'npt',
            'mdy',
            'shan',
            'mon',
            'aya',
            'sagaing',
            'tanintharyi',
            'kayin',
            'bago',
            'magway',
            'kayar',
            'kachin',
            'rakhine',
            'chin',
            'ho'
        ]);
       
        $this->confirm_edit = false;
        $this->confirm_add = false;
        $this->view_modal = false;
    }
   
    public function delete_confirm($id)
    {
        $this->office_salary_id = $id;
        $this->confirm_delete = true;
    }


    public function delete($id)
    {
        ModalOffice::findOrFail($id)->delete();
        $this->confirm_delete = false;
    }

    #[On('render_officesalary')]
    public function render_officesalary()
    {
        $this->render();
    }
    public function edit_modal($id)
    {
        $this->resetValidation();
        $this->confirm_add = false;
        $this->confirm_edit = true;
        $this->office_salary_id = $id;
        $salary = ModalOffice::findOrFail($id);
        $this->payscale_id = $salary->payscale_id;
        // $this->salary_date = $salary->salary_date . '-01';
        $this->salary_date = date('Y-m', strtotime($salary->salary_date));
        $this->yangon = $salary->yangon;
        $this->npt = $salary->npt;
        $this->mdy = $salary->mdy;
        $this->shan = $salary->shan;
        $this->mon = $salary->mon;
        $this->aya = $salary->aya;
        $this->sagaing = $salary->sagaing;
        $this->tanintharyi = $salary->tanintharyi;
        $this->kayin = $salary->kayin;
        $this->bago = $salary->bago;
        $this->magway = $salary->magway;
        $this->kayar = $salary->kayar;
        $this->kachin = $salary->kachin;
        $this->rakhine = $salary->rakhine;
        $this->chin = $salary->chin;
        $this->ho = $salary->ho;
        $this->calculateTotalSalary();
    }

    public function updateOfficeSalary()
    {
        $this->validate();
        $salary = ModalOffice::findOrFail($this->office_salary_id);
        $salary->update([
            'payscale_id' => $this->payscale_id,
            'salary_date' => $this->salary_date . '-01',
            'yangon' => $this->yangon,
            'npt' => $this->npt,
            'mdy' => $this->mdy,
            'shan' => $this->shan,
            'mon' => $this->mon,
            'aya' => $this->aya,
            'sagaing' => $this->sagaing,
            'tanintharyi' => $this->tanintharyi,
            'kayin' => $this->kayin,
            'bago' => $this->bago,
            'magway' => $this->magway,
            'kayar' => $this->kayar,
            'kachin' => $this->kachin,
            'rakhine' => $this->rakhine,
            'chin' => $this->chin,
            'ho' => $this->ho,
        ]);
        
        $this->message = 'Updated successfully.';
        $this->close_modal();
    }

    public function views_modal($id)
    {
        
        $this->resetValidation();
        $this->confirm_add = false;
        $this->confirm_edit = false;
        $this->office_salary_id = $id;
        $salary = ModalOffice::findOrFail($id);
        $this->payscale_id = $salary->payscale_id;
        $this->salary_date = date('Y-m', strtotime($salary->salary_date));
        $this->yangon = $salary->yangon;
        $this->npt = $salary->npt;
        $this->mdy = $salary->mdy;
        $this->shan = $salary->shan;
        $this->mon = $salary->mon;
        $this->aya = $salary->aya;
        $this->sagaing = $salary->sagaing;
        $this->tanintharyi = $salary->tanintharyi;
        $this->kayin = $salary->kayin;
        $this->bago = $salary->bago;
        $this->magway = $salary->magway;
        $this->kayar = $salary->kayar;
        $this->kachin = $salary->kachin;
        $this->rakhine = $salary->rakhine;
        $this->chin = $salary->chin;
        $this->ho = $salary->ho;
        $this->calculateTotalSalary();
        $this->view_modal = true;
        $this->confirm_edit = false;
        $this->confirm_add = false;
    }

    public function calculateTotalSalary()
{
    $totalAdditions = floatval($this->yangon ?? null) 
                   + floatval($this->npt ?? null)
                   + floatval($this->mdy ?? null)
                   + floatval($this->shan ?? null)
                   + floatval($this->mon ?? null)
                   + floatval($this->aya ?? null)
                   + floatval($this->sagaing ?? null)
                   + floatval($this->tanintharyi ?? null)
                   + floatval($this->kayin ?? null)
                   + floatval($this->bago ?? null)
                   + floatval($this->magway ?? null)
                   + floatval($this->kayar ?? null)
                   + floatval($this->rakhine ?? null)
                   + floatval($this->chin ?? null)
                   + floatval($this->ho ?? null);

    $this->total_salary = number_format($totalAdditions, 3, '.', '');

}
public function updated($propertyName)
{
    if (in_array($propertyName, [
        'ho', 'yangon', 'npt', 'mdy', 'shan', 'mon', 'aya', 
        'sagaing', 'tanintharyi', 'kayin', 'bago', 'magway', 
        'kayar', 'kachin', 'rakhine', 'chin'
    ])) {
        $this->calculateTotalSalary();
    }
}

// public function salaryMonth(){
//     return 
//     $salaryMonth = ModalOffice::whereYear('salary_date', \Carbon\Carbon::parse($this->salary_date)->year)
//     ->whereMonth('salary_date', \Carbon\Carbon::parse($this->salary_date)->month)
//     ->get();
// }
// public $salaryMonth;
    public function mount()
    {
        $this->payscales = Payscale::all();
        $this->payscale_id = null;
        }
        public function render()
        {
            $this->modal_title = $this->confirm_add ? 'လစာသိမ်းရန်' : 'လစာပြင်ရန်';
            $this->submit_button_text = $this->confirm_add ? 'သိမ်းရန်' : 'သိမ်းရန်';
            $this->cancel_action = 'close_modal';
            $this->submit_form = 'submitForm';
            $officeSearch = '%' . $this->office_salary_search . '%';
            $officeQuery = ModalOffice::query();
            
           
            if ($this->office_salary_search) {
                $this->resetPage();
                $officeQuery->where('ho', 'LIKE', $officeSearch);
            } 
            $office_salary = $officeQuery->paginate(10); 
            
            return view('livewire.office-salary', [
                'office_salary' => $office_salary, 
                'payscale_id' => $this->payscales,
                'total_salary' => $this->total_salary,
            ]);
        } 
    
}
