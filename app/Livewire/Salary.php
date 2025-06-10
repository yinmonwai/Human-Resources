<?php

namespace App\Livewire;

use App\Models\Division;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Salary as ModelsSalary;
use App\Models\Staff;
use App\Models\Rank;
use Livewire\Attributes\On;

class Salary extends Component
{
    use WithPagination;
    public $total_current_salary, $total_salary_before_promotion,$total_salary_before_increment;
    public $confirm_delete = false;
    public $confirm_edit = false;
    public $confirm_add = false;
    public $view_modal = false;
    public $actual_current_salary = null;
    public $actual_promition_rate = null;
    public $actual_before_increment_rate = null;
    public $addition_education = null;
    public $addition_ration = null;
    public $addition = null;
    public $deduction_tax = null;
    public $deduction_insurance = null;
    public $deduction = null;
    public $seniority_deduction = null;
    public $unleave_deduction = null;
    public $total_salary = null;
    public $message = null;
    public $status,$rank, $difference,$salary;
    public $retire_type_filter;
    public $staffId;
    public $currentRankId, $ranks,$currentDivisionId,$divisions;
    public $current_salary_from_date,$current_salary_to_date,$before_increment_from_date,$before_increment_to_date,$before_promotion_from_date,$before_promotion_to_date;
    public $salary_search,$division_id, $staff_name, $rank_name, $salary_id, $salary_month, $current_salary, $current_salary_day, $previous_salary_before_increment, $previous_salary_before_increment_day,$previous_salary_before_promotion,$previous_salary_before_promotion_day,  $actual_salary;
    public $modal_title, $submit_button_text, $cancel_action, $submit_form;

    protected $rules = [
        // 'staff_name' => 'required|exists:staffs,id',
        // 'rank_name' => 'required|exists:ranks,id',
        'salary_month' => 'required|date',
        // 'current_salary' => 'required',
        // 'current_salary_day' => 'required',
        // 'previous_salary_before_increment' => 'required',
        // 'previous_salary_before_increment_day' => 'required',
        // 'previous_salary_before_promotion' => 'required',
        // 'previous_salary_before_promotion_day' => 'required',
        // 'addition' => 'required',
        // 'addition_education' => 'required',
        // 'addition_ration' => 'required',
        // 'deduction' => 'required',
        // 'deduction_insurance' => 'required',
        // 'deduction_tax' => 'required',
        'actual_salary' => 'required',
        // 'division_id' => 'required',
        // 'current_salary_from_date' => 'required|date',
        // 'current_salary_to_date'    => 'required|date',
        // 'before_increment_from_date' => 'required|date',
        // 'before_increment_to_date'    => 'required|date',
        // 'before_promotion_from_date' => 'required|date',
        // 'before_promotion_to_date'    => 'required|date',
        'total_salary' => 'required',
    ];



    // current_salary_day start
    public function currentSalary()
    {
        if($this->current_salary_from_date && $this->current_salary_to_date){
            $from = Carbon::parse($this->current_salary_from_date);
            $to = Carbon::parse($this->current_salary_to_date);
            $this->current_salary_day = $from->diffInDays($to) +1;
        }else {
            $this->current_salary_day = null;
        }
    }

