<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Division;
use App\Models\NrcRegionId;
use App\Models\NrcSign;
use App\Models\NrcTownshipCode;
use App\Models\Region;
use App\Models\School;
use App\Models\Staff;
use App\Models\Township;
use Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Livewire\StaffDetail\Schools as ChSchools;

class LabourDetails extends Component
{

    use WithFileUploads;

    public $staff;

    // Fields
    public $name, $dob, $phone, $government_staff_started_date, $staff_photo, $photo;
    public $nrc_region_ids, $nrc_region_id,$dica_departments, $divisions;
    public $nrc_township_code_id, $nrc_township_codes;
    public $nrc_sign_id, $nrc_signs, $nrc_code;
    public $nrc_front, $nrc_back;
    public $_nrc_front, $_nrc_back;
    public $staff_nrc_front, $staff_nrc_back;
    public $regions;
    public $townships;
    public $current_address_street, $current_address_ward, $current_address_township_or_town_id, $current_address_region_id, $current_department_id, $current_division_id;
    public $current_address_townships;
    public $permanent_address_street, $permanent_address_ward, $permanent_address_township_or_town_id, $permanent_address_region_id;
    public $permanent_address_townships;

    public $schools_education_group, $schools_education_type, $schools_education, $schools_school_name, $schools_town, $schools_from_date, $schools_to_date, $schools_remark;

    public $education_groups, $education_types , $education ,$town, $from_date, $to_date, $school_name;

    public $schools = [];

    public function render()
    {

        $this->nrc_township_codes = $this->nrc_region_id
            ? NrcTownshipCode::where('nrc_region_id_id', $this->nrc_region_id)->get()
            : collect();

        $this->current_address_townships = $this->current_address_region_id
            ? Township::where('region_id', $this->current_address_region_id)->get()
            : collect();

        $this->permanent_address_townships = $this->permanent_address_region_id
            ? Township::where('region_id', $this->permanent_address_region_id)->get()
            : collect();

        return view('livewire.labour-details');
    }

    public function submit()
    {

        if (!$this->validateNrc()) {
            $this->dispatch('validation', ['message' => 'This NRC is already exists!', 'type' => 'Validation Error']);

        return; 
    }

        // Validate uploaded files
        if ($this->nrc_front) {
            $this->nrc_front = Storage::disk('upload')->put('staffs', $this->nrc_front);
            if ($this->staff && $old = $this->staff->nrc_front) {
                Storage::disk('upload')->delete($old);
            }
        }

        if ($this->nrc_back) {
            $this->nrc_back = Storage::disk('upload')->put('staffs', $this->nrc_back);
            if ($this->staff && $old = $this->staff->nrc_back) {
                Storage::disk('upload')->delete($old);
            }
        }

        if ($this->photo) {
            $_photo = Storage::disk('upload')->put('staffs', $this->photo);
            if (($this->staff != null) && ($old = $this->staff->staff_photo)) {
                $this->staff->staff_photo = null;
                Storage::disk('upload')->delete($old);
            }
        }

        Staff::updateOrCreate(
            ['id' => $this->staff?->id],
            [

                'staff_photo' => $this->staff?->staff_photo ?: ($this->photo ? $_photo : null),
                'name' => $this->name,
                'dob' => $this->dob,
                'government_staff_started_date' => $this->government_staff_started_date,
                'nrc_region_id_id' => $this->nrc_region_id,
                'nrc_township_code_id' => $this->nrc_township_code_id,
                'nrc_sign_id' => $this->nrc_sign_id,
                'nrc_code' => $this->nrc_code,
                'nrc_front' => $this->nrc_front ?? $this->_nrc_front,
                'nrc_back' => $this->nrc_back ?? $this->_nrc_back,
                'payscale_id' => 13,
                'current_rank_id' => 23,
                'current_department_id' => $this->current_department_id == '' ? null : $this->current_department_id,
                'current_division_id' => $this->current_division_id ??  auth()->user()->division_id,
                'phone' => $this->phone,
                'current_address_street' => $this->current_address_street,
                'current_address_ward' => $this->current_address_ward,
                'current_address_township_or_town_id' => $this->current_address_township_or_town_id,
                'current_address_region_id' => $this->current_address_region_id,
                'permanent_address_street' => $this->permanent_address_street,
                'permanent_address_ward' => $this->permanent_address_ward,
                'permanent_address_township_or_town_id' => $this->permanent_address_township_or_town_id,
                'permanent_address_region_id' => $this->permanent_address_region_id,
            ]
        );


        return redirect()->to('/labour');

    }

    public function validateNrc()
{
   
        $exists = Staff::where('nrc_code', $this->nrc_code)
            ->where('nrc_sign_id', $this->nrc_sign_id)
            ->where('nrc_township_code_id', $this->nrc_township_code_id)
            ->where('nrc_region_id_id', $this->nrc_region_id)
            ->when($this->staff_id, fn($q) => $q->where('id', '!=', $this->staff_id))
            ->exists();

        if ($exists) {
            $this->dispatch('alert', ['message' => 'This NRC is already registered!', 'type' => 'Validation Error']);
            return false;
        
    }
    return true;
}


    // public function add_schools_modal($type, $index = null)
    // {
    //     if ($index !== null) {
    //         $this->method = 'edit';
    //         $this->editIndex = $index;

