<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficeSalary extends Model
{
    public function payscale(){
        $this->hasMany(Payscale::class);
    }
}