    public function updatedCurrentSalaryFromDate()
{
    $this->currentSalary();
    $this->currentSalaryRate();
    $this->calculateTotalSalary();
    $this->difference();
}

public function updatedCurrentSalaryToDate()
{
    $this->currentSalary();
    $this->currentSalaryRate();
    $this->calculateTotalSalary();
    $this->difference();
}
//current salary day end

//before increment start
public function beforeIncrement(){
    if($this->before_increment_from_date && $this->before_increment_to_date){
        $from = Carbon::parse($this->before_increment_from_date);
        $to = Carbon::parse($this->before_increment_to_date);
        $this->previous_salary_before_increment_day = $from->diffInDays($to) +1;
    }else {
        $this->previous_salary_before_increment_day = null;
    }
}

public function updatedBeforeIncrementFromDate()
{
    $this->beforeIncrement();
    $this->beforeIncrementRate();
    $this->calculateTotalSalary();
    $this->difference();
}

public function updatedBeforeIncrementToDate()
{
    $this->beforeIncrement();
    $this->beforeIncrementRate();
    $this->calculateTotalSalary();
    $this->difference();
}

//before increment end

//before promotion start
public function beforePromotion(){
    if($this->before_promotion_from_date && $this->before_promotion_to_date){
        $from = Carbon::parse($this->before_promotion_from_date);
        $to = Carbon::parse($this->before_promotion_to_date);
        $this->previous_salary_before_promotion_day = $from->diffInDays($to) +1;
    }else {
        $this->previous_salary_before_promotion_day = null;
    }
}

public function updatedBeforePromotionFromDate()
{
    $this->beforePromotion();
    $this->beforePromotionRate();
    $this->calculateTotalSalary();
    $this->difference();
}

public function updatedBeforePromotionToDate()
{
    $this->beforePromotion();
    $this->beforePromotionRate();
    $this->calculateTotalSalary();
    $this->difference();
}

//before promotion end
//current salary rate
public function currentSalaryRate(){
    if($this->current_salary && $this->current_salary_day){
        $daysInMonth = Carbon::parse($this->salary_month)->daysInMonth;
       return $this->actual_current_salary = number_format(floatval(($this->current_salary_day * $this->current_salary) / $daysInMonth), 2, '.', '');
    }else{
        $this->actual_current_salary = null;
    }
}

public function updatedCurrentSalary()
{
    $this->currentSalaryRate();
    $this->calculateTotalSalary();
    $this->difference();
}

public function updatedCurrentSalaryDay()
{
    $this->currentSalaryRate();
    $this->calculateTotalSalary();
    $this->difference();
}

//current salary rate end

//before promition rate start
public function beforePromotionRate(){
    if($this->previous_salary_before_promotion && $this->previous_salary_before_promotion_day){
        $daysInMonth = Carbon::parse($this->salary_month)->daysInMonth;
        return $this->actual_promition_rate = number_format(floatval(($this->previous_salary_before_promotion * $this->previous_salary_before_promotion_day) / $daysInMonth), 2, '.', '');
    }else{
        $this->actual_promition_rate = null;
    }
}

public function updatedPreviousSalaryBeforePromotion()
{
    $this->beforePromotionRate();
    $this->calculateTotalSalary();
    $this->difference();
}

public function updatedPreviousSalaryBeforePromotionDay(){
    $this->beforePromotionRate();
    $this->calculateTotalSalary();
    $this->difference();
}
//before promition rate end

//before increment rate start
public function beforeIncrementRate(){
    if($this->previous_salary_before_increment && $this->previous_salary_before_increment_day || $this->salary_month){
        $daysInMonth = Carbon::parse($this->salary_month)->daysInMonth;
       return $this->actual_before_increment_rate = number_format(floatval(($this->previous_salary_before_increment * $this->previous_salary_before_increment_day) / $daysInMonth), 2, '.', '');
    }else{
        $this->actual_before_increment_rate = null;
    }
}

public function UpdatedPreviousSalaryBeforeIncrement(){
    $this->beforeIncrementRate();
    $this->calculateTotalSalary();
    $this->difference();
}

public function updatedSalaryMonth(){
    $this->beforeIncrementRate();
    $this->calculateTotalSalary();
    $this->difference();
    $this->beforePromotionRate();
    $this->currentSalaryRate();
}
public function updatedPreviousSalaryBeforeIncrementDay(){
    $this->beforeIncrementRate();
    $this->calculateTotalSalary();
    $this->difference();
}
//before increment rate end

// difference start
public function difference(){
    if($this->total_salary && $this->actual_salary){
        $this->difference = number_format(floatval($this->total_salary - $this->actual_salary), 2, '.', '');
    }
}

public function updatedTotalSalary(){
    $this->difference();
    $this->calculateTotalSalary();
}

public function updatedActualSalary(){
    $this->difference();
    $this->calculateTotalSalary();
}

// difference end

//total salary start
public function updatedActualCurrentSalary($value)
{
    $this->calculateTotalSalary();
}

public function updatedActualPromitionRate($value)
{
    $this->calculateTotalSalary();
}

public function updatedActualBeforeIncrementRate($value)
{
    $this->calculateTotalSalary();
}

public function updatedAdditionEducation($value)
{
    $this->calculateTotalSalary();
}

public function updatedAdditionRation($value)
{
    $this->calculateTotalSalary();
}

public function updatedAddition($value)
{
    $this->calculateTotalSalary();
}

public function updatedDeductionTax($value)
{
    $this->calculateTotalSalary();
}

public function updatedDeductionInsurance($value)
{
    $this->calculateTotalSalary();
}

public function updatedDeduction($value)
{
    $this->calculateTotalSalary();
}

public function calculateTotalSalary()
{
    if($this->actual_current_salary||$this->actual_promition_rate||$this->actual_before_increment_rate||$this->addition_education||$this->addition_ration||$this->addition||$this->deduction_tax|| $this->deduction_insurance||$this->deduction||$this->seniority_deduction||$this->unleave_deduction){
        
    
    $totalAdditions = floatval($this->actual_current_salary ?? null) 
                   + floatval($this->actual_promition_rate ?? null)
                   + floatval($this->actual_before_increment_rate ?? null)
                   + floatval($this->addition_education ?? null)
                   + floatval($this->addition_ration ?? null)
                   + floatval($this->addition ?? null);
    
    $totalDeductions = floatval($this->deduction_tax ?? null)
                    + floatval($this->deduction_insurance ?? null)
                    + floatval($this->deduction ?? null)+ floatval($this->seniority_deduction ?? null)+ floatval($this->unleave_deduction);
    
    $this->total_salary = number_format($totalAdditions - $totalDeductions, 2, '.', '');
}
}
public function updateActualCurrentSalary(){
    $this->totalSalary();
}


