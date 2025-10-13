<?php

namespace App\Http\Controllers\Admin;

use App\BankAccount;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\models\GameTime;
use App\models\Wallet;
use App\models\Bidding;
use App\models\MatkaJantari;
use App\models\GameName;
use App\models\Withdraw;
use App\models\GameSchedule;
use App\models\Result;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $get = User::with('referralBy')->where('fk_role_id','user');
        if(\Request::get('search') != null)
        {
            $get = $get->where('mobile', 'LIKE', '%'.\Request::get('search').'%')->orWhere('name', 'LIKE', '%'.\Request::get('search').'%');
        }
        if(\Request::get('referral') != null)
        {
            $get = $get->whereIn('id', User::referral(\Request::get('referral')));
        }
        $get = $get->orderBy('id', 'DESC')->paginate(10);
        return view('admin.pages.user.index', compact('get'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    // page for change password
    public function create()
    {
        return view('admin.pages.setting.masterpassword');
    }


    public function userStatus($id, $status)
    {
        $find = User::find($id);
        if($find)
        {
            $find->is_active = $status;
            $find->api_token = null;
            $find->save();
            return \Redirect::back()->withInput(['success' => 'Successfully Account is '.($status=="1"?"Active":'Ban')]);
        }else{
            return \Redirect::back()->withInput(['errorMsg' => 'User not found']);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    // change master password
    public function store(Request $request)
    {
        // dd($request->all());
        $rule = [
            'old' => 'required',
            'new' => 'required',
            'confirm' => 'required',
        ];

        $message = [
            'old.required' => 'Enter Old Password',
            'new.required' => 'Enter New Password',
            'confirm.required' => 'Enter Confirm Password',
        ];  
        $request->validate($rule, $message);
        $take = User::where('id', \Auth::id())->first();
        if ($take) {
            if ($request->new === $request->confirm) {
                if (\Hash::check($request->old, $take->password)) {
                    
                    $take->password = \Hash::make($request->new);
                    try {
                        $take->save();
                        return \Redirect::back()->withInput(['success' => 'Password changed successfully']); 
                    } catch (Exception $e) {
                        return \Redirect::back()->withInput(['error' => $e->getMessage()]); 
                    }
                } else {
                    return \Redirect::back()->withInput(['error' => 'Old password does not match']);
                }
            } else {
                return \Redirect::back()->withInput(['error' => 'New password and old password doesn`t match']);
            }
        } else {
            return \Redirect::back()->withInput(['error' => 'No Password Yet in Wallet']);
        }
    }


    public function changeUserPassword(Request $request)
    {
        $rule = [
            'old' => 'required',
            'new' => 'required',
            'confirm' => 'required',
        ];

        $message = [
            'old.required' => 'Enter Old Password',
            'new.required' => 'Enter New Password',
            'confirm.required' => 'Enter Confirm Password',
        ];  

        $request->validate($rule, $message);
        $take = User::where('id', \Auth::id())->first();
        if ($take) {
            if ($request->new === $request->confirm) {
                if (\Hash::check($request->old, $take->password)) {
                    $take->password = \Hash::make($request->new);
                    try {
                        $take->save();
                        return \Redirect::back()->withInput(['success' => 'Password changed successfully']); 
                    } catch (Exception $e) {
                        return \Redirect::back()->withInput(['error' => $e->getMessage()]); 
                    }
                } else {
                    return \Redirect::back()->withInput(['error' => 'Old password does not match']);
                }
            } else {
                return \Redirect::back()->withInput(['error' => 'New password and old password doesn`t match']);
            }
        } else {
            return \Redirect::back()->withInput(['error' => 'No Password Yet in Wallet']);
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
        // $data = GameTime::with('name')->where('fk_user_id', $id)->get();
        // $wallet = Wallet::where('fk_user_id', $id)->first();
        // $data = Bidding::with(['number', 'game'])->where('fk_user_id', $id)->orderBy('id','DESC');
        $data = GameSchedule::with(['result', 'betting'=>function($q) use ($id){
            $q->where('fk_user_id', $id)->withTrashed();
        }])->take(20)->orderBy('id', 'DESC')->get();
        foreach($data as $g)
        {
            $g->totalDeleted = Bidding::where('fk_schedule_id', $g->id)->withTrashed()->whereNotNull('deleted_at')->where('fk_user_id', $id)->count();
            $date=date_create($g->start);
            $g->start = date_format($date,"d/m/Y h:i a");
            $g->time = date_format($date,"h:i a");
            if($g->betting)
            {
                foreach($g->betting as $b)
                {
                    $b->time = $g->time;
                }
            }
        }
        // if(\Request::get('name') != null)
        // {
        //     $data= $data->where('fk_game_timer_id', \Request::get('name'));
        // }
        // if(\Request::get('date') != null)
        // {
        //     $data = $data->whereDate('created_at', \Request::get('date'));
        // }
        // $data = $data->get();
        $game = GameName::orderBy('name', 'ASC')->get();
        $id = $id;
        return view('admin.pages.user.playdetail', compact('data', 'wallet', 'id', 'game'));
        
    }

    public function restoreBetting(){
        if(\Request::get('user_id') && \Request::get('schedule'))
        {
            $schedule = GameSchedule::find(\Request::get('schedule'));
            $result = Result::where('fk_schedule_id', $schedule->id)->first();
            $bidding = Bidding::where('fk_schedule_id', $schedule->id)->withTrashed()->where('fk_user_id', \Request::get('user_id'))->get();
            $lastOk = Bidding::where('fk_schedule_id', $schedule->id)->where('fk_user_id', \Request::get('user_id'))->orderBy('id', 'DESC')->first();
            if($result)
            {
                foreach($bidding as $b)
                {
                    if($b->deleted_at != null)
                    {
                        $b->fk_wallet_id = $lastOk->fk_wallet_id;
                        $b->fk_result_id = $result->id;
                        if($b->type == "a")
                        {
                            if($b->fk_number_id == $result->a)
                            {
                                $b->status = 'win';
                            }else{
                                $b->status = "loss";
                            }
                        }
                        if($b->type == "b")
                        {
                            if($b->fk_number_id == $result->b)
                            {
                                $b->status = 'win';
                            }else{
                                $b->status = "loss";
                            }
                        }
                        if($b->type == "j")
                        {
                            if($result ->fk_number_id == "00")
                            {
                                $result->fk_number_id = 100;
                            }
                            if($b->fk_number_id == $result->fk_number_id)
                            {
                                $b->status = 'win';
                            }else{
                                $b->status = "loss";
                            }
                        }
                        $b->deleted_at = null;
                        $b->save();
                    }
                }
                $Winbidding = Bidding::where('fk_schedule_id', $schedule->id)->where('status', 'win')->whereNull('fk_win_wallet_id')->where('fk_user_id', \Request::get('user_id'))->get();
                if($Winbidding)
                {
                    foreach($Winbidding as $w)
                    {
                        $check = Wallet::where('fk_user_id', $w->fk_user_id)->where("game_use","dm")->where('fk_bidding_id', $w->id)->first();
                        if(!$check)
                        {
                            $win = new Wallet;
                            $win->fk_user_id = $w->fk_user_id;
                            if($w->type == "j")
                            {
                                $win->amount = (float)$w->amount*90;
                                $win->balance = (float)$w->amount*90;
                            }else{
                                $win->amount = (float)$w->amount*9;
                                $win->balance = (float)$w->amount*9;
                            }
                                
                            $win->transection = 'credit';
                            $win->type = "win";
                            $win->status = "success";
                            $win->fk_bidding_id = $w->id;
                            $win->game_use="dm";
                            $win->save();
                            $w->fk_win_wallet_id = $win->id;
                            $w->fk_result_id = $result->id;
                            $w->save();
                        }
                    }
                }
                return \Redirect::back()->withInput(['success' => 'Successfully Bet Ok and win amount shared and Result already declared']);
            }else{
                foreach($bidding as $b)
                {
                    if($b->deleted_at != null)
                    {
                        $b->fk_wallet_id = $lastOk->fk_wallet_id;
                        $b->deleted_at = null;
                        $b->save();
                    }
                }
                return \Redirect::back()->withInput(['success' => 'Game is runing but betting is restore and wait to result for response']);
            }
        }else{
            return \Redirect::back()->withInput(['error' => 'Invalid Request']);
        }
    }

    public function userHarf($id)
    {
        $user = User::find($id);
        $endpoint = "http://172.105.38.244:84/api/v1/result/".$id."?limit=192&partner=8";
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', $endpoint);

        // url will be: http://my.domain.com/test.php?key1=5&key2=ABC;

        $statusCode = $response->getStatusCode();
        $content = $response->getBody();
        try {
            $content = json_decode($response->getBody(), true);
            
            return view('admin.pages.user.harf', compact('user', 'content'));
        } catch (\Throwable $th) {
            return \Redirect::back()->withInput(['error' =>'Oops something want to wrong']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $find = User::find($id);
        if($find)
        {
            if(\Request::get('status') == "1")
            {
                $find->mobile_verified_at = date('Y-m-d H:i:s');
                $message = "Successfully Verified";
            }else{
                $find->mobile_verified_at = null;
                $message = "Successfully Unverified";
            }
            $find->save();
            return \Redirect::back()->withInput(['success' => $message]);
        }else{
            return \Redirect::back()->withInput(['error' => 'Invalid Request']);
        }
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

    public function userPassword(Request $request)
    {
        $find = User::find($request->user_id);
        if($find)
        {
            $find->password = \Hash::make($request->password);
            $find->save();
            return \Redirect::back()->withInput(['success' => 'Successfully Password Change']);
        }else{
            return \Redirect::back()->withInput(['error' => "Invalid Request"]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::find($id);
        if($user)
        {
            $bidding = Bidding::where('fk_user_id', $id)->delete();
            $wallet = Wallet::where('fk_user_id', $id)->delete();
            $withdraw=Withdraw::where('fk_user_id', $id)->delete();
            $bank = BankAccount::where('user_id', $id)->delete();
            $user->delete();
            return \Redirect::back()->withInput(['success' => "Successfully Delete User"]);
        }else{
            return \Redirect::back()->withInput(['error' => "User not found"]);
        }    
    }

    public function matkaHistory($id)
    {
        $data = GameTime::with(['name', "betting"=>function($query)use($id){
            $query->where('fk_user_id', $id);
            if(\Request::get('date') != null)
            {
                $query->whereDate('created_at', \Request::get('date'));
            }else{
                $query->whereDate('created_at', date('Y-m-d'));
            }
        }]);
        if(\Request::get('game') != null)
        {
            $data = $data->where('id', \Request::get('game'));
        }
        $data = $data->orderBy('end_time', 'DESC')->get();
        $user = User::find($id);
        // $data = Bidding::with(['number', 'game' => function($query)  {
        //     $query->whereHas('name', function($q)  {
        //        if (\Request::get('name') != null) {
        //             $q->where('name', 'LIKE', '%'.\Request::get('name').'%');
        //         } 
        //     });
        // }])->where('fk_user_id', $id)->get();
        $game = GameTime::with('name')->orderBy('end_time', 'ASC')->get();
        // dd($game);
            
        $id = $id;
        return view('admin.pages.user.matka',compact('data', 'wallet', 'id', 'game', 'user'));
    }

    public function cancelBet($id)
    {
        $find = Wallet::find($id);
        if($find)
        {
            $bidding = MatkaJantari::where('fk_wallet_id', $find->id)->count();
            if($bidding>0)
            {
                $biddingDelete = MatkaJantari::where('fk_wallet_id', $find->id)->delete();
                if($biddingDelete)
                {
                    $find->delete();
                    return \Redirect::back()->withInput(['success' => 'Successfully Delete Bet and Refund Amount in wallet']);
                }
            }else{
                $find->delete();
                return \Redirect::back()->withInput(['success' => 'Successfully Refund Amount in wallet']);
            }
        }else{
            return \Redirect::back()->withInput(['error'=> "invalid Request"]);
        }
        dd($find);
    }
}
