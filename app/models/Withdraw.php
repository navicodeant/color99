<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\User;
class Withdraw extends Model
{
    use SoftDeletes;

    protected $table = 'withdraw';

    public function user(){
        return $this->belongsTo(User::class, 'fk_user_id');
    }

    public function method(){
        return $this->belongsTo(PaymentMethod::class, 'fk_payment_method_id');
    }

    public function wallet(){
        return $this->belongsTo('App\models\Wallet', 'fk_wallet_id', 'id');
    }
    
    public function bank(){
        return $this->belongsTo("App\BankAccount", 'bank_id', 'id');
    }

    public function assign(){
        return $this->belongsTo("App\models\Assign", 'id','request_id');
    }
}