    public function add_new()
    {

        $this->resetValidation();
        $this->reset([
            'staff_name',
            'rank_name',
            'salary_month',
            'current_salary',
            'current_salary_day',
            'previous_salary_before_increment',
            'previous_salary_before_increment_day',
            'previous_salary_before_promotion',
            'previous_salary_before_promotion_day',
            'addition',
            'addition_education',
            'addition_ration',
            'deduction',
            'deduction_insurance',
            'deduction_tax',
            'seniority_deduction',
            'unleave_deduction',
            'actual_salary',
            'division_id',
            'current_salary_from_date',
            'current_salary_to_date'   ,
            'before_increment_from_date',
            'before_increment_to_date'   ,
            'before_promotion_from_date',
            'before_promotion_to_date',
            'total_salary'   
        ]);
        $this->confirm_add = true;
        $this->confirm_edit = false;
    }

    public function submitForm()
    {
        if ($this->confirm_add) {
            $this->createSalary();
        } else {
            $this->updateSalary();
        }
    }

    public function createSalary()
    {
       
        $this->validate();
        ModelsSalary::create([
            'staff_id' => $this->staff_id,
            'rank_id' => $this->currentRankId,
            'salary_month' => $this->salary_month . '-01',
            'current_salary' => $this->current_salary,
            'current_salary_day' => $this->current_salary_day,
            'previous_salary_before_increment' => $this->previous_salary_before_increment,
            'previous_salary_before_increment_day' => $this->previous_salary_before_increment_day,
            'previous_salary_before_promotion' => $this->previous_salary_before_promotion,
            'previous_salary_before_promotion_day' => $this->previous_salary_before_promotion_day,
            'addition' => $this->addition,
            'addition_education' => $this->addition_education,
            'addition_ration' => $this->addition_ration,
            'deduction' => $this->deduction,
            'deduction_insurance' => $this->deduction_insurance,
            'deduction_tax' => $this->deduction_tax,
            'seniority_deduction' => $this->seniority_deduction,
            'unleave_deduction' => $this->unleave_deduction,
            'actual_salary' => $this->actual_salary,
            'division_id' => $this->currentDivisionId ,
            'current_salary_from_date' => $this->current_salary_from_date,
            'current_salary_to_date'    => $this->current_salary_to_date,
            'before_increment_from_date' => $this->before_increment_from_date,
            'before_increment_to_date'    => $this->before_increment_to_date,
            'before_promotion_from_date' => $this->before_promotion_from_date,
            'before_promotion_to_date'    => $this->before_promotion_to_date,
            'total_salary' => $this->total_salary,
        ]);
        $this->message = 'Created successfully.';
        $this->close_modal();
    }
    public function close_modal()
    {
        $this->resetValidation();
        $this->reset([
            'staff_name',
            'rank_name',
            'salary_month',
            'current_salary',
            'current_salary_day',
            'previous_salary_before_increment',
            'previous_salary_before_increment_day',
            'previous_salary_before_promotion',
            'previous_salary_before_promotion_day',
            'addition',
            'addition_education',
            'addition_ration',
            'deduction',
            'deduction_insurance',
            'deduction_tax',
            'seniority_deduction',
            'unleave_deduction',
            'actual_salary',
            'division_id',
            'current_salary_from_date',
            'current_salary_to_date'   ,
            'before_increment_from_date',
            'before_increment_to_date'   ,
            'before_promotion_from_date',
            'before_promotion_to_date',
            'total_salary'  
            
        ]);
        $this->difference = null; 
        $this->confirm_edit = false;
        $this->confirm_add = false;
        $this->view_modal = false;
    }

