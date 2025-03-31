<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficeSalary extends Model
{
    public function payscale(){
       return $this->belongsTo(Payscale::class, 'payscale_id');
    }
}
