<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbroadCountry extends Model
{
    public function country()
{
    return $this->belongsTo(Country::class);
}

}
