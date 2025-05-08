<?php

namespace App\Livewire;

use App\Models\Region;
use App\Models\Township;
use Livewire\Component;

class TestTwo extends Component
{
    public $regions , $region_id ,
    $townships , $township_id ;
    public function moutn(){
        $this->regions = Region::all();

    }
    public function render()
    {
        $this->townships  = Township::whre('region_id' , $this->region_id)->get();
        return view('livewire.test-two');
    }
}
