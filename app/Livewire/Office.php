<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Division;
use App\Models\Office as ModelsOffice;
use Livewire\Attributes\On;
use Livewire\WithPagination;
class Office extends Component
{
    use WithPagination;
    public $status;
    public $confirm_delete = false;
    public $confirm_edit = false;
    public $confirm_add = false;
    public $message = null;
    public $office_search, $office_name, $office_id;
    public $modal_title, $submit_button_text, $cancel_action, $submit_form;

    //validation
    protected $rules = [
        'office_name' => 'required',
    ];

    //add new
    public function add_new()
    {
        $this->resetValidation();
        $this->reset('office_name');
        $this->confirm_add = true;
        $this->confirm_edit = false;
    }

    //submit form
    public function submitForm()
    {
        if ($this->confirm_add == true) {
            $this->createOffice();
        } else {
            $this->updateOffice();
        }
    }

    //create
    public function createOffice()
    {
        $this->validate();
        ModelsOffice::create([
            'name' => $this->office_name,
        ]);
        $this->message = 'Created successfully.';
        $this->close_modal();
    }

    //close modal
    public function close_modal()
    {
        $this->resetValidation();
        $this->reset('office_name');
        $this->confirm_edit = false;
        $this->confirm_add = false;
    }

    //edit
    public function edit_modal($id)
    {
        $this->resetValidation();
        $this->confirm_add = false;
        $this->confirm_edit = true;
        $this->office_id = $id;
        $relation = ModelsOffice::findOrFail($id);
        $this->office_name = $relation->name;
    }

    //update
    public function updateOffice()
    {
        $this->validate();
        ModelsOffice::findOrFail($this->office_id)->update([
            'name' => $this->office_name,
        ]);
        $this->message = 'Updated successfully.';
        $this->close_modal();
    }

    //delete confirm
    public function delete_confirm($id)
    {
        $this->office_id = $id;
        $this->confirm_delete = true;
    }

    //delete
    public function delete($id)
    {
        ModelsOffice::find($id)->delete();
        $this->confirm_delete = false;
    }

    #[On('render_office')]
    public function render_office()
    {
        $this->render();
    }

    public function render()
    {
        $this->modal_title = $this->confirm_add ? 'ရုံးအသစ်ထည့်ရန်
' : 'ရုံးပြင်ရန်';
        $this->submit_button_text = $this->confirm_add ? 'သိမ်းရန်' : 'သိမ်းရန်';
        $this->cancel_action = 'close_modal';
        $this->submit_form = 'submitForm';

        $officeSearch = '%' . $this->office_search . '%';
        $officeQuery = ModelsOffice::query();
        if ($this->office_search) {
            $this->resetPage();
            $officeQuery->where('name', 'LIKE', $officeSearch);
            $offices = $officeQuery->paginate($officeQuery->count() > 10 ? $officeQuery->count() : 10);
        } else {
            $offices = $officeQuery->paginate(10);
        }

        return view('livewire.office', [
            'offices' => $offices,
        ]);
    }
}
