<?php

namespace App\models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wallet extends Model
{
    use SoftDeletes;

    public static function balance($id){
        $credit = Wallet::where('fk_user_id', $id)->where('status', 'success')->where('transection', 'credit')->sum('amount');
        $debit = Wallet::where('fk_user_id', $id)->where('transection', 'debit')->sum('amount');
        return ['balance' => number_format($credit-$debit, 2, '.', ''), 'credit'=> $credit, 'debit' => $debit];
    }

    public function user(){
        return $this->belongsTo(User::class,'fk_user_id', 'id');
    }
    
    public function request(){
        return $this->belongsTo(Withdraw::class, 'id', 'fk_wallet_id')->with('bank','method')->withTrashed();
    }

    public function bidding(){
        return $this->belongsTo('App\models\Bidding', 'fk_bidding_id','id')->with('game');
    }

    public function biddingMatka(){
        return $this->belongsTo('App\models\MatkaJantari', 'fk_bidding_id','id')->with('game');
    }
}
