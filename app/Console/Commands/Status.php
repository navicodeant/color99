<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\models\GameTime;
use App\models\GameSchedule;
use App\models\Bidding;
use App\models\Wallet;
use App\models\Result;
use App\models\MatkaJantari;

class Status extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'status:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    protected function duplicate()
    {
        $wallet = Wallet::whereBetween('created_at', [now()->subMinutes(2), now()])
                    ->where('transection', 'debit')
                    ->where('game_use', 'dm')
                    ->where('type', 'game_play')->orderBy('id', 'DESC')->get()->groupBy("fk_user_id");
                    // dd($wallet);
        foreach($wallet as $key=>$g)
        {
            if($g[0]->game_use == "dm")
            {
                $check = Wallet::where('amount', $g[0]->amount)
                        ->where('fk_user_id', $key)
                        ->where('transection', 'debit')
                        ->where('type', 'game_play')
                        ->where('game_use', 'dm')
                        ->where('created_at', $g[0]->created_at)
                        ->where('id', '!=', $g[0]->id)
                        ->get();
                if(!$check->isEmpty())
                {
                    foreach($check as $c)
                    {
                        echo $c->id.'<br>';
                        $betting = Bidding::where('fk_wallet_id', $c->id)->delete();
                        $c->delete();
                    }
                }
            }else{
                $check = Wallet::where('amount', $g[0]->amount)
                        ->where('fk_user_id', $key)
                        ->where('transection', 'debit')
                        ->where('type', 'game_play')
                        ->where('game_use', 'delhi')
                        ->where('created_at', $g[0]->created_at)
                        ->where('id', '!=', $g[0]->id)
                        ->get();
                if(!$check->isEmpty())
                {
                    foreach($check as $c)
                    {
                        echo $c->id.'<br>';
                        $betting = MatkaJantari::where('fk_wallet_id', $c->id)->delete();
                        $c->delete();
                    }
                }
            }
        
        }
        $calculate = Wallet::where('transection', 'debit')->where('type', 'game_play')->whereBetween('created_at', [now()->subMinutes(10), now()])->orderBy('id', 'DESC')->get();
        foreach($calculate as $c)
        {
            if($c->game_use == "dm")
            {
                $betCalc = Bidding::where('fk_wallet_id', $c->id)->sum('amount');
                if((float)$c->amount != (float)$betCalc)
                {
                    $c->comment = "Balance not correct debit last balance=".$c->amount." new balance is ".$betCalc;
                    $c->amount = $betCalc;
                    $c->save();
                }else{
                    $c->comment = "balance is Okay";
                    $c->save();
                }
            }else{
                $betCalc = MatkaJantari::where('fk_wallet_id', $c->id)->sum('amount');
                if((float)$c->amount != (float)$betCalc)
                {
                    $c->comment = "Balance not correct debit last balance=".$c->amount." new balance is ".$betCalc;
                    $c->amount = $betCalc;
                    $c->save();
                }else{
                    $c->comment = "balance is Okay";
                    $c->save();
                }
            }
        }
        return "done";
    }

    public static function shareWin($timer){
        try {
            $getWin = Bidding::where('status', 'win')->whereNull('win_amount')->where('fk_schedule_id', $timer->id)->get();
            foreach($getWin as $g)
            {
               $result = Result::where('game_id', $g->game_id)->where('fk_schedule_id', $timer->id)->first();
               
               // $wallet = new Wallet;
               // $wallet->fk_user_id = $g->fk_user_id;
               $amount = 0;
               $into = 0;
               if($g->type == "number")
               {
                   $into = 9;
                   $amount = (float)$g->amount*9;
               }
               if($g->type == "green")
               {
                   if((int)$result->number == 5)
                   {
                       $into = 1.48;
                       $amount = (float)$g->amount*1.48;
                   }else{
                       $into = 1.96;
                       $amount = (float)$g->amount*1.96;
                   }
               }
               if($g->type == "red")
               {
                   if((int)$result->number == 0)
                   {
                       $into = 1.48;
                       $amount = (float)$g->amount*1.48;
                   }else{
                       $into = 1.96;
                       $amount = (float)$g->amount*1.96;
                   }
               }
               if($g->type == "violet")
               {
                   $into = 4.5;
                   $amount = (float)$g->amount*4.5;
               }
            //    if($g->partner_id == "1")                
            //    {
            //        $client = new \GuzzleHttp\Client(["base_uri" => "http://159.65.154.250"]);
            //        $options = [
            //            'form_params' => [
            //                'fk_user_id' => $g->fk_user_id,
            //                "amount" => $amount,
            //                "bidding_id" => $g->id,
            //                "intro" =>$g->amount.'x'.$into
            //            ]
            //        ]; 
            //        $response = $client->post("/api/v1/colorgame/win/8", $options);
            //        $data = json_decode($response->getBody(), true);
            //        $g->win_amount = $data['data']['id'];
            //    }
            
                
               $g->win_amount = $wallet->id;
               $g->save();
               $result->is_active = "1";
               $result->save();
           }
        //    BiddingCalculate::withTrashed()->forceDelete();
       } catch (\Throwable $th) {
           //throw $th;
       }
   }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $timer = GameSchedule::find(359);
        $this->shareWin($timer);
        $timer = GameSchedule::whereNull('end')->orderBy('id', 'DESC')->first();
        if(!$timer)
        {
            $last = GameSchedule::orderBy('id', 'DESC')->first();
            if($last->period == 480)
            {
                $count = 0;
            }else{
                $count = $last->period+1;
            }
            $save = new GameSchedule();
            $save->period = $count;
            $save->start = \Carbon\Carbon::now()->toDateTimeString();
            $save->result_declared = "0";
            $save->is_active = "1";
            $save->save();
        }else{
            $to_time = strtotime(\Carbon\Carbon::now()->toDateTimeString());
            $from_time = strtotime($timer->start);
            // $time = (int)env("GAMETIME") - (round(abs($to_time - $from_time) / 60,2));
            $end = date('Y-m-d H:i:s',strtotime('+0 hour +3 minutes',strtotime($timer->start)));
            $time = strtotime($end) - strtotime(\Carbon\Carbon::now()->toDateTimeString());
            
            if($time<=2 && $timer->result_declared == "0")
            {
                $result = Result::declare($timer);
                foreach($result as $g)
                {
                    if($g->result)
                    {
                        $win = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', "number")
                                ->where('number', $g->result->number)
                                ->update([
                                    'status' => "win",
                                    "fk_result_id"=>$g->result->id
                                ]);
                        $loss = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', "number")
                                ->where('number', '!=',$g->result->number)
                                ->update([
                                    'status' => "loss",
                                    "fk_result_id"=>$g->result->id
                                ]);
                        
                        if($g->result->color == $g->result->color2)
                        {
                            $win = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', $g->result->color)
                                ->update([
                                    'status' => "win",
                                    "fk_result_id"=>$g->result->id
                                ]);
                            $loss = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', '!=', "number")
                                ->where('type', '!=', $g->result->color)
                                ->update([
                                    'status' => "loss",
                                    "fk_result_id"=>$g->result->id
                                ]);
                        }
                        if($g->result->number == 5)
                        {
                            $win = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', 'green')
                                ->update([
                                    'status' => "win",
                                    "fk_result_id"=>$g->result->id
                                ]);
                            $loss = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', 'red')
                                ->update([
                                    'status' => "loss",
                                    "fk_result_id"=>$g->result->id
                                ]);
                        }

                        if($g->result->number == 0)
                        {
                            $win = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', 'red')
                                ->update([
                                    'status' => "win",
                                    "fk_result_id"=>$g->result->id
                                ]);
                            $loss = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', 'green')
                                ->update([
                                    'status' => "loss",
                                    "fk_result_id"=>$g->result->id
                                ]);
                        }
                        if($g->result->number == 5 || $g->result->number == 0)
                        {
                            $win = Bidding::where('game_id', $g->id)
                            ->where('fk_schedule_id', $timer->id)
                            ->where('type', "violet")
                            ->update([
                                'status' => "win",
                                "fk_result_id"=>$g->result->id
                            ]);
                        }else{
                            $loss = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', "violet")
                                ->update([
                                    'status' => "loss",
                                    "fk_result_id"=>$g->result->id
                                ]); 
                        }
                    }
                }
                    $timer->end = \Carbon\Carbon::now()->toDateTimeString();
                    $timer->is_active = "0";
                    $timer->result_declared = "1";
                    $timer->save();
                    $this->shareWin($timer);
                    $check = GameSchedule::whereNull('end')->first();
                    if(!$check)
                    {
                        $last = GameSchedule::orderBy('id', 'DESC')->first();
                        if($last->period == 480)
                        {
                            $count = 0;
                        }else{
                            $count = $last->period+1;
                        }
                        $save = new GameSchedule();
                        $save->period = $count;
                        // $save->start = \Carbon\Carbon::now()->toDateTimeString();
                        $save->start = date("Y-m-d H:i:s", strtotime('+3 minutes', strtotime($timer->start)));
                        $save->result_declared = "0";
                        $save->is_active = "1";
                        $save->save();
                    }
            }

            if((int)$time<=30)
            {
                $result = Result::declare($timer);
            }
            
            if((int)$time<=10)
            {
                $game = Game::get();
                foreach($game as $g)
                {
                    $result = Result::where('game_id', $g->id)->where('fk_schedule_id', $timer->id)->first();
                    if($result)
                    {
                        $win = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', "number")
                                ->where('number', $result->number)
                                ->update([
                                    'status' => "win",
                                    "fk_result_id"=>$result->id
                                ]);
                        $loss = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', "number")
                                ->where('number', '!=',$result->number)
                                ->update([
                                    'status' => "loss",
                                    "fk_result_id"=>$result->id
                                ]);
                        
                        if($result->color == $result->color2)
                        {
                            $win = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', $result->color)
                                ->update([
                                    'status' => "win",
                                    "fk_result_id"=>$result->id
                                ]);
                            $loss = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', '!=', "number")
                                ->where('type', '!=', $result->color)
                                ->update([
                                    'status' => "loss",
                                    "fk_result_id"=>$result->id
                                ]);
                        }

                        if($result->number == 5)
                        {
                            $win = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', 'green')
                                ->update([
                                    'status' => "win",
                                    "fk_result_id"=>$result->id
                                ]);
                            $loss = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', 'red')
                                ->update([
                                    'status' => "loss",
                                    "fk_result_id"=>$result->id
                                ]);
                        }

                        if($result->number == 0)
                        {
                            $win = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', 'red')
                                ->update([
                                    'status' => "win",
                                    "fk_result_id"=>$result->id
                                ]);
                            $loss = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', 'green')
                                ->update([
                                    'status' => "loss",
                                    "fk_result_id"=>$result->id
                                ]);
                        }

                        if($result->number == 5 || $result->number == 0)
                        {
                            $win = Bidding::where('game_id', $g->id)
                            ->where('fk_schedule_id', $timer->id)
                            ->where('type', "violet")
                            ->update([
                                'status' => "win",
                                "fk_result_id"=>$result->id
                            ]);
                        }else{
                            $loss = Bidding::where('game_id', $g->id)
                                ->where('fk_schedule_id', $timer->id)
                                ->where('type', "violet")
                                ->update([
                                    'status' => "loss",
                                    "fk_result_id"=>$result->id
                                ]); 
                        }
                    }    
                    $result->is_active ="1";
                    $result->save();  
                } 

                //new start
                $timer->end = \Carbon\Carbon::now()->toDateTimeString();
                $timer->is_active = "0";
                $timer->result_declared = "1";
                $timer->save();
                // if((int)$time<=2)
                // {
                   
                // }
                $check = GameSchedule::whereNull('end')->first();
                if(!$check)
                {
                    $this->shareWin($timer);
                    $last = GameSchedule::orderBy('id', 'DESC')->first();
                    if($last->period == 480)
                    {
                        $count = 0;
                    }else{
                        $count = $last->period+1;
                    }
                    $save = new GameSchedule();
                    $save->period = $count;
                    $save->start = date("Y-m-d H:i:s", strtotime('+3 minutes', strtotime($timer->start)));
                    $save->result_declared = "0";
                    $save->is_active = "1";
                    $save->save();
                }
            }
            if((int)$time<=8)
            {
                
            }
            //bhugtan
        }
      $response = $this->duplicate();
      // Delete Bidding for not deduct wallet balance
      $bidding = Bidding::whereDate('bidding_time','<=', date("Y-m-d H:m:s", strtotime('-5 minutes')))->whereNull('fk_wallet_id')->delete();
      return 1;
    }
}