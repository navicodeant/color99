<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GameSchedule extends Model
{
    use SoftDeletes;

    public function result(){
        return $this->belongsTo(Result::class, 'id','fk_schedule_id');
    }
    
    public function betting(){
        return $this->hasMany(Bidding::class,'fk_schedule_id', 'id');
    }
}