    //         $id = $this->schools[$index]['id'];
    //         $this->editId = $id;
    //         $oldData = School::findOrFail($id);

    //         $this->schools_education_group = $oldData->education_group_id;
    //         $this->schools_education_type = $oldData->education_type_id;
    //         $this->schools_education = $oldData->education;
    //         $this->schools_school_name = $oldData->school_name;
    //         $this->schools_town = $oldData->town;
    //         $this->schools_from_date = $oldData->from_date;
    //         $this->schools_to_date = $oldData->to_date;
    //         $this->schools_remark = $oldData->remark;
    //     } else {
    //         $this->schools_education_group = null;
    //         $this->schools_education_type = null;
    //         $this->schools_education = null;
    //         $this->schools_school_name = null;
    //         $this->schools_town = null;
    //         $this->schools_from_date = null;
    //         $this->schools_to_date = null;
    //         $this->schools_remark = null;

    //         $this->method = 'create';
    //         $this->index = null;
    //         $this->editId = null;
    //     }

    //     $this->data = ChSchools::datas($this->education_groups, $this->education_types, $this->education, $this->town, $this->from_date, $this->to_date, $this->school_name);
    //     $this->add_model = $type;
    //     $this->submit_form = "save_schools_modal";
    // }

    //  public function save_schools_modal()
    // {
    //     try {
    //         $this->validate(
    //             ChSchools::rules(),
    //             ChSchools::messages()
    //         );
    //     } catch (ValidationException $e) {
    //         $errors = $e->validator->errors()->all();
    //         $this->dispatch('validation', [
    //             'type' => 'Validation Error',
    //             'message' => $errors[0],
    //         ]);
    //         return;
    //     }

    //     $chschools = new ChSchools;

    //     if ($this->editIndex === null) {
    //         $this->editId = null;
    //     }
    //     $school = $chschools->schoolCreate(
    //         $this->editId,
    //         $this->staff->id,
    //         $this->schools_education_group,
    //         $this->schools_education_type,
    //         $this->schools_education,
    //         $this->schools_school_name,

    //         $this->schools_town,
    //         $this->schools_from_date,
    //         $this->schools_to_date,
    //         $this->schools_remark
    //     );

    //     if ($school) {
    //         $display = [
    //             'id' => $school->id,
    //             'education_group' => $school->education_group->name,
    //             'education_type' => $school->education_type->name,
    //             'education' => $school->education,
    //             'school_name' => $school->school_name,
    //             'town' => $school->town,
    //             'from_date' => $school->from_date,
    //             'to_date' => $school->to_date,
    //             'remark' => $school->remark,
    //         ];

    //         if ($this->editId === null) {
    //             $this->schools[] = $display;
    //             $this->alert_messages = 'Created Successfully!';
    //         } else {
    //             $this->schools[$this->editIndex] = $display;
    //             $this->alert_messages = 'Updated successfully!';
    //         }
    //     }


    //     $this->dispatch('alert', ['type' => 'success', 'message' => $this->alert_messages]);

    //     $this->add_model = null;
    // }

    // #[On('removeSchool')]
    // public function removeSchools($index, $id)
    // {

    //     $schools = School::findOrFail($id);

    //     $schools->delete();
    //     $this->removeModel('schools', School::class, $index, []);

    //     $this->dispatch('alert', ['type' => 'success', 'message' => 'Deleted successfully!']);
    // }
    public function mount($id)
    {
        $this->nrc_region_ids = NrcRegionId::all();
        $this->nrc_signs = NrcSign::all();
        $this->regions = Region::all();
        $this->townships=Township::all();
        $this->dica_departments = Department::where('id', 129)->get();
        $this->current_department_id = Department::where('id', 129)->first()->id;
        $this->divisions = Division::all();
        $this->current_division_id = Auth::user()->division_id;
        if ($id) {
            $this->staff = Staff::findOrFail($id);
            $this->staff_photo = $this->staff->staff_photo;
            $this->name = $this->staff->name;
            $this->dob = $this->staff->dob;
            $this->government_staff_started_date = $this->staff->government_staff_started_date;
            $this->current_department_id = $this->current_department_id?? $this->staff->current_department_id;
            $this->current_division_id = $this->staff->current_division_id ?? $this->current_division_id;
            $this->nrc_region_id = optional($this->staff->nrc_region_id)->id;
            $this->nrc_township_code_id = $this->staff->nrc_township_code_id;
            $this->nrc_sign_id = $this->staff->nrc_sign_id;
            $this->nrc_code = $this->staff->nrc_code;
            $this->_nrc_front = $this->staff->nrc_front;
            $this->_nrc_back = $this->staff->nrc_back;
            $this->phone = $this->staff->phone;
            $this->current_address_street = $this->staff->current_address_street;
            $this->current_address_ward = $this->staff->current_address_ward;
            $this->current_address_township_or_town_id = $this->staff->current_address_township_or_town_id;
            $this->current_address_region_id = $this->staff->current_address_region_id;
            $this->permanent_address_street = $this->staff->permanent_address_street;
            $this->permanent_address_ward = $this->staff->permanent_address_ward;
            $this->permanent_address_township_or_town_id = $this->staff->permanent_address_township_or_town_id;
            $this->permanent_address_region_id = $this->staff->permanent_address_region_id;
        }
    }
}
