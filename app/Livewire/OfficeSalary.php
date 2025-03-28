<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class OfficeSalary extends Component
{
    use WithPagination;
    public $confirm_delete = false;
    public $confirm_edit = false;

    public $confirm_add ,$view_modal= false;
    public $open_staff_report = false;
    public $message = null;
    public $selectedComment;
    public $office_salary;

    public $office_salary__search,
        $office_salary_id = 0;

        public $modal_title, $submit_button_text, $cancel_action, $submit_form;
    public $status;

    public function mount()
    {
    }

    public function add_new()
    {
        
        $this->confirm_add = true;
        $this->confirm_edit = false;
    }
    public function delete_confirm($id)
    {
    }

    public function delete($id)
    {
    }
    public function edit_modal($id)
    {
    }
    public function render()
    {
        return view('livewire.office-salary');
    }
}
