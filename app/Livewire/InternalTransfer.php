<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Staff;

use App\Models\InternalTransfer as ModelsInternalTransfer;

use App\Models\Rank;
use App\Models\Division;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use PhpParser\Node\Stmt\Return_;


class InternalTransfer extends Component
{

    use WithPagination;
    public $confirm_delete = false;
    public $confirm_edit = false;
    public $confirm_add = false;
    public $message = null;
    public $status;
    public $internal_transfer_search,  $rank_name, $internal_transfer_id, $from_rank_id,
    $to_rank_id , $to_division_id , $from_division_id ,
    $transfer_date, $remark;

    public $allRanks , $all_divisions;
    

    public $modal_title, $submit_button_text, $cancel_action, $submit_form;
    public $staff_id, $staff;
    public $internal_transfer;

    public function mount(Staff $staff){
            $this->staff = $staff;
            $this->allRanks = Rank::where('is_dica', true)->get();
            $this->all_divisions = Division::all();
                $this->staff_id = $staff->id ;

        }


        protected $rules = [

            
            'from_rank_id' => 'required',
            'from_division_id' => 'required',
            'to_division_id' => 'required',
            'to_rank_id' => 'required',
            // 'remark' => 'required|nullable',
            'transfer_date' => 'date|required',
            
    
        ];


    public function add_new()
    
    {

        $this->resetValidation();
        $this->reset([

            'from_division_id',
            'from_rank_id',
            'to_division_id',
            'to_rank_id',
            'remark' ,
            'transfer_date'
        ]);

        $this->from_rank_id = $this->staff->from_rank_id;
        $this->from_division_id = $this->staff->from_division_id;
        $this->to_division_id = $this->staff->to_division_id;
        $this->to_rank_id = $this->staff->to_rank_id;
        $this->transfer_date = $this->staff->transfer_date;
        $this->remark = $this->staff->remark;      
        $this->confirm_add = true;
        $this->confirm_edit = false;
    }


    public function render()
    {

        
        
        $ranks = Rank::where('is_dica', true)->get();
        
        $this->modal_title = $this->confirm_add ? 'ဌာနတွင်းပြောင်းရွှေ့သိမ်းရန်' : 'ဌာနတွင်းပြောင်းရွှေ့ပြင်ရန်';
        $this->submit_button_text = $this->confirm_add ? 'သိမ်းရန်' : 'ပြင်ရန်';
        $this->cancel_action = 'close_modal';
        $this->submit_form = 'submitForm';
        $inernaltransferSearch = '%' . $this->internal_transfer_search . '%';
        $internalTransferQuery = ModelsInternalTransfer::query();

        if ($this->internal_transfer_search) {
            $this->resetPage();
            $internalTransferQuery->where(function ($q) use ($inernaltransferSearch) {
                $q->where('remark', 'LIKE', $inernaltransferSearch);
            });
        }



        $internal_transfers = $internalTransferQuery->where('staff_id', $this->staff_id)
            ->paginate(10);
            
        return view('livewire.internal-transfer', [
            'internal_transfers' => $internal_transfers,
            
            
        ]);
    }







   
  

    public function submitForm()
    {
        if ($this->confirm_add) {
            $this->createInternalTransfer();
        } else {
            $this->updateInternalTransfer();
        }
    }

    public function createInternalTransfer()
    {
        $this->validate();


        ModelsInternalTransfer::create([
            'staff_id' => $this->staff->id,
            'from_rank_id' => $this->from_rank_id,
            'from_division_id' => $this->from_division_id,
            'to_division_id' => $this->to_division_id,
            'to_rank_id' => $this->to_rank_id,
            'transfer_date' => $this->transfer_date,
            'remark' => $this->remark,
            

        ]);

        $this->message = 'Created successfully.';
        $this->close_modal();
    }
    public function close_modal()
    {
        $this->resetValidation();
        $this->reset([
            'from_division_id',
            'from_rank_id',
            'to_division_id',
            'to_rank_id',
            'remark' ,
            'transfer_date'
        ]);
        $this->confirm_edit = false;
        $this->confirm_add = false;
        $this->resetPage();

    }

    public function edit_modal($id)
    {
        $this->resetValidation();
        $this->confirm_add = false;
        $this->confirm_edit = true;
         
        $this->internal_transfer = ModelsInternalTransfer::findOrFail($id);
        $this->from_rank_id = $this->internal_transfer->from_rank_id ;
        $this->from_division_id = $this->internal_transfer->from_division_id ;
        $this->to_division_id = $this->internal_transfer->to_division_id ;
        $this->to_rank_id = $this->internal_transfer->to_rank_id ;
        $this->transfer_date = $this->internal_transfer->transfer_date ;
        $this->remark = $this->internal_transfer->remark ;
        
        
    }
   

    public function updateInternalTransfer()
    {
        $this->validate();
        
        $this->internal_transfer->update([
            'staff_id' => $this->staff->id,
            'from_rank_id' => $this->from_rank_id,
            'from_division_id' => $this->from_division_id,
            'to_division_id' => $this->to_division_id,
            'to_rank_id' => $this->to_rank_id,
            'transfer_date' => $this->transfer_date,
            'remark' => $this->remark,
            

        ]);

    
        $this->internal_transfer->update();
        $this->resetPage();

        $this->message = 'Updated successfully.';
        $this->close_modal();
    }

    public function delete_confirm($id)
    {
        
        $this->internal_transfer_id = $id;
        $this->confirm_delete = true;
    }

    public function delete($id)
    {

        ModelsInternalTransfer::findOrFail($id)->delete();
        $this->confirm_delete = false;
        $this->resetPage();
            return redirect()->route('internal_transfer' , $this->staff->id);
        

    }

   

}
