<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GameTime extends Model
{
    use SoftDeletes;

    public function name(){
        return $this->belongsTo(GameName::class, 'fk_game_name_id');
    }

    public function result(){
        return $this->belongsTo(MatkaResult::class, 'id', 'fk_game_timer_id');
    }

    public function yesterday(){
        return $this->belongsTo(MatkaResult::class, 'id', 'fk_game_timer_id');
    }

    public function wallet() {
    	return $this->belongsTo(Wallet::class, 'fk_user_id', 'fk_user_id'); 
    }

    public function betting(){
        return $this->hasMany(MatkaJantari::class, 'fk_game_timer_id', 'id');
    }
}
