<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\GameSchedule;
use App\models\Bidding;
use App\models\Wallet;
use App\models\Setting;
use App\models\GameTime;
class BeddingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(\Request::get('version') != null)
        {
            $get = GameSchedule::with(['result'=>function($q){
                $q->where('is_active', '1');
            }, 'betting'=>function($q){
                $q->where('fk_user_id', auth()->user()->id);
            }])->take(10)->orderBy('id', 'DESC')->get();
            foreach($get as $g)
            {
                $date=date_create($g->start);
                $g->start = date_format($date,"d/m/Y h:i a");
                $g->time = date_format($date,"h:i a");
                if($g->betting)
                {
                    foreach($g->betting as $b)
                    {
                        if($b->type == "j")
                        {
                            $b->fk_number_id = $b->fk_number_id<10?'0'.$b->fk_number_id:$b->fk_number_id;
                        }
                        $b->time = $g->time;
                    }
                }
            }
           
            return api(['data' => $get]);
        }
        $get = Bidding::where('fk_user_id', auth()->user()->id)->whereDate('created_at', '>=', date('Y-m-d', strtotime('-7 Day')))->orderBy('id', 'DESC');
        if(\Request::get('type') != null)
        {
            $get = $get->where('status', \Request::get('type'));
        }
        $get = $get->get();;
        if($get->isEmpty())
        {
            return api()->notFound(['errorMsg' => 'Data not found']);
        }else{
            foreach($get as $g)
            {

                $g->type  = $g->type == "a"?"A":"B";
                if(\Request::get('type') == "win")
                {
                    
                    $g->amount = $g->amount * 9;
                    
                }
                $g->date = \Carbon\Carbon::parse($g->created_at)->format('M d, Y h:m:a');
            }
            return api(['data' => $get]);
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Wallet $get)
    {
        $setting = Setting::where('type', 'diamond_bet_Off')->first();
        if(auth()->user()->id != '3479' && auth()->user()->id != '4519')
        {
            if($setting && $setting->text == "false")
            {
                return api()->notValid(['errorMsg' => 'Betting is now closed please wait for it to open']);
            }
        }
        $game = GameSchedule::whereNull("end")->orderBy('id', 'DESC')->first();
        
        // Total Calculate
        $total = 0;
        foreach($request->data as $data)
        {
            if($data['number'] || $data['number'] == "0" && $data['amount'] && (float)$data['amount'] >=0)
            {
                $total = $total + (float)$data['amount'];
            }
        }
        $wallet = $get->balance(auth()->user()->id);
        
        if($total > 0)
        {
            if($wallet['balance'] >= $total)
            {
                    $biddings = [];
                    foreach($request->data as $data)
                    {
                        if($data['amount']>0)
                        {
                            if($data['type'] == "j" || $data['type'] == "a")
                            {
                                if($game->a_active == "0")
                                {
                                    return api()->notValid(['errorMsg'=> "Jodi and Andar harup time out"]);
                                }
                            }else if($data['type'] == "b")
                            {
                                if($game->b_active == "0")
                                {
                                    return api()->notValid(['errorMsg'=> 'Bahar Harup time out please wait for result']);
                                }
                            }
                            $check = Bidding::where('fk_user_id', auth()->user()->id)
                                    ->where('type', $request->type)
                                    ->where('fk_schedule_id', $game->id)
                                    ->where('fk_number_id', (int)$data['number'])
                                    ->where('amount', $data['amount'])
                                    ->whereNull('fk_result_id')
                                    ->first();
                            if(!$check)
                            {
                                // Save Bedding
                                $save = new  Bidding();
                                $save->type = $data['type'];
                                $save->bidding_type = $request->bidding_type;
                                $save->fk_user_id = auth()->user()->id;
                                $save->fk_schedule_id = $game->id;
                                $save->fk_number_id = (int)$data['number'];
                                $save->amount = $data['amount'];
                                // $save->bidding_time = date('Y-m-d H:m:s');
                                $save->created_at = $game->start;
                                $saved = $save->save();
                                if($saved)
                                {
                                    array_push($biddings, $save->id);
                                }
                            }else{
                                // if(\Request::get('test') != null)
                                // {
                                    $delete = Bidding::whereIn('id', $biddings)->delete();
                                    return api()->notValid(['errorMsg' => 'Your Betting Sametime and same number resubmit please wait to result and continue betting']);
                                // }
                            }
                        }
                    }
                    if(count($biddings) > 0)
                    {
                        $walletSave = new Wallet();
                        $walletSave->fk_user_id = auth()->user()->id;
                        $walletSave->amount = $total;
                        $walletSave->balance = $wallet['balance']-$total;
                        $walletSave->transection = 'debit';
                        $walletSave->type = 'game_play';
                        $walletSave->status = 'success';
                        $walletSaved = $walletSave->save();
                        if($walletSaved)
                        {
                            foreach($biddings as $item)
                            {
                                $update = Bidding::find($item);
                                if($update)
                                {
                                    $update->fk_wallet_id = $walletSave->id;
                                    $update->save();
                                }
                            }
                        }
                    }
                    return api(['success' => 'Successfully Submitted Your Jantari']);
              
            }else{
                return api()->notValid(['errorMsg' => 'Insafisent Balance']);
            }
        }else{
            return api()->notValid(['errorMsg' => 'Your Bedding is Failed please try again']);
        }
    }

    public function testing(){
        $get = Bidding::whereDate('bidding_time', date('Y-m-d H:m', strtotime("-2 Minutes")))->onlyTrashed()->get();
        foreach($get as $g)
        {
            if($g->fk_wallet_id)
            {
                $checkWallet = Wallet::withTrashed()->find($g->fk_wallet_id);
                if($checkWallet)
                {
                    $checkWallet->deleted_at = null;
                    $checkWallet->save();
                    $updateBet = Bidding::where('fk_wallet_id', $checkWallet->id)->onlyTrashed()->update([
                        'deleted_at'=>null
                    ]);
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