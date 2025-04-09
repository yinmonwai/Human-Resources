<?php

namespace App\Livewire\StaffDetail;

use App\Models\Recommendation;
use Livewire\Component;

class recommendations extends Component
{

    public static function datas($recommend_by){

        return [
            'modal_title' => 'အလုပ်အကိုင်အတွက် ထောက်ခံသူများ',             
            'column_names' => ['ထောက်ခံသူ'],
            'column_types' => [
                [
                    'type' => 'text', 
                    'wire_array_name' => 'recommendations',
                    'wire_array_key' => 'recommend_by',
                    'select_values' => $recommend_by,
                ],
            ],

        ];
    }
    public static function rules(): array
    {
        return [
            'recommendations_recommend_by' => 'required',
           

        ];
    }

    public static function messages(): array
    {
        return [
            'recommendations_recommend_by.required' => 'recommend_by Field is required.',
        ];
    }
    
    // public function recommendationCreate($id,$staffId,$recommendations_recommend_by){
    //     dd($id);
    //     $recommendation = Recommendation::updateOrCreate([
    //         'id'=>$id
    //     ],
        
    //         [
    //     'staff_id' => $staffId,
    //     'recommend_by' => $recommendations_recommend_by == '' ? null : $recommendations_recommend_by,
    //       ]);
  
    //       return $recommendation;
    //   }
      public function setCreate($staffId, $recommendations_recommend_by)
    {
        $recommendation = Recommendation::updateOrCreate(
            [
                'staff_id' => $staffId,
                'recommend_by' => $recommendations_recommend_by == '' ? null : $recommendations_recommend_by,
              
            ]
        );
    
        return $recommendation;
    }
    
    public function setEditData($editId, $staffId, $recommendations_recommend_by)
    {
        $recommendation = Recommendation::findOrFail($editId);
    
        $recommendation->staff_id = $staffId;
        $recommendation->recommend_by = $recommendations_recommend_by == '' ? null : $recommendations_recommend_by;
    
        $recommendation->save();
    
        return $recommendation;
    }

}

