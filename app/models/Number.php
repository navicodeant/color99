<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Number extends Model
{
    use SoftDeletes;


    public function bidding(){
        return $this->hasMany(Bidding::class, 'fk_number_id');
    }
}
