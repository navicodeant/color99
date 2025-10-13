<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Wallet;

class HarfController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(\Request::get('url') == "game/time")
        {
            $endpoint = "http://172.105.38.244:84/api/v1/".\Request::get('url')."?partner_id=8";
        }else if(\Request::get('url') == "bedding"){
            $endpoint = "http://172.105.38.244:84/api/v1/".\Request::get('url').'&limit='(\Request::get('limit')?\Request::get('limit'):'')."&partner_id=8";
        }else if(\Request::get('url') == "result"){
            $endpoint = "http://172.105.38.244:84/api/v1/".\Request::get('url').'&limit='(\Request::get('id')?\Request::get('id'):'')."&partner_id=8";
        }else if(\Request::get('url') == "my/result"){
            $endpoint = "http://172.105.38.244:84/api/v1/result/".auth()->user()->id."?partner_id=8";
        }else{
            $endpoint = "http://172.105.38.244:84/api/v1/".\Request::get('url').'&user_id='.auth()->user()->id."&partner_id=8";
        }
        
        
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', $endpoint);

        // url will be: http://my.domain.com/test.php?key1=5&key2=ABC;

        $statusCode = $response->getStatusCode();
        $content = $response->getBody();
        try {
            $content = json_decode($response->getBody(), true);
            return $content;
        } catch (\Throwable $th) {
            return api()->notValid(['errorMsg'=>'data not found']);
        }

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

    // total Calculate
    public static function total($request){
        $total = 0;
        // dd($request);
        foreach($request['number'] as $number)
        {
            // dd($number);
            if($number['amount'] && $number['amount']>0)
            {
                $total = $total+$number['amount'];
            }
        }
        return $total;
    }

    protected function getBalance(Wallet $get)
    {
        $wallet = $get->balance(auth()->user()->id);

        $debit = Wallet::where('fk_user_id', \Auth::user()->id)->where('transection', 'debit')->sum('amount');
        $credit = Wallet::where('fk_user_id', \Auth::user()->id)->where('payment_status', 'success')->where('transection', 'credit')->sum('amount');
        $balance = $credit - $debit;
        // dd($balance);
        return $balance;
        // return $wallet['balance'];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,Wallet $wallet)
    {
        $user = auth()->user();
        $request->request->add(['partner_id'=>'8']);
        $request->request->add(['user'=>[
            'id'=>$user->id,
            'name'=>$user->name,
            'mobile'=>$user->mobile
        ]]);
        $total = $this->total($request->all());
        $balance = $wallet->balance(auth()->user()->id);
        
        if((int)$balance['balance'] < $total)
        {
            return api()->notValid(['errorMsg' => 'You have not sufficient Balance']);
        }else{
            $wallet = new wallet;
            $wallet->fk_user_id = \Auth::user()->id;
            $wallet->amount = $total;
            $wallet->balance = $total;
            $wallet->transection = "debit";
            $wallet->type = "harf";
            $wallet->status = "success";
            $saved = $wallet->save();
            if($saved)
            {
                $request->request->add(['wallet_id'=>$wallet->id]);

                $client = new \GuzzleHttp\Client(["base_uri" => "http://172.105.38.244:84"]);
                $options = [
                    'form_params' => $request->all()
                ]; 
                $response = $client->post("/api/v1/bedding", $options);
                $data = json_decode($response->getBody(), true);
                // dd($data['success']);
                if($data['success'] == "Successfully Submitted Your Betting")
                {
                    return $data;
                }else{
                    $wallet->delete();
                }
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
        if($id == 8)
        {
            $check = Wallet::where('fk_user_id', $request['fk_user_id'])->where('fk_bidding_id', $request['bidding_id'])->first();
            if(!$check)
            {
                $get = new Wallet();
                $get->fk_user_id = $request['fk_user_id'];
                $get->amount = $request['amount'];
                $get->balance = $request['amount'];
                $get->transection = 'credit';
                $get->type = 'harf';
                $get->payment_status = 'success';
                $get->status = "success";
                $get->fk_bidding_id = $request['bidding_id'];
                $saved = $get->save();
                if($saved)
                {
                    return api(['data'=>$get]);
                }else{
                    return api()->notValid(['error'=> 'not submitted']);
                }
            }else{
                return api(['data'=>$check]);
            }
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
        //
    }
}