    public function edit_modal($id)
    {

        $this->resetValidation();
        $this->confirm_add = false;
        $this->confirm_edit = true;
        $this->salary_id = $id;
        $salary = ModelsSalary::findOrFail($id);
        // dd($salary);
        $this->staff_name = $salary->staff_id;
        $this->rank_name = $salary->currentRankId;
        $this->salary_month = date('Y-m', strtotime($salary->salary_month));
        $this->current_salary = $salary->current_salary;
        $this->current_salary_day = $salary->current_salary_day;
        $this->previous_salary_before_increment = $salary->previous_salary_before_increment;
        $this->previous_salary_before_increment_day = $salary->previous_salary_before_increment_day;
        $this->previous_salary_before_promotion = $salary->previous_salary_before_promotion;
        $this->previous_salary_before_promotion_day = $salary->previous_salary_before_promotion_day;
        $this->addition = $salary->addition;
        $this->addition_education = $salary->addition_education;
        $this->addition_ration = $salary->addition_ration;
        $this->deduction = $salary->deduction;
        $this->deduction_insurance = $salary->deduction_insurance;
        $this->deduction_tax = $salary->deduction_tax;
        $this->seniority_deduction = $salary->seniority_deduction;
        $this->unleave_deduction = $salary->unleave_deduction;
        $this->actual_salary = $salary->actual_salary;
        $this->division_id = $salary->currentDivisionId;
        $this->current_salary_from_date = $salary->current_salary_from_date;
        $this->current_salary_to_date = $salary->current_salary_to_date;
        $this->before_increment_from_date = $salary->before_increment_from_date;
        $this->before_increment_to_date = $salary->before_increment_to_date;
        $this->before_promotion_from_date = $salary->before_promotion_from_date;
        $this->before_promotion_to_date = $salary->before_promotion_to_date;
        $this->total_salary = $salary->total_salary;
        $this->difference = number_format(floatval($salary->total_salary - $salary->actual_salary), 2, '.', '');
        $this->actual_current_salary = $this->currentSalaryRate();
        $this->actual_promition_rate = $this->beforePromotionRate();
        $this->actual_before_increment_rate = $this->beforeIncrementRate();

    }

