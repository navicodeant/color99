<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Wallet;
use App\models\Withdraw;
use App\models\Bidding;
use App\models\Setting;
use App\BankAccount;
class WalletController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Wallet $get)
    {
        $transection = $get->with('request')->where('fk_user_id', auth()->user()->id)->take(10);
        if(\Request::get('type') != null && \Request::get('type') != "add_money_withdraw")
        {
            $transection = $transection->where('type', \Request::get('type'))->with('biddingMatka', 'bidding')->whereHas('biddingMatka');
        }

        if(\Request::get('type') == "add_money_withdraw")
        {
            $transection = $transection->whereIn('type', ['withdraw', 'add_money'])->with('biddingMatka', 'bidding');
        }

        $transection = $transection->orderBy('id', 'DESC')->get();
        if(!$transection->isEmpty())
        {
            foreach($transection as $t)
            {
                $t->date = \Carbon\Carbon::parse($t->created_at)->format('M d, Y');
                if($t->type == "add_money")
                {
                    $t->message = "Add Money";
                }
                if($t->type == "referral")
                {
                    $t->message = "Comission";
                }
                if($t->type == "withdraw")
                {
                    $t->message = "Withdraw";
                }
                if($t->type == "game_play")
                {
                    $t->message = "Playing Game";
                }
                if($t->type == "win")
                {
                    $t->message = "Wining";
                }
                if($t->type == "lucky7")
                {
                    $t->message = "Lucky7";
                }
                if($t->type == "harf")
                {
                    $t->message = "Play Harf";
                }
                if($t->deleted_at != null)
                {
                    $t->status = "reject";
                }
                if($t->type == "colorgame")
                {
                    $t->message = "Color Prediction";
                }
            }
        }
        return api(['wallet'=> $get->balance(auth()->user()->id), 'transection' => $transection]);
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
    public function store(Request $request, Wallet $get)
    {
        $transection = $get->balance(auth()->user()->id);
        $save = new Wallet;
        $save->fk_user_id = auth()->user()->id;
        $save->amount = $request->amount;
        $save->balance = $transection['balance'] + $request->amount;
        $save->transection = 'credit';
        $save->type = 'add_money';
        $save->txn_id = $request->txn_id;
        $save->txn_ref = $request->txn_ref;
        $save->status = 'process';
        $saved = $save->save();
        if($saved)
        {
            return api(['success' => 'Successfully Add Money Request Sent']);
        }else{
            return api(['errorMsg' => 'Add Money Request failed']);
        }
    }

    /**
     * Withdraw amount
     */

     public function withdraw(Request $request, Wallet $get){
        $min = Setting::where('type', "withdraw")->first();
        if((float)$request->amount < (float)$min->min_amount )
        {
            return api()->notValid(['errorMsg' => "Minimum Withdraw ".$min->min_amount.' required']);
        }
        // if(auth()->user()->package != "com.playindia.in" && (float)auth()->user()->version<1.1)
        // {
        //     return api()->notValid(['errorMsg'=>'Please Update Application To continue use this feature. Goto Home Page and click on update link']);
        // }
        $date = date('d');
        if($date == 1 || $date == 15){
            return api()->notValid(['errorMsg'=>"1 और 15 तारीख को पेमेंट नहीं निकलवा सकते है 1 और 15 तारीख अवकाश रहेगा "]);
        }

        if((float)auth()->user()->version < 1.21)
        {
            return api()->notValid(['errorMsg' => 'withdraw करने के लिए अपनी एप्लीकेशन को अपडेट करें']);
        }
        $setting = Setting::where('id', '27')->first();
        if((int)$request->amount >=5000 && $request->method_id != "2")
        {
            return api()->notValid(['errorMsg' => "5000 से अधिक राशि बैंक अकाउंट में दी जाएगी | कृपया बैंक सेलेक्ट करे "]);
        }
        if((int)$request->amount <= 1000 && $request->method_id != "1")
        {
            return api()->notValid(['errorMsg' => "1000 से कम की राशि Paytm में दी जाएगी | कृपया Paytm  सेलेक्ट करे"]);
        }
        if(strtotime($setting->min_amount) < strtotime(date("H:i")) && strtotime($setting->text) > strtotime(date('H:i')))
        {
            

            $transection = $get->balance(auth()->user()->id);
            $check = Wallet::where('fk_user_id', auth()->user()->id)->where('type','withdraw')->where('status', 'process')->first();
            if($check)
            {
                return api(['errorMsg'=>'Your Request already pending']);
            }
            if($transection['balance']>=$request->amount)
            {
                if($request->method_id != "2")
                {
                    $save = new Wallet;
                    $save->fk_user_id = auth()->user()->id;
                    $save->amount = $request->amount;
                    $save->balance = $transection['balance'] - $request->amount;
                    $save->transection = 'debit';
                    $save->type = 'withdraw';
                    $save->txn_id = $request->txn_id;
                    $save->txn_ref = $request->txn_ref;
                    $save->status = 'process';
                    $save->payment_by = $request->type;
                    $saved = $save->save();
                    if($saved)
                    {
                        $withdraw = new Withdraw();
                        $withdraw->fk_user_id = auth()->user()->id;
                        $withdraw->fk_payment_method_id = $request->method_id;
                        $withdraw->fk_wallet_id = $save->id;
                        $withdraw->mobile = $request->mobile;
                        $withdraw->save();
                        return api(['success' => 'Your Request has been sent.']);
                    }else{
                        return api(['errorMsg' => 'Withdraw Request failed']);
                    }
                }else{
                        $save = new Wallet;
                        $save->fk_user_id = auth()->user()->id;
                        $save->amount = $request->amount;
                        $save->balance = $transection['balance'] - $request->amount;
                        $save->transection = 'debit';
                        $save->type = 'withdraw';
                        $save->txn_id = $request->txn_id;
                        $save->txn_ref = $request->txn_ref;
                        $save->payment_by = $request->type;
                        $save->status = 'process';
                        $saved = $save->save();
                        if($saved)
                        {
                            $bank = new BankAccount;
                            $bank->user_id = auth()->user()->id;
                            $bank->name = $request->name;
                            $bank->account = $request->account;
                            $bank->ifsc = $request->ifsc;
                            $bankSave = $bank->save();
                            if($bankSave)
                            {
                                $withdraw = new Withdraw();
                                $withdraw->fk_user_id = auth()->user()->id;
                                $withdraw->fk_payment_method_id = $request->method_id;
                                $withdraw->fk_wallet_id = $save->id;
                                $withdraw->bank_id = $bank->id;
                                $withdraw->mobile = $request->mobile;
                                $withdraw->save();
                            }
                            return api(['success' => 'Your Request has been sent.']);
                        }else{
                            return api(['errorMsg' => 'Withdraw Request failed']);
                        }
                }
            }else{
                return api()->notValid(['errorMsg' => 'Insafisent Balance']);
            }
        }else{
            return api(['errorMsg'=> 'Withdraw Timing is '.date('h:i a', strtotime($setting->min_amount)).' to '.date('h:i a', strtotime($setting->text))]);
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
        dd($id);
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
}