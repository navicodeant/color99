<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\models\Wallet;
use App\models\Referral;
use Illuminate\Database\Eloquent\SoftDeletes;
class User extends Authenticatable
{
    use Notifiable;
    use SoftDeletes;


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public static function balance($id){
        $credit = Wallet::where('fk_user_id', $id)->where('status', 'success')->where('transection', 'credit')->sum('amount');
        $debit = Wallet::where('fk_user_id', $id)->where('transection', 'debit')->sum('amount');
        return ['balance' => number_format($credit-$debit, 2, '.', ''), 'credit'=> $credit, 'debit' => $debit];
    }

    public static function userBalance($id)
    {
        $credit = Wallet::where('fk_user_id', $id)->where('status', 'success')->where('transection', 'credit')->sum('amount');
        $debit = Wallet::where('fk_user_id', $id)->where('transection', 'debit')->sum('amount');
        return number_format($credit-$debit, 2, '.', '');
    }

    public static function search($value){
        $array = [];
        $get = User::where('mobile', 'LIKE', '%'.$value.'%')->get();
        if(!$get->isEmpty())
        {
            foreach($get as $g)
            {
                array_push($array, $g->id);
            }
        }
        return $array;
    }

    public function referralBy(){
        return $this->belongsTo(Referral::class, 'id','fk_referral_user_id')->with('user');
    }

    public static function referral($id){
        $array = [];
        $get = Referral::where("fk_parent_id", $id)->get();
        if($get->isEmpty())
        {
            array_push($array, 0);
        }else{
            foreach($get as $g)
            {
                array_push($array, $g->fk_referral_user_id);
            }
        }
        return $array;
    }

    public static function NotificationSend($message, $heading)
    {
        
        $key = "cbe95403-c7bf-4ff1-bcb1-c186d0f6dd35";
        $auth = "YWI5ZjliNWYtODkwZS00M2I2LThjZjktYTdiNjE0MjAxNTIz";
        $content = array(
            "en" => $message
            );
        $heading = ["en"=>$heading];
    
        $fields = array(
            'app_id' => $key,
            'included_segments' => array('All'),
            'data' => array("foo" => "bar"),
            'large_icon' =>"http://1x90.in/assets/images/1x90.webp",
            'contents' => $content,
            "headings" => $heading
        );
    
        $fields = json_encode($fields);
            print("\nJSON sent:\n");
            print($fields);
            
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
                                                        'Authorization: Basic '.$auth));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                curl_setopt($ch, CURLOPT_HEADER, FALSE);
                curl_setopt($ch, CURLOPT_POST, TRUE);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);    
            
                $response = curl_exec($ch);
                curl_close($ch);
            
    }
}
