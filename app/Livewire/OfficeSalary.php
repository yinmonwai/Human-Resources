<?php

namespace App\Livewire;
use App\Models\OfficeSalary as ModalOffice;
use App\Models\Payscale;
use Livewire\Component;
use Livewire\WithPagination;

class OfficeSalary extends Component
{
    use WithPagination;
    public $confirm_delete = false;
    public $confirm_edit = false;

    public $confirm_add, $view_modal = false;
    public $open_staff_report = false;
    public $message = null;
    public $selectedComment;
    public $office_salary;

    public $office_salary__search,
    $office_salary_id = 0;

    public $modal_title, $submit_button_text, $cancel_action, $submit_form;
    public $status, $payscales, $payscale;

    public $ygn, $payscale_id, $salary_date, $salary, $yangon, $npt, $mdy, $shan, $mon, $aya, $sagaing, $tanintaryi, $kayin, $bago, $magway, $kayar, $kachin, $rakhine, $chin;

    protected $rules = [
        'payscale_id'=> 'required',
    ];
    public function add_new()
    {
        $this->resetValidation();
        $this->reset([
            'ygn',
            'payscale_id',
            'salary_date',
            'salary',
            'yangon',
            'npt',
            'mdy',
            'shan',
            'mon',
            'aya',
            'sagaing',
            'tanintaryi',
            'kayin',
            'bago',
            'magway',
            'kayar',
            'kachin',
            'rakhine',
            'chin'
        ]);
        $this->confirm_add = true;
        $this->confirm_edit = false;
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
            'ygn' => $this->ygn,
            'payscale_id' => $this->payscales,
            'salary_date' => $this->salary_date,
            'salary' => $this->salary,
            'yangon' => $this->yangon,
            'npt' => $this->npt,
            'mdy' => $this->mdy,
            'shan' => $this->shan,
            'mon' => $this->mon,
            'aya' => $this->aya,
            'sagaing' => $this->sagaing,
            'tanintaryi' => $this->tanintaryi,
            'kayin' => $this->kayin,
            'bago' => $this->bago,
            'magway' => $this->magway,
            'kayar' => $this->kayar,
            'kachin' => $this->kachin,
            'rakhine' => $this->rakhine,
            'chin' => $this->chin,

        ]);
        $this->message = 'Created successfully.';
        $this->close_modal();
    }

    public function close_modal()
    {
        $this->resetValidation();
        $this->reset([
            'ygn',
            'payscale_id',
            'salary_date',
            'salary',
            'yangon',
            'npt',
            'mdy',
            'shan',
            'mon',
            'aya',
            'sagaing',
            'tanintaryi',
            'kayin',
            'bago',
            'magway',
            'kayar',
            'kachin',
            'rakhine',
            'chin'
        ]);
        $this->confirm_edit = false;
        $this->confirm_add = false;
        $this->view_modal = false;
    }
    public function delete_confirm($id)
    {
        $this->salary_id = $id;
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
        $this->salary_id = $id;
        $salary = ModalOffice::findOrFail($id);
        $this->ygn = $salary->ygn;
        $this->payscale_id = $salary->payscales;
        $this->salary_date = $salary->salary_date;
        $this->salary = $salary->salary;
        $this->yangon = $salary->yangon;
        $this->npt = $salary->npt;
        $this->mdy = $salary->mdy;
        $this->shan = $salary->shan;
        $this->mon = $salary->mon;
        $this->aya = $salary->aya;
        $this->sagaing = $salary->sagaing;
        $this->tanintaryi = $salary->tanintaryi;
        $this->kayin = $salary->kayin;
        $this->bago = $salary->bago;
        $this->magway = $salary->magway;
        $this->kayar = $salary->kayar;
        $this->kachin = $salary->kachin;
        $this->rakhine = $salary->rakhine;
        $this->chin = $salary->chin;
    }

    public function updateSalary()
    {
        $this->validate();
        $salary = ModalOffice::findOrFail($this->salary_id);
        $salary->update([
            'ygn' => $this->ygn,
            'payscale_id' => $this->payscales,
            'salary_date' => $this->salary_date,
            'salary' => $this->salary,
            'yangon' => $this->yangon,
            'npt' => $this->npt,
            'mdy' => $this->mdy,
            'shan' => $this->shan,
            'mon' => $this->mon,
            'aya' => $this->aya,
            'sagaing' => $this->sagaing,
            'tanintaryi' => $this->tanintaryi,
            'kayin' => $this->kayin,
            'bago' => $this->bago,
            'magway' => $this->magway,
            'kayar' => $this->kayar,
            'kachin' => $this->kachin,
            'rakhine' => $this->rakhine,
            'chin' => $this->chin,
        ]);
        $this->message = 'Updated successfully.';
        $this->close_modal();
    }
    public function mount()
    {
        $this->payscales = Payscale::all();
        }
    public function render()
    {
        $this->modal_title = $this->confirm_add ? 'လစာသိမ်းရန်' : 'လစာပြင်ရန်';
        $this->submit_button_text = $this->confirm_add ? 'သိမ်းရန်' : 'သိမ်းရန်';
        $this->cancel_action = 'close_modal';
        $this->submit_form = 'submitForm';

        // $salarySearch = '%' . $this->salary_search . '%';
        // $salaryQuery = ModalOffice::query();
        // if ($this->salary_search) {
        //     $this->resetPage();
        //     $salaryQuery->whereHas('staff', function ($query) use ($salarySearch) {
        //         $query->where('name', 'LIKE', $salarySearch);
        //     });
        // }
        return view('livewire.office-salary', [
            'payscale_id' => $this->payscales,
        ]);
    }
}
