<?php

namespace App\Livewire;

use App\Models\Staff;
use Livewire\Component;

use Livewire\WithPagination;
class Labour extends Component
{

    use WithPagination;

    public $confirm_delete = false;
    public $confirm_edit = false;
    public $confirm_add = false;
    public $open_staff_report = false;
    public $message = null;
    public $selectedComment;

    public $staff_search,
        $staff_name,
        $staff_id = 0;

    public $modal_title;

    public $status;
    public function mount()
    {
    }

    public function delete_confirm($id)
    {
        $this->confirm_delete = true;
    }

    public function delete($id)
    {
        Staff::find($id)->delete();
        $this->confirm_delete = false;
    }
    
    public function edit_modal($id)
    {
        $this->confirm_add = 0;
        $this->confirm_edit = 1;
        $this->staff_id = $id;
        $this->redirect(route('staff_detail', [
            'confirm_add' => $this->confirm_add,
            'confirm_edit' => $this->confirm_edit,
            'staff_id' => $this->staff_id,
            'tab' => 'personal_info',
        ]), navigate: true);
    }


    public function add_new()
    {
        return redirect()->route('labourDetails', ['id' => '0']);
    }
    public function render()
    {
        $getLabour  = (new Staff())->Labour();

        if(auth()->user()->role_id != 2 ){
            $staffs = $getLabour->where('current_division_id' , auth()->user()->division_id)->paginate(10);
        }
        else{
        $staffs =  $getLabour->paginate(10);

        }


        return view('livewire.labour', compact('staffs'));
    }
}
