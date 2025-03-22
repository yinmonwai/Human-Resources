<?php

namespace App\Livewire\StaffDetail;

use App\Models\Reward;
use Livewire\Component;

class StaffRewards extends Component
{
    public static function datas($name,$type,$year,$remark){
        return [
            'modal_title' => 'ဆုတံဆိပ်များ',
            'column_names' => ['အမျိုးအစား', 'ပြည်တွင်း/နိုင်းငံခြား', 'ခုနှစ်','မှတ်ချက်'],
            'column_types' => [
                [
                    'type' => 'text',
                    'wire_array_name' => 'staff_rewards',
                    'wire_array_key' => 'name',
                    'require'   => true,
                    ],
                    [
                    'type' => 'text',
                    'wire_array_name' => 'staff_rewards',
                    'wire_array_key' => 'type',
                    'require'   => true,
                    ],
                    [
                    'type' => 'text',
                    'wire_array_name' => 'staff_rewards',
                    'wire_array_key' => 'year',
                    'require'   => true,
                    ],
                    [
                    'type' => 'text',
                    'wire_array_name' => 'staff_rewards',
                    'wire_array_key' => 'remark',
                    'require'   => true,
                    ],
            ]
        ];
        
    }

    public static function rules(): array
    {
        return [
            'staff_rewards_name' => 'required',
            'staff_rewards_type' => 'required',
            'staff_rewards_year' => 'required',
            'staff_rewards_remark' => 'required',
        ];
    }

    public static function messages(): array
    {
        return [
            'staff_rewards_name.required' => 'name Field is required.',
            'staff_rewards_type.required' => 'Type Field is required.',
            'staff_rewards_year.required' => 'Year Field is required.',
            'staff_rewards_remark.required' => 'Remark Field is required.',
        ];
    }
    public function rewardCeate($id,$staffId,$name, $type,$year, $remark){
        $reward = Reward::updateOrCreate([
            'id'=>$id
        ],
            [
                'staff_id' => $staffId,
                'name' => $name == '' ? null : $name,
                'type' => $type == '' ? null : $type,
                'year' => $year == '' ? null : $year,
                'remark' => $remark == '' ? null : $remark,
          ]);
  
          return $reward;
      }
    

}
