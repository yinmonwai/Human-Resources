<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternalTransfer extends Model
{
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

 



    public function fromRank()
    {
        return $this->belongsTo(Rank::class, 'from_rank_id');
    }

    public function toRank()
    {
        return $this->belongsTo(Rank::class, 'to_rank_id');
    }

    public function fromDivision()
    {
        return $this->belongsTo(Rank::class, 'from_division_id');
    }

    public function toDivision()
    {
        return $this->belongsTo(Rank::class, 'to_division_id');
    }








}
