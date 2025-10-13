<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\models\GameTime;
use App\models\MatkaSchedule;
use App\models\Bidding;
use App\models\MatkaJantari;

class test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'matka:game';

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

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $get = GameTime::orderBy('id', 'DESC')->get();
        $now = date('Y-m-d H:i:s');        
        // $now = "2020-03-25 00:00:00";
        foreach ($get as $key => $g) {
            $find = MatkaSchedule::where('fk_game_timer_id', $g->id)->where('result_declared', '0')->orderBy('id', 'DESC')->first();            
            if($find)
            {
                $date = date('Y-m-d', strtotime($find->start));
                $nextDate = date('Y-m-d', strtotime($find->start. '+1 day'));            
            }else{
                $date = date('Y-m-d');
                $nextDate = date('Y-m-d', strtotime('+1 day'));            
            }      
            
            
            
            if(strtotime($g->end_time) < strtotime($g->start_time))
            {
                $g->end_time = $nextDate.' '.$g->end_time;                
            }else{
                $g->end_time = $date.' '.$g->end_time;                
            }
            $g->start_time = $date.' '.$g->start_time;
            
            // dd('Now '.$now, 'Start '.$g->start_time, 'end '.$g->end_time, strtotime($g->start_time) < strtotime($now), strtotime($now) < strtotime($g->end_time));

            if(strtotime($g->start_time) < strtotime($now) && strtotime($now) < strtotime($g->end_time))
            {
                $lastDateOfThisMonth =strtotime('last day of this month') ;
                $lastDay = date('d', $lastDateOfThisMonth);
                $to = date('d');
                if((int)$lastDay>(int)$to)
                {
                    if($g->result_status == '1')
                    {
                        $g->status = '1';
                        $g->result_status = "0";
                        $g->save();
                        $new = new MatkaSchedule;
                        $new->fk_game_timer_id = $g->id;
                        $new->start = $g->start_time;
                        $new->result_declared = '0';
                        $new->is_active = "1";
                        $new->save();
                    }
                }
            }else{
                // dd('Now '.$now, 'Start '.$g->start_time, 'end '.$g->end_time, strtotime($g->start_time) < strtotime($now), strtotime($now) < strtotime($g->end_time));
                $find = MatkaSchedule::where('fk_game_timer_id', $g->id)->orderBy('id', 'DESC')->first();
                
                if($find)
                {
                    $g->status = '0';
                    $g->save();
                    $find->end = $g->end_time;
                    $find->save();
                }
            }
        }
        
        // Delete Bidding for not deduct wallet balance
        $bidding = MatkaJantari::whereDate('bidding_time','<=', date("Y-m-d H:m:s", strtotime('-1 minutes')))->whereNull('fk_wallet_id')->delete();
        
    }
}
