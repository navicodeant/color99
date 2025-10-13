<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\models\WalletPassword;
use App\models\Wallet;
use App\models\Bidding;
use App\models\MatkaJantari;

class WalletController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $get = Wallet::with(['bidding','biddingMatka','request','user']);
        if(\Request::get('game_by') != null)
        {
            $get = $get->where('game_use', \Request::get('game_by'));
        }
        if(\Request::get('search') != null)
        {
            $get = $get->whereIn('fk_user_id', User::search(\Request::get('search')));
        }
        
        if(\Request::get('type') != null)
        {
            $get = $get->where('transection', \Request::get('type'));
        }

        if(\Request::get('date') != null)
        {
            $get = $get->whereDate('created_at', 'LIKE', '%'.\Request::get('date').'%');
        }

        if(\Request::get('transection') != null)
        {
         
            $get = $get->where('type',  \Crypt::decrypt(\Request::get('transection')));
        }

        if(\Request::get('method') != null)
        {
            $get = $get->where('payment_status', \Request::get('method'));
        }

        if(\Request::get('by') != null)
        {
            if(\Request::get('by') == 'admin')
            {
                $get = $get->where('payment_by', null);
            }else{
                $get = $get->whereIn('payment_by', [\Request::get('by'), null]);
            }
        }

        $get = $get->orderBy('id', 'DESC')->paginate(20);

        if(\Request::get('test') != null)
        {
            dd($get);
        }
        
        return view('admin.pages.wallet.index', compact('get'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.pages.setting.walletpassword');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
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
        $take = WalletPassword::first();
        if ($take) {
            if ($request->new === $request->confirm) {
                if (\Hash::check($request->old, $take->password)) {
                    $take->password = \Hash::make($request->old);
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
     * Display the specified resource. Approval 
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $find = Wallet::find($id);
        if($find)
        {
            $find->status = "success";
            $saved = $find->save();
            if($saved)
            {
                return \Redirect::back()->withInput(['success' => 'Wallet transection Status Successfully updated']);    
            }else{
                return \Redirect::back()->withInput(['error' => 'Wallet transection Status not update']);    
            }
        }else{
            return \Redirect::back()->withInput(['error' => 'Wallet transection not found']);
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
        $get = Wallet::where('fk_user_id', $id);
        if(\Request::get('type') != null)
        {
            $get = $get->where('transection', \Request::get('type'));
        }

        if(\Request::get('date') != null)
        {
            $get = $get->whereDate('created_at', 'LIKE', '%'.\Request::get('date').'%');
        }

        if(\Request::get('transection') != null)
        {
            $get = $get->where('type', \Request::get('transection'));
        }

        $get = $get->orderBy('id', 'DESC')->paginate(20);
        return view('admin.pages.user.wallet', compact('get'));
    }


    public function adminAddMoney(){
        return view('admin.pages.add_money.add_money');
    }

    public function validPass(Request $request)
    {
        $take = WalletPassword::first();
        if (\Hash::check($request['password'], $take->password)) {
            return ['status' => true, 'msg' => 'Password is valid'];
        }else{
            return ['status'=>false,'msg'=> 'Invalid Password'];
        }   
    }

    public function SearchUser()
    {
        $users = User::where('mobile', 'LIKE', '%'.\Request::get('mobile').'%')->where('is_active', '1')->get();
        foreach($users as $u)
        {
            $u->balance = $u->userBalance($u->id);
        }
        return $users;
    }

    public function creditAmount(Request $request)
    {
        $take = WalletPassword::first();
        if (!\Hash::check($request['password'], $take->password)) {
            return ['status'=>false,'message'=> 'Invalid Password'];
        }
        $user = User::find($request->user);
        $findCheck = Wallet::where('fk_user_id', $user->id)
        ->where('amount', $request['amount'])
        ->where('transection', $request['transection'])
        ->where('type', 'add_money')
        ->whereDate('created_at', date('Y-m-d H:i:s'))
        ->first();
        if(!$findCheck)
        {
            $wallet = new Wallet;
            $wallet->fk_user_id = $user->id;
            $wallet->amount = $request['amount'];
            $wallet->balance = $request['amount'];
            $wallet->transection = 'credit';
            $wallet->type = "add_money";
            $wallet->status = "success";
            $saved = $wallet->save();
            return ['status' => true, 'message' => 'Successfully Credit Amount'];
        }else{
            return ['status' => false, 'message' => 'Oops amount not credit'];
        }
    }

    public function lastCredit()
    {
        $wallets = Wallet::with('user')->orderBy('id', 'DESC');
        $wallets = $wallets->where('type', 'add_money')->take(10)->get();
        return $wallets;
    }

    public function deleteAddMoney($id)
    {
        $find = Wallet::find($id);
        if($find)
        {
            $find->delete();
            return ['status'=>true, 'message' => 'Successfully Deleted'];
        }else{
            return ['status'=>false, 'message' => 'Oops Something want wrong'];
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

    public function calculateWallet($id)
    {
        $wallet = Wallet::find($id);
        switch ($wallet->game_use) {
            case 'dm':
                $bidding = Bidding::where('fk_wallet_id', $wallet->id)->sum('amount');
                if($bidding == $wallet->amount)
                {
                    return \Redirect::back()->withInput(['error'=>'Wallet amount is corrected debit']);
                }else{
                    $wallet->amount = $bidding;
                    $wallet->save();
                    return \Redirect::back()->withInput(['success'=>'Successfully payment refund and recalculate']);
                }
                break;
            case 'delhi':
                $bidding = MatkaJantari::where('fk_wallet_id', $wallet->id)->sum('amount');
                if($bidding == $wallet->amount)
                {
                    return \Redirect::back()->withInput(['error'=>'Wallet amount is corrected debit :)']);
                }else{
                    $wallet->amount = $bidding;
                    $wallet->save();
                    return \Redirect::back()->withInput(['success'=>'Successfully payment refund and recalculate']);
                }
                break;
            default:
                # code...
                break;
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
        $find = Wallet::find($id);
        if($find)
        {
            $find->delete();
            return \Redirect::back()->withInput(['success' => 'Successfully Delete Transection']);
        }else{
            return \Redirect::back()->withInput(['error' => 'Transection not found']);
        }
    }

    public function transection(){
        $user = [];
        if(\Request::get('search') != null)
        {
            $user = User::where('mobile', 'LIKE', '%'.(\Request::get('search')?\Request::get('search'):null).'%')->orWhere('name', 'LIKE', '%'.(\Request::get('search')?\Request::get('search'):null).'%')->get();
        }
        return view('admin.pages.wallet.add', compact('user'));
    }

    public function duplicate(Request $request)
    {
        foreach($request->favorite as $g)
        {
            $find = Wallet::where('id', $g)->first();
            if($find)
            {
                $count = Wallet::where('fk_bidding_id', $find->fk_bidding_id)->count();
                if($count > 1)
                {
                    $delete = Wallet::where('fk_bidding_id', $find->fk_bidding_id)->where('id', '!=', $find->id)->delete();
                    if($delete)
                    {
                        $find->status = "success";
                        $find->save();
                    }
                }else{
                    $find->status = "success";
                    $find->save();
                }
            }
        }
        return \Response::json(['success'=>'Saved']);
    }

    public function transectionPost(Request $request, Wallet $post)
    {
        $walletPass = WalletPassword::first();
        if (\Hash::check($request['password'], $walletPass->password)) {
            switch($request->type){
                case "cr":
                    $transection = $post->balance($request->id);
                    $save = new Wallet();
                    $save->fk_user_id = $request->id;
                    $save->amount = $request->amount;
                    $save->balance = $transection['balance']+$request->amount;
                    $save->payment_status = $request->method;
                    $save->transection = 'credit';
                    $save->type = 'add_money';
                    $save->status = "success";
                    $save->save();
                    return \Redirect::back()->withInput(['success' => 'Successfully Credit Amount']);
                break;
                case "dr":
                    $transection = $post->balance($request->id);
                    $save = new Wallet();
                    $save->fk_user_id = $request->id;
                    $save->amount = $request->amount;
                    $save->balance = $transection['balance']+$request->amount;
                    $save->transection = 'debit';
                    $save->type = 'debit';
                    $save->status = "success";
                    $save->save();
                    return \Redirect::back()->withInput(['success' => 'Successfully Debit Amount']);
                break;
            }
        }else{
            return \Redirect::back()->withInput(['error' => 'Wallet Password invalid']);
        }
    }
}
