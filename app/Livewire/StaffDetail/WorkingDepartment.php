<?php

namespace App\Livewire\StaffDetail;

use Livewire\Component;
use App\Models\WorkingDepartment as WorkingDepartmentModel;


class WorkingDepartment extends Component
{
    // public static function datas($department_name,$from_date,$to_date){

    //     return [
    //         'modal_title' => 'လုပ်ကိုင်ခဲ့ဖူးသည့်ဌာန',
    //         'column_names' => ['ဌာန','မှ','ထိ'],
    //         'column_types' => [
    //             [
    //                 'type' => 'text',
    //                 'wire_array_name' => 'working_departments',
    //                 'wire_array_key' => 'department_name',
    //                 'require' => true,
    //             ],
               
    //             [
    //                 'type' => 'date',
    //                 'wire_array_name' => 'working_departments',
    //                 'wire_array_key' => 'from_date',
    //                 'require' => true,
    //             ],
    //             [
    //                 'type' => 'date',
    //                 'wire_array_name' => 'working_departments',
    //                 'wire_array_key' => 'to_date',
    //                 'require' => true,
    //             ],
    //         ],

    //     ];
    // }
    // public static function rules(): array
    // {
    //     return [
    //         'working_departments_department_name' => 'required',
    //         'working_departments_from_date' => 'required',
    //         'working_departments_to_date' => 'required',

    //     ];
    // }

    // public static function messages(): array
    // {
    //     return [
    //         'working_departments_department_name.required' => 'department_name Field is required.',
    //         'working_departments_from_date.required' => 'From Date field is required.',
    //         'working_departments_to_date.required' => 'To Date Field is required.',
    //     ];
    // }

    // public function workingdepartmentCreate($id,$staffId,$working_departments_department_name,$working_departments_from_date,$working_departments_to_date){
        
    //     $working_department = WorkingDepartmentModel::updateOrCreate([
    //         'id' => $id,
    //         'department_name'=>$working_departments_department_name,
    //         'from_date' => $working_departments_from_date,
    //         'to_date' => $working_departments_to_date
    //     ], [
    //         'staff_id' => $staffId,
    //         'department_name' => $working_departments_department_name ?: null,
    //         'from_date' => $working_departments_from_date ?: null,
    //         'to_date' => $working_departments_to_date ?: null,
    //     ]);
    //       return $working_department;
    //   }

    public static function datas($department_name,$from_date,$to_date){

        return [
            'modal_title' => 'လုပ်ကိုင်ခဲ့သောဌာနများ',             
            'column_names' => ['ဌာန','မှ','ထိ'],
            'column_types' => [
                [
                    'type' => 'text', 
                    'wire_array_name' => 'working_departments',
                    'wire_array_key' => 'department_name',
                    'select_values' => $department_name,
                ],
                [
                    'type' => 'date', 
                    'wire_array_name' => 'working_departments',
                    'wire_array_key' => 'from_date',
                    'select_values' => $from_date,
                ],
                [
                    'type' => 'date', 
                    'wire_array_name' => 'working_departments',
                    'wire_array_key' => 'to_date',
                    'select_values' => $to_date,
                ],
            ],

        ];
    }
    public static function rules(): array
    {
        return [
            'working_departments_department_name' => 'required',
            'working_departments_from_date' => 'required',
            'working_departments_to_date' =>'',
           

        ];
    }

    public static function messages(): array
    {
        return [
            'working_departments_department_name.required' => 'department_name Field is required.',
            'from_date.required' => 'from_date Field is required.',
            'to_date.required' =>'',
        ];
    }
      public function setCreate($staffId, $working_departments_department_name,$working_departments_from_date,$working_departments_to_date)
    {
        $working_department = WorkingDepartmentModel::updateOrCreate(
            [
                'staff_id' => $staffId,
                'department_name' => $working_departments_department_name == '' ? null : $working_departments_department_name,
                'from_date' =>$working_departments_from_date == '' ? null : $working_departments_from_date,
                'to_date' => $working_departments_to_date == '' ? null : $working_departments_to_date,
              
            ]
        );
    
        return $working_department;
    }
    
    public function setEditData($editId, $staffId,$working_departments_department_name,$working_departments_from_date,$working_departments_to_date )
    {
        $working_department = WorkingDepartmentModel::findOrFail($editId);
    
        $working_department->staff_id = $staffId;
        $working_department->department_name = $working_departments_department_name == '' ? null : $working_departments_department_name;
        $working_department->from_date = $working_departments_from_date == '' ? null :$working_department->from_date;
         $working_department->to_date = $working_departments_to_date == '' ? null :$working_department->to_date;
        $working_department->save();
    
        return $working_department;
    }
}
