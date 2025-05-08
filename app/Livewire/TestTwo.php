<?php

namespace App\Livewire;

use App\Models\Region;
use App\Models\Township;
use Livewire\Component;

class TestTwo extends Component
{
    public $regions, $region_id;
    public $townships = [], $township_id;

    public function mount()
    {
        $this->regions = Region::all();
    }

    public function render()
    {
        // Only fetch townships if region_id is selected
        if ($this->region_id) {
            $this->townships = Township::where('region_id', $this->region_id)->get();
        } else {
            $this->townships = [];
        }

        return view('livewire.test-two');
    }
}