    public function views_modal($id)
    {
        
        $this->resetValidation();
        $this->confirm_add = false;
        $this->confirm_edit = true;
        $this->salary_id = $id;
        $salary = ModelsSalary::findOrFail($id);
        $this->staff_name = $salary->staff_name;
        $this->rank_name = $salary->currentRankId;
        $this->salary_month = $salary->salary_month;
        $this->current_salary = $salary->current_salary;
        $this->current_salary_day = $salary->current_salary_day;
        $this->previous_salary_before_increment = $salary->previous_salary_before_increment;
        $this->previous_salary_before_increment_day = $salary->previous_salary_before_increment_day;
        $this->previous_salary_before_promotion = $salary->previous_salary_before_promotion;
        $this->previous_salary_before_promotion_day = $salary->previous_salary_before_promotion_day;
        $this->addition = $salary->addition;
        $this->addition_education = $salary->addition_education;
        $this->addition_ration = $salary->addition_ration;
        $this->deduction = $salary->deduction;
        $this->deduction_insurance = $salary->deduction_insurance;
        $this->deduction_tax = $salary->deduction_tax;
        $this->seniority_deduction = $salary->seniority_deduction;
        $this->unleave_deduction = $salary->unleave_deduction;
        $this->actual_salary = $salary->actual_salary;
        $this->division_id = $salary->currentDivisionId;
        $this->current_salary_from_date = $salary->current_salary_from_date;
        $this->current_salary_to_date = $salary->current_salary_to_date;
        $this->before_increment_from_date = $salary->before_increment_from_date;
        $this->before_increment_to_date = $salary->before_increment_to_date;
        $this->before_promotion_from_date = $salary->before_promotion_from_date;
        $this->before_promotion_to_date = $salary->before_promotion_to_date;
        $this->total_salary = $salary->total_salary;
        $this->difference = number_format(floatval($salary->total_salary - $salary->actual_salary), 2, '.', '');
        $this->actual_current_salary = $this->currentSalaryRate();
        $this->actual_promition_rate = $this->beforePromotionRate();
        $this->actual_before_increment_rate = $this->beforeIncrementRate();
        $this->view_modal = true;
    }
    public function updateSalary()
    {
        $this->validate();
        $salary = ModelsSalary::findOrFail($this->salary_id);
        $salary->update([
            'staff_id' => $this->staff_name,
            'rank_id' => $this->currentRankId,
            'salary_month' => $this->salary_month . '-01',
            'current_salary' => $this->current_salary,
            'current_salary_day' => $this->current_salary_day,
            'previous_salary_before_increment' => $this->previous_salary_before_increment,
            'previous_salary_before_increment_day' => $this->previous_salary_before_increment_day,
            'previous_salary_before_promotion' => $this->previous_salary_before_promotion,
            'previous_salary_before_promotion_day' => $this->previous_salary_before_promotion_day,
            'addition' => $this->addition,
            'addition_education' => $this->addition_education,
            'addition_ration' => $this->addition_ration,
            'deduction' => $this->deduction,
            'deduction_insurance' => $this->deduction_insurance,
            'deduction_tax' => $this->deduction_tax,
            'seniority_deduction' => $this->seniority_deduction,
            'unleave_deduction' => $this->unleave_deduction,
            'actual_salary' => $this->actual_salary,
            'division_id' => $this->currentDivisionId,
            'current_salary_from_date' => $this->current_salary_from_date,
            'current_salary_to_date'    => $this->current_salary_to_date,
            'before_increment_from_date' => $this->before_increment_from_date,
            'before_increment_to_date'    => $this->before_increment_to_date,
            'before_promotion_from_date' => $this->before_promotion_from_date,
            'before_promotion_to_date'    => $this->before_promotion_to_date,
            'total_salary' => $this->total_salary,
        ]);
        $this->message = 'Updated successfully.';
        $this->close_modal();
    }

    public function delete_confirm($id)
    {
        $this->salary_id = $id;
        $this->confirm_delete = true;
    }

    public function delete($id)
    {
        ModelsSalary::findOrFail($id)->delete();
        $this->confirm_delete = false;
    }


    #[On('render_salary')]
    public function render_salary()
    {
        $this->render();
    }
   
    public $staff_id;
    public function mount($staff_id)
{
    $this->staff_id = $staff_id;
    $this->staffId = $this->staff_id;
    $staff = Staff::find($this->staffId);
    $this->currentRankId = $staff->current_rank_id;
    $this->ranks = Rank::all();
    $this->currentDivisionId = $staff->current_division_id;
    $this->divisions = Division::all();
}

public $staffs,$staff,$currentRankName;
    public function render()
{
    $this->staffId = $this->staff_id;
    $this->staffs = Staff::where('id', $this->staff_id)->get();
    $this->staff = Staff::find($this->staff_id);
    $this->ranks = Rank::all();

    $this->currentRankName = $staff->currentRank->name?? "";

    $this->divisions = Division::all();
    $this->modal_title = $this->confirm_add ? 'လစာသိမ်းရန်' : 'လစာပြင်ရန်';
    $this->submit_button_text = $this->confirm_add ? 'သိမ်းရန်' : 'သိမ်းရန်';
    $this->cancel_action = 'close_modal';
    $this->submit_form = 'submitForm';

    $salarySearch = '%' . $this->salary_search . '%';
    $salaryQuery = ModelsSalary::query();
    if ($this->salary_search) {
        $this->resetPage();
        $salaryQuery->whereHas('staff', function ($query) use ($salarySearch) {
            $query->where('name', 'LIKE', $salarySearch);
        });
    }
    $salaries = $salaryQuery->where('staff_id', $this->staffId)->with('staff')->paginate();
    // dd($this->total_salary);
    return view('livewire.salary', [
        'staffs' => $this->staffs,
        'ranks' => $this->ranks,
        'staff' => $this->staff,
        'divisions'=> $this->divisions,
        'salaries' => $salaries,   
        'actual_current_salary' => $this->actual_current_salary,
        'actual_promition_rate' => $this->actual_promition_rate,
        'actual_before_increment_rate' => $this->actual_before_increment_rate,
        'difference' => $this->difference,
        'total_salary' => $this->total_salary
        
    ]);
}
}