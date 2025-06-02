<?php

namespace App\Livewire;

use App\Exports\CS;
use App\Models\Promotion;
use App\Models\Staff;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class CalculationSystem extends Component
{
    public $staff_id;
    public function mount($staff_id = 0){
        $this->staff_id = $staff_id;
    }
    private function promotion_stages($rank_id){
        return Promotion::where('rank_id', $rank_id)->where('staff_id', $this->staff_id)->first();
    }
    public function go_excel() 
    {
        return Excel::download(new CS($this->staff_id
    ), 'CS.xlsx');
    }
    
//     private function calc_points($diff)
// {
//     $points = $diff->y; // Start with years

//     if ($diff->m >= 6) {
//         $points++; // Add 1 if months >= 6
//     } else {
//         // The months & days will be carried over to the next lower position
//         return ['points' => $points, 'remaining_months' => $diff->m, 'remaining_days' => $diff->d];
//     }

//     return ['points' => $points, 'remaining_months' => 0, 'remaining_days' => 0];
// }
private function calc_points($diff) {
    $points = 0;

 
    if ($diff->y > 0) {
        $points += $diff->y;
    }
    if ($diff->m >= 6) {
        $points++;
    }

    return $points;
}
    // public function render()
    // {
    //     $today = \Carbon\Carbon::now();
    //     $staff = Staff::where('id', $this->staff_id)->first();
    //     $promotions = Promotion::where('staff_id', $this->staff_id)->get();
    //     $first_promotion = Promotion::where('staff_id', $this->staff_id)->where('rank_id', $staff->current_rank_id)->first();
    //     $second_promotion = $first_promotion ? $this->promotion_stages($first_promotion->previous_rank_id) : null;
    //     $third_promotion = $second_promotion ? $this->promotion_stages($second_promotion->previous_rank_id) : null;
    //     $fourth_promotion = $third_promotion ? $this->promotion_stages($third_promotion->previous_rank_id) : null;
        
    //     $first_promotion_points = $this->calc_points(dateDiff($first_promotion?->promotion_date, $today));
    //     $second_promotion_points = $second_promotion ? $this->calc_points(dateDiff($second_promotion->promotion_date, \Carbon\Carbon::parse($first_promotion->promotion_date)->subDay())) : 0;

    //     $third_promotion_points = $third_promotion ? $this->calc_points(dateDiff($third_promotion->promotion_date, \Carbon\Carbon::parse($second_promotion->promotion_date)->subDay())) : 0;
       

    //     if ($third_promotion) {
    //         $fourth_promotion_points = $this->calc_points(
    //             dateDiff($staff->government_staff_started_date, \Carbon\Carbon::parse($third_promotion->promotion_date)->subDay())
    //         );
    //     } else {
    //         $fourth_promotion_points = 0; 
    //     }
        
    //     $total_points = $first_promotion_points + $second_promotion_points + $third_promotion_points + $fourth_promotion_points;
    //     return view('livewire.calculation-system',[
    //         'staff' => $staff,
    //         'promotions' => $promotions,
    //         'today' => $today,
    //         'first_promotion' => $first_promotion,
    //         'second_promotion' => $second_promotion,
    //         'third_promotion' => $third_promotion,
    //         'fourth_promotion' => $fourth_promotion,
    //         'first_promotion_points' => $first_promotion_points,
    //         'second_promotion_points' => $second_promotion_points,
    //         'third_promotion_points' => $third_promotion_points,
    //         'fourth_promotion_points' => $fourth_promotion_points,
    //         'total_points' => $total_points,
    //     ]);
    // }

    public function render()
{
    $today = \Carbon\Carbon::now();
    $staff = Staff::where('id', $this->staff_id)->first();
    $promotions = Promotion::where('staff_id', $this->staff_id)->get();

    // Build promotion chain
    $promotion_chain = [];
    $current_rank_id = $staff->current_rank_id;

    while ($current_rank_id && count($promotion_chain) < 4) {
        $promotion = Promotion::where('staff_id', $this->staff_id)
                              ->where('rank_id', $current_rank_id)
                              ->first();

        if (!$promotion) break;

        $promotion_chain[] = $promotion;
        $current_rank_id = $promotion->previous_rank_id;
    }

    // Fill segments
    $points_segments = [];

    for ($i = 0; $i < count($promotion_chain); $i++) {
        $start = $promotion_chain[$i]->promotion_date;
        $end = $i === 0 
            ? $today 
            : \Carbon\Carbon::parse($promotion_chain[$i - 1]->promotion_date)->subDay();

        $points_segments[] = $this->calc_points(dateDiff($start, $end));
    }

    // Fill next segment if gov start date is available and promotions < 4
    if (count($promotion_chain) < 4 && count($promotion_chain) > 0) {
        $last_promo_date = \Carbon\Carbon::parse(end($promotion_chain)->promotion_date)->subDay();
        $points_segments[] = $this->calc_points(
            dateDiff($staff->government_staff_started_date, $last_promo_date)
        );
    }

    // Pad with 0s to make 4 segments
    while (count($points_segments) < 4) {
        $points_segments[] = 0;
    }

    $total_points = array_sum($points_segments);

    return view('livewire.calculation-system', [
        'staff' => $staff,
        'promotions' => $promotions,
        'today' => $today,
        'first_promotion' => $promotion_chain[0] ?? null,
        'second_promotion' => $promotion_chain[1] ?? null,
        'third_promotion' => $promotion_chain[2] ?? null,
        'fourth_promotion' => $promotion_chain[3] ?? null,
        'first_promotion_points' => $points_segments[0],
        'second_promotion_points' => $points_segments[1],
        'third_promotion_points' => $points_segments[2],
        'fourth_promotion_points' => $points_segments[3],
        'total_points' => $total_points,
    ]);
}


}
