<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MatkaResult extends Model
{
    use SoftDeletes;
    public function game(){
        return $this->belongsTo(GameTime::class, 'fk_game_timer_id')->with('name');
    }
}
