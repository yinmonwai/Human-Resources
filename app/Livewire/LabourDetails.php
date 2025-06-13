<?php

namespace App\Livewire;

use App\Models\BloodType;
use App\Models\Department;
use App\Models\Division;
use App\Models\Ethnic;
use App\Models\Gender;
use App\Models\MaritalStatus;
use App\Models\NrcRegionId;
use App\Models\NrcSign;
use App\Models\NrcTownshipCode;
use App\Models\Region;
use App\Models\Religion;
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

    public $staff,$staff_id;

    // Fields
    public $name, $dob, $phone, $current_rank_date, $staff_photo, $photo, $genders,$religions,$ethnics, $blood_types, $marital_statuses;
    public $nrc_region_ids, $nrc_region_id,$dica_departments, $divisions;
    public $nrc_township_code_id, $nrc_township_codes;
    public $nrc_sign_id, $nrc_signs, $nrc_code;
    public $nrc_front, $nrc_back;
    public $_nrc_front, $_nrc_back;
    public $staff_nrc_front, $staff_nrc_back;
    public $regions,$ranks;
    public $townships;
    public $current_address_street, $current_address_ward, $current_address_township_or_town_id, $current_address_region_id, $current_department_id, $current_division_id;
    public $current_address_townships;
    public $permanent_address_street, $permanent_address_ward, $permanent_address_township_or_town_id, $permanent_address_region_id;
    public $permanent_address_townships;

    public $schools_education_group, $schools_education_type, $schools_education, $schools_school_name, $schools_town, $schools_from_date, $schools_to_date, $schools_remark;

    public $education_groups, $education_types , $education ,$town, $from_date, $to_date, $school_name;


    public $nick_name, $other_name, $gender_id, $religion_id, $ethnic_id, $height_feet, $height_inch, $hair_color, $eye_color, $prominent_mark, $skin_color, $weight, $blood_type_id, $marital_status_id, $spouse_name, $place_of_birth, $mobile, $email, $previous_addresses;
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
                'nick_name' => $this->nick_name,
                'other_name' => $this->other_name,
                'gender_id' => $this->gender_id,
                'ethnic_id' => $this->ethnic_id,
                'religion_id' => $this->religion_id,
                'height_feet' => $this->height_feet,
                'height_inch' => $this->height_inch,
                'hair_color' => $this->hair_color,
                'eye_color' => $this->eye_color,
                'prominent_mark' => $this->prominent_mark,
                'skin_color' => $this->skin_color,
                'weight' => $this->weight,
                'blood_type_id' => $this->blood_type_id,
                'marital_status_id' => $this->marital_status_id,
                'spouse_name' => $this->spouse_name,
                'place_of_birth' => $this->place_of_birth,
                'current_rank_date' => $this->current_rank_date,
                'nrc_region_id_id' => $this->nrc_region_id,
                'nrc_township_code_id' => $this->nrc_township_code_id,
                'nrc_sign_id' => $this->nrc_sign_id,
                'nrc_code' => $this->nrc_code,
                'nrc_front' => $this->nrc_front ?? $this->_nrc_front,
                'nrc_back' => $this->nrc_back ?? $this->_nrc_back,
                'payscale_id' => 13,
                'current_rank_id' => 23,
                'status_id' => 5,
                'current_department_id' => $this->current_department_id == '' ? null : $this->current_department_id,
                'current_division_id' => $this->current_division_id ??  auth()->user()->division_id,
                'phone' => $this->phone,
                'mobile' => $this->mobile,
                'email' => $this->email,
                'previous_addresses' => $this->previous_addresses,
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
        $this->ethnics = Ethnic::get();
        $this->religions = Religion::get();
        $this->genders = Gender::get();
        $this->blood_types = BloodType::all();
        $this->marital_statuses = MaritalStatus::all();
        if ($id) {
            $this->staff = Staff::findOrFail($id);
            $this->staff_photo = $this->staff->staff_photo;
            $this->name = $this->staff->name;
            $this->dob = $this->staff->dob;
            $this->current_rank_date = $this->staff->current_rank_date;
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
