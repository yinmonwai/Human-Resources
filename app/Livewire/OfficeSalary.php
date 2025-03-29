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
    public $selectedComment;    

    public $office_salary_search,
    $office_salary_id;

    public $modal_title, $submit_button_text, $cancel_action, $submit_form;
    public $status, $payscales, $payscale,$salaries;

    public $ho, $payscale_id, $salary_date, $salary, $yangon, $npt, $mdy, $shan, $mon, $aya, $sagaing, $tanintharyi, $kayin, $bago, $magway, $kayar, $kachin, $rakhine, $chin;

    
    protected $rules = [
        'payscale_id'=> 'required|exists:payscales,id',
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
            'salary_date' => $this->salary_date,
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
        $this->salary_date = $salary->salary_date;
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
    }

    public function updateOfficeSalary()
    {
        $this->validate();
        $salary = ModalOffice::findOrFail($this->office_salary_id);
        $salary->update([
            'payscale_id' => $this->payscale_id,
            'salary_date' => $this->salary_date,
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
        $this->salary_date = $salary->salary_date;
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
        $this->view_modal = true;
    }

//     public function calculateTotalSalary()
// {
//     if($this->ho||
//     $this->yangon||
//     $this->npt||
//     $this->mdy||
//     $this->mon||
//     $this->shan||
//     $this->aya||
//     $this->sagaing||
//     $this->tanintharyi||
//     $this->kayin||
//     $this->bago||
//     $this->magway||
//     $this->kachin||
//     $this->kayar|| 
//     $this->chin||
//     $this->rakhine){
        
    
//     $totalAdditions = floatval($this->yangon ?? 0) 
//                    + floatval($this->npt ?? 0)
//                    + floatval($this->mdy ?? 0)
//                    + floatval($this->shan ?? 0)
//                    + floatval($this->mon ?? 0)
//                    + floatval($this->aya ?? 0)
//                    + floatval($this->sagaing ?? 0)
//                    + floatval($this->tanintharyi ?? 0)
//                    + floatval($this->kayin ?? 0)
//                    + floatval($this->bago ?? 0)
//                    + floatval($this->magway ?? 0)
//                    + floatval($this->kayar ?? 0)
//                    + floatval($this->rakhine ?? 0)
//                    + floatval($this->chin ?? 0)
//                    + floatval($this->ho ?? 0);

//     $this->total_salary = number_format($totalAdditions, 2, '.', '');
// }
// }

// public function updateHo(){
//     $this->calculateTotalSalary();
// }

// public function updateYangon(){
//     $this->calculateTotalSalary();
// }
// public function updateNpt(){
//     $this->calculateTotalSalary();
// }
// public function updateMdy(){
//     $this->calculateTotalSalary();
// }
// public function updateShan(){
//     $this->calculateTotalSalary();
// }
// public function updateMon(){
//     $this->calculateTotalSalary();
// }
// public function updateAya(){
//     $this->calculateTotalSalary();
// }
// public function updateSagaing(){
//     $this->calculateTotalSalary();
// }
// public function updateTanintharyi(){
//     $this->calculateTotalSalary();
// }
// public function updateKayin(){
//     $this->calculateTotalSalary();
// }
// public function updateBago(){
//     $this->calculateTotalSalary();
// }
// public function updatemagway(){
//     $this->calculateTotalSalary();
// }
// public function updatekayar(){
//     $this->calculateTotalSalary();
// }
// public function updateKachin(){
//     $this->calculateTotalSalary();
// }
// public function updateRakhine(){
//     $this->calculateTotalSalary();
// }
// public function updateChin(){
//     $this->calculateTotalSalary();
// }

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
            ]);
        } 
    
}
