<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\MatkaResult;
use App\models\MatkaSchedule;
use App\models\GameTime;
use App\models\Wallet;
use App\models\MatkaJantari;
class MatkaResultController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        $result = MatkaResult::with('game')->orderBy('id', 'DESC')->paginate(20);
        
        $game = GameTime::with('name')->get();
        return view('admin.pages.matka_result.index', compact('game', 'result'));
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
            $game_id = GameTime::find($request->game_name);
            $timer = MatkaSchedule::where('fk_game_timer_id', $request->game_name)->where('result_declared', '0')->where('is_active', '1')->first();
            // dd($timer);
            if($timer)
            {
                $save = new MatkaResult();
                $save->fk_user_id = auth()->user()->id;
                $save->fk_game_timer_id = $request->game_name;
                $save->fk_schedule_id = $timer->id;
                $save->fk_number_id = $request->number == "00"?0:(int)$request->number;
                $save->is_active = '0';
                // $save->created_at  = $timer->start;
                $saved = $save->save();
                if($saved)
                {
                    $game_id->result_status="1";
                    $game_id->save();
                    return \Redirect::back()->withInput(['success' => 'Successfully Result Submitted']);
                }else{
                    return \Redirect::back()->withInput(['errorMsg' => 'This Game is not submitted']);        
                }
            }else{
                return \Redirect::back()->withInput(['errorMsg' => 'This Game is not started']);    
            }
        
    }

    private static function send($result)
    {
        $message = $result->game->name->name.'%20=%20'.($result->fk_number_id<10?$result->fk_number_id:$result->fk_number_id).'%0Aसट्टा%20लगाने%20के%20लिए%20निचे%20दिए%20गए%20लिंक%20से%20एप्प%20डाउनलोड%20करे%0A'.$result->game->url;
        $api = "https://api.telegram.org/bot5077007018:AAGWylhLJDt8Tf-SYecN5U3IsVENO57Aoes/sendmessage?chat_id=@sattaonline51&text=".$message;
        file_get_contents($api);
        $message = "Live Result \n 🌟".$result->game->name->name." -> ".($result->fk_number_id<10?'0'.$result->fk_number_id:$result->fk_number_id)." 🌟\n \n ☝☝☝☝☝☝☝☝☝☝☝☝☝☝ \n \n \n http://1x90.in/";
        $heading = "Update Result";
        $response = \App\User::NotificationSend($message, $heading);
        return true;
    }

    public function notification()
    {
        $result = MatkaResult::with('game')->orderBy('id', 'DESC')->first();
        $message = "Live Result \n 🌟".$result->game->name->name." -> ".($result->fk_number_id<10?'0'.$result->fk_number_id:$result->fk_number_id)." 🌟\n \n ☝☝☝☝☝☝☝☝☝☝☝☝☝☝ \n \n \n http://1x90.in/";
        $heading = "Update Result";
        $response = \App\User::NotificationSend($message, $heading);

        dd($result, $response);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Wallet $refer, $id)
    {
        $result = MatkaResult::with('game')->find($id);
        if($result && $result->is_active == '0')
        {
            $timer = MatkaSchedule::where('fk_game_timer_id', $result->fk_game_timer_id)->where('result_declared', '0')->where('is_active', '1')->orderBy('id', 'DESC')->first();
            
            if($timer)
            {
                $result->fk_number_id = $result->fk_number_id<10?"0".$result->fk_number_id:"".$result->fk_number_id;

                // Jodi Status Update
                $JodiLoss = MatkaJantari::where('status', null)
                        ->where('type', 'j')
                        ->where('fk_schedule_id', $timer->id)
                        ->where('fk_game_timer_id', $result->fk_game_timer_id)
                        ->where('fk_number_id', '!=', ($result->fk_number_id == "00"?100:$result->fk_number_id))
                        ->update([
                            'status'=> 'loss',
                            "fk_result_id" => $result->id
                        ]);
                $jodiWin = MatkaJantari::where('status', null)
                        ->where('type', 'j')
                        ->where('fk_schedule_id', $timer->id)
                        ->where('fk_game_timer_id', $result->fk_game_timer_id)
                        ->where('fk_number_id', ($result->fk_number_id == "00"?100:$result->fk_number_id))
                        ->update([
                            'status'=> 'win',
                            "fk_result_id" => $result->id
                        ]);
                
                // Andar Status Update
                $AndarLoss = MatkaJantari::where('status', null)
                        ->where('type', 'a')
                        ->where('fk_schedule_id', $timer->id)
                        ->where('fk_game_timer_id', $result->fk_game_timer_id)
                        ->where('fk_number_id', '!=', $result->fk_number_id[0])
                        ->update([
                            'status'=> 'loss',
                            "fk_result_id" => $result->id
                        ]);
                $AndarWin = MatkaJantari::where('status', null)
                        ->where('type', 'a')
                        ->where('fk_schedule_id', $timer->id)
                        ->where('fk_game_timer_id', $result->fk_game_timer_id)
                        ->where('fk_number_id', $result->fk_number_id[0])
                        ->update([
                            'status'=> 'win',
                            "fk_result_id" => $result->id
                        ]);
                
                 // Bahar Status Update
                 $BaharLoss = MatkaJantari::where('status', null)
                        ->where('type', 'b')
                        ->where('fk_schedule_id', $timer->id)
                        ->where('fk_game_timer_id', $result->fk_game_timer_id)
                        ->where('fk_number_id', '!=', $result->fk_number_id[1])
                        ->update([
                            'status'=> 'loss',
                            "fk_result_id" => $result->id
                        ]);
                $baharWin = MatkaJantari::where('status', null)
                        ->where('type', 'b')
                        ->where('fk_schedule_id', $timer->id)
                        ->where('fk_game_timer_id', $result->fk_game_timer_id)
                        ->where('fk_number_id', $result->fk_number_id[1])
                        ->update([
                            'status'=> 'win',
                            "fk_result_id" => $result->id
                        ]);

                $bidding = MatkaJantari::where('status', "win")
                            ->where('fk_result_id', $result->id)
                            ->where('fk_schedule_id', $timer->id)
                            ->where('fk_game_timer_id', $result->fk_game_timer_id)
                            ->get();

                if(!$bidding->isEmpty())
                {
                    
                    // dd($result);
                    foreach($bidding as $b)
                    {
                        $winAmount = 0;
                        if($b->type == "j")
                        {
                            $winAmount = $b->amount*95;
                        }
                        if($b->type !="j")
                        {
                            $winAmount = $b->amount*9.5;
                        }
                        $walletAmount = Wallet::balance($b->fk_user_id);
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
                                $amountShare->status = 'process';
                                $amountShare->game_use = "delhi";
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
                    // $this->send($result);
                    return \Redirect::back()->withInput(['success' => 'Successfully Result Declared and Share the win amount']);
                }else{
                    $result->is_active= '1';
                    $result->save();
                    $timer->result_declared = '1';
                    $timer->end = date('Y-m-d H:m:i');
                    $timer->save();
                    // $this->send($result);
                    return \Redirect::back()->withInput(['error'=>'This Time Schedule in not Bidding found']);
                }

                // $bidding = MatkaJantari::where('status', null)
                //             ->where('fk_schedule_id', $timer->id)
                //             ->where('fk_game_timer_id', $result->fk_game_timer_id)
                //             ->get();
                    
                // if(!$bidding->isEmpty())
                // {
                //     $result->fk_number_id = $result->fk_number_id<10?"0".$result->fk_number_id:"".$result->fk_number_id;
                //     // dd($result);
                //     foreach($bidding as $b)
                //     {
                //         $b->fk_number_id = "".$b->fk_number_id;
                //         $winAmount = 0;
                //         if($b->type == "j")
                //         {
                //             if($b->fk_number_id == (int)$result->fk_number_id || $b->fk_number_id == 100 && $result->fk_number_id == 0)
                //             {
                //                 $b->status = 'win';
                //                 $winAmount = $b->amount*90;
                //             }else{
                //                 $b->status = 'loss';
                //             }
                //         }else if($b->type == 'a')
                //         {
                //             // if($result->fk_number_id == 100)
                //             // {
                //             //     $result->fk_number_id = 00;
                //             // }
                //             // dd((int)$result->fk_number_id[0], $result->fk_number_id);
                //             if((int)$b->fk_number_id == (int)$result->fk_number_id[0])
                //             {
                //                 $b->status = 'win';
                //                 $winAmount = $b->amount*9;
                //             }else{
                //                 $b->status = 'loss';
                //             }
                //         }else if($b->type == 'b')
                //         {
                //             if((int)$b->fk_number_id == (int)$result->fk_number_id[1])
                //             {
                //                 // dd((int)$b->fk_number_id, (int)$result->fk_number_id[1]);
                //                 // dd($b->fk_number_id== $result->fk_number_id[1], $b, $result);
                //                 $b->status = 'win';
                //                 $winAmount = $b->amount*9;
                //             }else{
                //                 $b->status = 'loss';
                //             }
                //         }
                //         $walletAmount = $refer->balance($b->fk_user_id);
                //         $b->fk_result_id = $result->id;
                //         if($winAmount != 0)
                //         {
                //             $checkAlready = Wallet::where('fk_bidding_id', $b->id)->where("game_use","delhi")->where('fk_user_id', $b->fk_user_id)->first();
                //             if(!$checkAlready)
                //             {
                //                 $amountShare = new Wallet;
                //                 $amountShare->fk_user_id = $b->fk_user_id;
                //                 $amountShare->amount = $winAmount;
                //                 $amountShare->balance = $walletAmount['balance'] + $winAmount;
                //                 $amountShare->transection='credit';
                //                 $amountShare->type = 'win';
                //                 $amountShare->game_use="delhi";
                //                 $amountShare->status = 'process';
                //                 $amountShare->fk_bidding_id = $b->id;
                //                 $amountShare->save();
                //             }
                //         }
                //         $b->save();
                //     }
                //     $result->is_active= '1';
                //     $result->save();
                //     $timer->result_declared = '1';
                //     $timer->end = date('Y-m-d H:m:i');
                //     $timer->save();
                //     $this->send($result);
                //     return \Redirect::back()->withInput(['success' => 'Successfully Result Declared and Share the win amount']);
                // }else{
                //     $result->is_active= '1';
                //     $result->save();
                //     $timer->result_declared = '1';
                //     $timer->end = date('Y-m-d H:m:i');
                //     $timer->save();
                //     $this->send($result);
                //     return \Redirect::back()->withInput(['error'=>'This Time Schedule in not Bidding found']);
                // }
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
            $timer = MatkaSchedule::find($result->fk_schedule_id);
            if($timer)
            {
                $timer->end = null;
                $timer->result_declared = "0";
                $timer->save();
            }
            $bidding = MatkaJantari::where('fk_result_id', $result->id)->get();
            if($bidding)
            {
                
                foreach($bidding as $b)
                {
                    if($b->status == "win")
                    {
                        $checkWallet = Wallet::where("game_use","delhi")->where('fk_bidding_id', $b->id)->first();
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
                    $b->fk_result_id = null;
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
            return \Redirect::back()->withInput(['success' => 'Successfully Deleted result']);
        }else{
            return \Redirect::back()->withInput(['error' => 'Oops this request dost not exits']);
        }
    }

}
