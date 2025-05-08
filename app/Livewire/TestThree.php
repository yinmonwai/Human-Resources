<?php
namespace App\Livewire;

use App\Models\Region;
use App\Models\Township;
use Livewire\Component;

class TestThree extends Component
{
    public $regions, $region_id, $townships, $township_id;

    public function mount()
    {
        // Fetch all regions when the component is initialized
        $this->regions = Region::all();
    }

    public function render()
    {
        // Only fetch townships when a region is selected
        if ($this->region_id) {
            $this->townships = Township::where('region_id', $this->region_id)->get();
        } else {
            $this->townships = [];
        }

        return view('livewire.test-three');
    }
}
