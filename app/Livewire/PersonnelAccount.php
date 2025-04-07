<?php

namespace App\Livewire;

use Livewire\Component;

class PersonnelAccount extends Component
{

    public $reports = [];

    public function mount()
    {
        $this->reports = [
            ['id' => 1, 'name' => 'လစာစာရင်း(၁)'],
            ['id' => 2, 'name' => 'လစာစရိတ်စာရင်းချုပ်'],
            ['id' => 3, 'name' => 'ဝန်ထမ်းအင်အား နှင့် လစာထုတ်ပေးမှုအခြေအနေ'],
            ['id' => 4, 'name' => 'အမြဲတမ်းဝန်ထမ်းအင်အားစာရင်းနှင့်နေ့စားဝန်ထမ်းအင်အားစာရင်း'],
            ['id' => 5, 'name' => 'ရုံးချုပ်၊တိုင်းဒေသကြီး အမြဲတမ်းဝန်ထမ်းအင်အားစာရင်းနှင့်နေ့စားဝန်ထမ်းအင်အားစာရင်း'],
            

        ];
    }
    public function showReport($id)
    {
        $routes = [
            1 => route('yangon_office_staff'),
            2 => route('staff_salary_list'),
            3 => route('staff_salary'),
            4 => route('permanent_staff'),
            5 => route('yangon_permanent_staff'),
           
           
        ];
        if (array_key_exists($id, $routes)) {
            return redirect()->to($routes[$id]);
        }

        session()->flash('message', 'Invalid Report ID!');
    }

    public function render()
    {
        return view('livewire.personnel-account', [
            'reports' => $this->reports,
        ]);
    }
   
}
