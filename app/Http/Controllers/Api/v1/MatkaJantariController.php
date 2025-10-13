<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\MatkaSchedule;
use App\models\MatkaJantari;
use App\models\Wallet;
use App\models\GameTime;
class MatkaJantariController extends Controller
{
   /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $get = MatkaJantari::with('game')->where('fk_user_id', auth()->user()->id)->whereDate('created_at', '>=', date('Y-m-d', strtotime('-3 Day')))->orderBy('id', 'DESC');
        if(\Request::get('type') != null)
        {
            if(\Request::get('type') == "win")
            {
                $get = $get->where('type', "harf");
                $get = $get->orwhere('type', "win");
            }else{
                $get = $get->where('status', \Request::get('type'));
            }
        }
        if(\Request::get('game') != null)
        {
            $get = $get->where('fk_game_timer_id', \Request::get('game'));
        }
        $get = $get->get();;
        // dd($get);
        if($get->isEmpty())
        {
            return api()->notFound(['errorMsg' => 'Data not found']);
        }else{
            foreach($get as $g)
            {
                $g->fk_number_id = $g->fk_number_id==100?"0":$g->fk_number_id;
                $g->date = \Carbon\Carbon::parse($g->created_at)->format('M d, Y');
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
        if(auth()->user()->is_active == "0")
        {
            return api()->notValid(['success'=>false,'errorMsg'=>'Your Account is suspended']);
        }
        $game = GameTime::where('id', $request->fk_game_timer_id)->first();
        if($game->status == "0" || $game->status == 0)
        {
            return api()->notValid(['success'=>false,'errorMsg'=>'Time is Expire']);
        }
        // Total Calculate
        $total = 0;
        $wallet = $get->balance(auth()->user()->id);
        $balance = $wallet['balance'];
        foreach($request->data as $data)
        {
            if($data['amount'] > 0 )
            {
                if($data['number'] || $data['number'] == "0" && $data['amount'])
                {
                    $total = $total + (float)$data['amount'];
                }
            }else{
                return api()->notValid(['success'=>false,'errorMsg'=>'Invalid Amount Entered']);
            }
        }
        
        if($total > 0)
        {
            if($wallet['balance'] >= $total)
            {
                // Get time Schedule
                $timer = MatkaSchedule::where('fk_game_timer_id', $request['fk_game_timer_id'])->where('result_declared', '0')->where('is_active', '1')->first();
                if($timer)
                {

                    $biddings = [];
                    foreach($request->data as $data)
                    {
                        if($data['type'] == "j")
                        {
                            if((int)$data['number'] == 0)
                            {
                                $data['number'] = 100;
                            }
                        }
                        $balance = $balance-(float)$data['amount'];
                        if($balance>=0)
                        {
                            // Save Bedding
                            $save = new  MatkaJantari();
                            $save->type = $data['type'];
                            $save->bidding_type = $request->bidding_type;
                            $save->fk_game_timer_id = $request->fk_game_timer_id;
                            $save->fk_user_id = auth()->user()->id;
                            $save->fk_schedule_id = $timer->id;
                            $save->fk_number_id = (int)$data['number'];
                            $save->amount = $data['amount'];
                            $save->created_at = $timer->start;
                            $saved = $save->save();
                            if($saved)
                            {
                                array_push($biddings, $save->id);
                            }
                        }
                    }
                    if(count($biddings) > 0)
                    {
                        $time = date('H:i:s');
                        $game = GameTime::where('id', $request->fk_game_timer_id)->first();
                        // return $timer;
                        $check = MatkaJantari::where('amount', '>=', $game->max_amount)->whereIn('id',$biddings)->get();
                        if(!$check->isEmpty())
                        {
                            if ($time >= $game->max_amount_time && $time<=$game->end_time) {
                                $delete = MatkaJantari::whereIn('id', $biddings)->delete();
                                return api()->notValid(['success'=>false,'errorMsg' => 'Time is Expire Your Amount is too large. maximum amount '.$game->max_amount]);
                            }
                        }
                        $newBalance = $get->balance(auth()->user()->id);
                        if($newBalance['balance'] >= $total)
                        {
                            $walletSave = new Wallet();
                            $walletSave->fk_user_id = auth()->user()->id;
                            $walletSave->amount = $total;
                            $walletSave->balance = $wallet['balance']-$total;
                            $walletSave->transection = 'debit';
                            $walletSave->type = 'game_play';
                            $walletSave->status = 'success';
                            $walletSave->game_use = "delhi";
                            $walletSaved = $walletSave->save();
                            if($walletSaved)
                            {
                                foreach($biddings as $item)
                                {
                                    $update = MatkaJantari::find($item);
                                    if($update)
                                    {
                                        $update->fk_wallet_id = $walletSave->id;
                                        $update->save();
                                    }
                                }
                            }
                            return api(['success' => 'Successfully Submitted Your Jantari']);
                        }else{
                            $cancel = MatkaJantari::whereIn('id', $biddings)->delete();
                            return api(['error' => 'Bidding Failed']);
                        }
                    }
                }else{
                    return api()->notValid(['success'=>false,'errorMsg' => 'This Game Time not runing']);
                }
            }else{
                return api()->notValid(['success'=>false,'errorMsg' => 'Insufficient Balance']);
            }
        }else{
            return api()->notValid(['success'=>false,'errorMsg' => 'Your Bedding is Failed please try again']);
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