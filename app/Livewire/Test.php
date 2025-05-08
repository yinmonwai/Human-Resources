<?php
namespace App\Livewire;
use App\Models\Region;
use App\Models\Township;
use Livewire\Component;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;

class Test extends Component
{
    public Collection $regions;
    public array $townships = [];
    public ?int $current_address_region_id = null;
    public ?int $current_address_township_id = null;

    public function mount()
    {
        $this->regions = Region::all();
        $this->current_address_region_id = $this->regions->isNotEmpty() ? $this->regions->first()->id : null;
        if ($this->current_address_region_id) {
            $this->dispatch('region-changed', regionId: $this->current_address_region_id);
        }
    }

    public function updatedCurrentAddressRegionId($value)
    {
        $this->current_address_township_id = null; // Reset township selection
        $this->dispatch('region-changed', regionId: $value);
    }

    #[On('fetch-townships')]
    public function fetchTownships($regionId)
    {
        $townships = Township::where('region_id', $regionId)->select('id', 'name', 'region_id')->get()->toArray();
        $this->dispatch('store-townships', regionId: $regionId, townships: $townships);
    }

    #[On('set-townships')]
    public function setTownships($townships)
    {
        $this->townships = $townships;
    }

    public function render()
    {
        return view('livewire.test');
    }
}
