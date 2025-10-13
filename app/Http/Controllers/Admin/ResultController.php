<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Bidding;
use App\models\GameName;
use App\models\GameTime;
use App\models\GameSchedule;
use App\models\MatkaResult;
use App\models\Wallet;

use App\models\Result;
class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $runing = GameSchedule::whereNull('end')->orderBy('id', 'DESC')->first();
        $current = Result::where('fk_schedule_id', $runing->id)->first();
        $result = Result::with('slot', 'game')->whereHas('slot')->orderBy('id', 'DESC')->paginate(20);
        foreach($result as $r)
        {
            $r->totalBet = Bidding::where('fk_result_id', $r->id)->sum('amount');
            $number = (Bidding::where('status', 'win')->where('type', 'number')->where('fk_result_id', $r->id)->sum('amount'))*9;
            $color = (Bidding::where('status', 'win')->whereIn('type', ['red', 'green'])->where('fk_result_id', $r->id)->sum('amount'))*1.9;
            $violet = (Bidding::where('status', 'win')->where('type', 'violet')->where('fk_result_id', $r->id)->sum('amount'))*4.5;
            
            $r->totalWin = $number+$color+$violet;
        }
        
        return view('admin.pages.result.index', compact('current', 'result'));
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
        $timer = GameSchedule::whereNull('end')
                ->orderBy('id', 'DESC')
                ->first();
        // dd($timer);
        if($timer)
        {   
            $save = Result::where('fk_schedule_id', $timer->id)->first();
            if(!$save)
            {
                $save = new Result();
            }
            $save->fk_user_id = auth()->user()->id;
            $save->fk_schedule_id = $timer->id;
            $save->a = $request->a;
            $save->b = $request->b;
            $save->fk_number_id = $request->a.''.$request->b;
            $save->is_active = '0';
            $save->created_at = $timer->start;
            $saved = $save->save();
            if($saved)
            {
                return \Redirect::back()->withInput(['success' => 'Successfully Result Submitted']);
            }else{
                return \Redirect::back()->withInput(['error' => 'This Game is not submitted']);        
            }
        }else{
            return \Redirect::back()->withInput(['error' => 'This Game is not started']);    
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Wallet $refer, $id)
    {
        $result = MatkaResult::find($id);
        if($result && $result->is_active == '0')
        {
            
            $timer = GameSchedule::find($result->fk_schedule_id);
            if($timer)
            {
                $bidding = Bidding::whereNull('status')
                            // ->where('fk_schedule_id', $timer->id)
                            ->where('fk_game_timer_id', $result->fk_game_timer_id)
                            ->whereDate('created_at', date('Y-m-d', strtotime($timer->start)))
                            ->get();
                // dd($bidding, date('Y-m-d', strtotime($timer->start)), $result);
                if(!$bidding->isEmpty())
                {
                    $result->fk_number_id = $result->fk_number_id<10?"0".$result->fk_number_id:"".$result->fk_number_id;
                    foreach($bidding as $b)
                    {
                        $b->fk_number_id = "".$b->fk_number_id;
                        $winAmount = 0;
                        if($b->type == "j")
                        {
                            if($b->fk_number_id == (int)$result->fk_number_id || $b->fk_number_id == 100 && $result->fk_number_id == 0)
                            {
                                $b->status = 'win';
                                $winAmount = $b->amount*90;
                            }else{
                                $b->status = 'loss';
                            }
                        }else if($b->type == 'a')
                        {
                            // dd((int)$result->fk_number_id[0], $result->fk_number_id);
                            if((int)$b->fk_number_id == (int)$result->fk_number_id[0])
                            {
                                $b->status = 'win';
                                $winAmount = $b->amount*9;
                            }else{
                                $b->status = 'loss';
                            }
                        }else if($b->type == 'b')
                        {
                            if((int)$b->fk_number_id == (int)$result->fk_number_id[1])
                            {
                                // dd((int)$b->fk_number_id, (int)$result->fk_number_id[1]);
                                // dd($b->fk_number_id== $result->fk_number_id[1], $b, $result);
                                $b->status = 'win';
                                $winAmount = $b->amount*9;
                            }else{
                                $b->status = 'loss';
                            }
                        }
                        $walletAmount = $refer->balance($b->fk_user_id);
                        $b->fk_result_id = $result->id;
                        if($winAmount != 0)
                        {
                            $checkAlready = Wallet::where('fk_bidding_id', $b->id)->where('fk_user_id', $b->fk_user_id)->first();
                            if(!$checkAlready)
                            {
                                $amountShare = new Wallet;
                                $amountShare->fk_user_id = $b->fk_user_id;
                                $amountShare->amount = $winAmount;
                                $amountShare->balance = $walletAmount['balance'] + $winAmount;
                                $amountShare->transection='credit';
                                $amountShare->type = 'win';
                                $amountShare->status = 'success';
                                $amountShare->fk_bidding_id = $b->id;
                                $amountShare->save();
                            }
                        }
                        $b->save();
                    }
                    $result->is_active= '1';
                    $result->save();
                    $timer->result_declared = '1';
                    $timer->end = date('Y-m-d H:m:i');
                    $timer->save();
                    return \Redirect::back()->withInput(['success' => 'Successfully Result Declared and Share the win amount']);
                }else{
                    $result->is_active= '1';
                    $result->save();
                    $timer->result_declared = '1';
                    $timer->end = date('Y-m-d H:m:i');
                    $timer->save();
                    return \Redirect::back()->withInput(['error'=>'This Time Schedule in not Bidding found']);
                }
            }else{
                return \Redirect::back()->withInput(['error' => 'Result not declared becasue Timer not found']);
            }
        }else{
            return \Redirect::back()->withInput(['error' => 'Invalid Request| Your Result already declared']);
        }
    }

    public function restore($id){
        $result = MatkaResult::find($id);
        if($result)
        {
            $timer = GameSchedule::where('fk_game_timer_id', $result->fk_game_timer_id)->where('result_declared', '1')->where('is_active', '1')->find($result->fk_schedule_id);
            if($timer)
            {
                $timer->end = null;
                $timer->result_declared = "0";
                $timer->save();
            }
            $bidding = Bidding::where('fk_result_id', $result->id)->get();
            if($bidding)
            {
                
                foreach($bidding as $b)
                {
                    if($b->status == "win")
                    {
                        $checkWallet = Wallet::where('fk_bidding_id', $b->id)->first();
                        if($checkWallet)
                        {
                            $checkWallet->delete();
                        }
                        $referral = Wallet::find($b->comission);
                        if($referral)
                        {
                            $referral->delete();
                        }
                    }
                    $b->status = null;
                    $b->save();
                }
                $result->is_active = "0";
                $saved = $result->save();
                if($saved)
                {
                    return \Redirect::back()->withInput(['success'=> 'Successfully Restore your result']);
                }else{
                    return \Redirect::back()->withInput(['error'=> 'Result not restored']);
                }
            }else{
                return \Redirect::back()->withInput(['error'=> 'Bidding not found']);
            }
        }else{
            return \Redirect::back()->withInput(['error' => 'Invalid Request| Your Request is not valid']);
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
        $find = MatkaResult::find($id);
        if($find)
        {
            $find->delete();
            return \Redirect::back()->withInput(['success' => 'Successfully Delete Result']);
        }else{
            return \Redirect::back()->withInput(['error' => 'Result not found']);
        }
    }
}
