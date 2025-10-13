<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\models\Token;
use App\models\Referral;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return api(['data' => auth()->user()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(strlen($request->mobile) == 10)
        {
            $check = User::where('mobile', 'LIKE', '%'.$request->mobile.'%')->first();
            if(!$check)
            {
                $id = User::orderBy('id', 'DESC')->first();
                $save = new User;
                $save->name = $request->name;
                $save->user_id = $request->mobile;
                $save->mobile = $request->mobile;
                $save->password = \Hash::make($request->password);
                $save->referal_code = $request->mobile;
                $save->fk_role_id="user";
                $save->is_active = '1';
                $saved = $save->save();
                if($saved)
                {
                    $save->referal_code = substr($request->name, 0, 4).''.substr($save->user_id, 4, 10);
                    $save->save();
                    if(isset($request->referral) && $request->referral)
                    {
                        $findUser = User::where('referal_code', $request->referral)->first();
                        if($findUser)
                        {
                            $referral = new Referral;
                            $referral->fk_parent_id = $findUser->id;
                            $referral->fk_referral_user_id = $save->id;
                            $referral->save();
                        }
                    }
                    if(\Request::get('version') != "new")
                    {
                        $otp = rand(1000, 9999);
                        $token = new Token;
                        $token->fk_user_id = $save->id;
                        $token->token = $otp;
                        $token->save();
                        // $api = "http://103.255.103.24/api/send_transactional_sms.php?username=u6279&msg_token=yJKyN4&sender_id=BJJSYS&message=Your+Verification+code+is+".$otp."+BajajSys+SPL&mobile=".$save->mobile;
                        $api = "http://146.88.24.105:8080/vendorsms/pushsms.aspx?user=ajay&password=ajay&msisdn=".$save->mobile."&sid=BJJSYS&msg=Your%20Verification%20code%20is%20".$otp."%20BajajSys%20SPL&fl=0&gwid=2";
                        // $msg = "Your%20Diamond%20Win%20Verification%20code%20is%20".$otp;
                        // $api = "http://182.18.182.46/vendorsms/pushsms.aspx?user=bajajsys&password=4125&msisdn=91".$save->mobile."&sid=BJJSYS&msg=".$msg."&fl=0&gwid=2";
                        $response = file_get_contents($api);
                        return api(['success' => 'Successfully Account Create', 'id'=>$token->id]);
                    }else{
                        return api(['success' => 'Successfully Account Create']);
                    }
                }
            }else{
                return api()->notValid(['errorMsg' => 'Mobile number already exist']);
            }

        }else{
            return api()->notValid(['errorMsg' => 'Invalid Mobile Number']);   
        }
    }

    /**
     * User mobile number verify
     */

     public function verify(Request $request){
        $find = Token::find($request->id);
        if($find)
        {
            if($find->token == $request->otp)
            {
                $user = User::find($find->fk_user_id);
                if($user)
                {
                    $user->mobile_verified_at = date('Y-m-d H:m');
                    $user->api_token = str_random(60);
                    $saved = $user->save();
                    if($saved)
                    {
                        $find->delete();
                        return api(['success' => 'Successfully Verified', "data"=>$user]);
                    }else{
                        return api()->notValid(['errorMsg' => 'Your Number not Verify']);
                    }
                }else{
                    return api()->notValid(['errorMsg' => 'Invalid Request']);
                }
            }else{
                return api()->notValid(['errorMsg' => 'Invalid OTP']);    
            }
        }else{
            return api()->notValid(['errorMsg' => 'Invalid Request']);
        }
     }

     public function resend($id){
        $find = Token::find($id);
        if($find)
        {
            $count = Token::where('fk_user_id', $find->fk_user_id)->whereDate('created_at', date('Y-m-d'))->count();
            if($count<3)
            {
                $user = User::find($find->fk_user_id);
                $otp = rand(1000, 9999);
                $token = new Token;
                $token->fk_user_id = $find->fk_user_id;
                $token->token = $otp;
                $token->save();
                // $api = "http://103.255.103.24/api/send_transactional_sms.php?username=u6279&msg_token=yJKyN4&sender_id=BJJSYS&message=Your+Verification+code+is+".$otp."+BajajSys+SPL&mobile=".$user->mobile;
                $api = "http://146.88.24.105:8080/vendorsms/pushsms.aspx?user=ajay&password=ajay&msisdn=".$user->mobile."&sid=BJJSYS&msg=Your%20Verification%20code%20is%20".$otp."%20BajajSys%20SPL&fl=0&gwid=2";
                $response = file_get_contents($api);
                return api(['success' => 'Successfully Account Create', 'id'=>$token->id, 'disable'=>false]);   
            }else{
                return api()->notValid(['errorMsg' => 'Too Many time request', 'disable'=>true]);
            }
        }else{
            return api()->notValid(['errorMsg' => 'Invalid Request']);
        }
     }

     public function forgot(Request $request){
        $find = User::where('mobile', $request->mobile)->first();
        if($find)
        {
            $otp = rand(1000, 9999);
            $token = new Token;
            $token->fk_user_id = $find->id;
            $token->token = $otp;
            $token->save();
        //    $msg = "Your%20Diamond%20Win%20Verification%20code%20is%20".$otp;
//            $api = "http://myziomart.in/vendorsms/pushsms.aspx?user=azinfotech&password=123456&msisdn=".$find->mobile."&sid=CMPANY&msg=%22.$msg.%22&fl=0&gwid=2";
//            file_get_contents($api);
            // $api = "http://182.18.182.46/vendorsms/pushsms.aspx?user=bajajsys&password=4125&msisdn=91".$find->mobile."&sid=INFOTP&msg=".$msg."&fl=0&gwid=2";
            // $api = "http://103.255.103.24/api/send_transactional_sms.php?username=u6279&msg_token=yJKyN4&sender_id=BJJSYS&message=Your+Verification+code+is+".$otp."+BajajSys+SPL&mobile=".$find->mobile;
            $api = "http://146.88.24.105:8080/vendorsms/pushsms.aspx?user=ajay&password=ajay&msisdn=".$find->mobile."&sid=BJJSYS&msg=Your%20Verification%20code%20is%20".$otp."%20BajajSys%20SPL&fl=0&gwid=2";
            $response = file_get_contents($api);
            return api(['id' => $token->id, 'res'=>$response]);
        }else{
            return api()->notValid(['errorMsg' => 'Invalid Mobile Number']);
        }
     }

     public function newPassword(Request $request)
     {
         $user = auth()->user();
         $user->password = \Hash::make($request->password);
         $user->save();
         return api(['success' => 'Successfully Update Password']);
     }

     /**
      * Login User Account
      */

    public function login(Request $request)
    {
        $credentials = $request->only('mobile', 'password');
        
        if (\Auth::attempt($credentials)) {
            $user = auth()->user();
            if(\Request::get('verified') == '1')
            {
                if($user->mobile_verified_at == null)
                {
                    return api()->notValid(['errorMsg' => 'Your Account not Verified']);
                }
            }
            if($user->is_active == "1")
            {
                $user->api_token = str_random(60);
                $user->save();
                return api(['data' => $user]);
            }else{
                \Auth::logout();
                return api()->notValid(['errorMsg' => 'Your Account is deactivate please contact to administrator']);    
            }
        }else{
            return api()->notValid(['errorMsg' => 'Invalid Mobile Number & Password']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function changePassword(Request $request)
    {
        $user = auth()->user();
        if (\Hash::check($request['old_password'], $user->password)) {
            
            $user->password  = \Hash::make($request['new_password']);
            $saved = $user->save();
            if($saved)
                return api(['success' => 'Successfully Password Changed']);
            return api()->notValid(['errorMsg' => 'Password is not changed']);
        }else{
            return api()->notValid(['errorMsg' => 'Old Password is not matched']);
        }
    }

    public function sendMessage(){
       $api = "https://api.telegram.org/bot1396224751:AAGLhnHnZAatcGq99c7umBG2EGRMqzV1KZA/sendmessage?chat_id=@diamondwinapp&text=".\Request::get('message').' https://wa.me/91'.auth()->user()->mobile;
       $response = file_get_contents($api);
       return api(['data'=>$response]);
    }
}
