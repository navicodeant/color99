<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Wallet;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\models\Upi;

class AddMoneyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function qrcode(){
        $upi = Upi::first();
        QrCode::generate("upi://pay?pa=".$upi->upi."&pn=1x90&mc=0000&mode=02&purpose=00&am=".\Request::get('amount'), public_path('upload/qrcode/'.auth()->user()->id.'.svg'));
        return api(['url'=>\Request::getSchemeAndHttpHost().'/upload/qrcode/'.auth()->user()->id.'.svg']);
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
    public function store(Request $request, Wallet $wallet)
    {
        $check = Wallet::where('fk_user_id', auth()->user()->id)
                ->where('type', 'add_money')
                ->where('status', 'process')->first();
        if($check)
        {
            return api(['errorMsg'=>'Your Request already pending']);
        }
        if($request->paymentType == "paytm")
        {
            $transection = $wallet->balance(auth()->user()->id);
            $save = new Wallet;
            $save->fk_user_id = auth()->user()->id;
            $save->amount = $request->amount;
            $save->transection = "credit";
            $save->type = "add_money";
            $save->status = "process";
            $save->payment_by = 'paytm';
            $save->number = $request->number;
            $save->balance = $transection['balance']+(float)$request->amount;
            $saved = $save->save();
            if($saved)
                return api(['success' => 'Successfully Add Money Request Send']);
            return api()->notValid(['errorMsg' => 'Your Request is failed']);
        }else{
            $find = Wallet::where('txn_ref', $request->txnRef)->where('status', 'process')->first();
            if(!$find)
            {
                
                    $transection = $wallet->balance(auth()->user()->id);
                    $save = new Wallet;
                    $save->fk_user_id = auth()->user()->id;
                    $save->amount = $request->amount;
                    $save->transection = "credit";
                    $save->type = "add_money";
                    if($request->Status == "SUCCESS" || $request->Status == "Success" || $request->Status == "success")
                    {
                        $save->status = "process";
                    }else{
                        $save->status="process";
                    }

                    $save->payment_by = 'upi';
                    $save->balance = $transection['balance']+(float)$request->amount;
                    $save->payment_status = $request->Status;
                    $save->txn_id = $request->txnId;
                    $save->txn_ref = $request->txnRef;
                    $saved = $save->save();
                    if($saved)
                        return api(['success' => 'Successfully Add Money Request Send']);
                    return api()->notValid(['errorMsg' => 'Your Request is failed']);
            }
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
}
