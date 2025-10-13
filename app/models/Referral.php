<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Referral extends Model
{
    use SoftDeletes;

    protected $table = 'referral';

    public function user(){
        return $this->belongsTo('App\User', 'fk_parent_id', 'id');
    }

}
