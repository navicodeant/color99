<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\models\Bidding;
use App\models\Number;
use App\models\ColorNumber;
use App\models\Calculate;
use App\models\Game;
use App\models\BiddingCalculate;
use App\models\GameSchedule;
class Result extends Model
{
    use SoftDeletes;

    
    public function game(){
        return $this->belongsTo(Game::class, 'game_id');
    }


    public function slot(){
        return $this->belongsTo(GameSchedule::class, 'fk_schedule_id', 'id');
    }

    public function totalBid($result){
        // dd($result);
        $sum = Bidding::where('fk_result_id', $result->id)->where('fk_schedule_id', $result->fk_schedule_id)->sum("amount");
        // if($result->fk_number_id == "11")
        // {
        //     dd($result->id, $result->fk_schedule_id);
        // }
        // dd($sum);
        return $sum;
    }
    public function totalWin($result){
        $jodi = Bidding::where('fk_result_id', $result->id)->where('type', 'j')->where('status', 'win')->where('fk_schedule_id', $result->fk_schedule_id)->sum("amount");
        $haruf = Bidding::where('fk_result_id', $result->id)->where('type', '!=','j')->where('status', 'win')->where('fk_schedule_id', $result->fk_schedule_id)->sum("amount");
        return ($jodi*90)+($haruf*9);
    }

    public static function declare($timer)
    {
        $games = Game::get();
        foreach($games as $g)
        {
            $numbers = ColorNumber::get();
            foreach($numbers as $n)
            {
                $total = Bidding::where('game_id', $g->id)
                            ->where('fk_schedule_id', $timer->id)
                            ->where('type', 'number')
                            ->where('number', $n->number)
                            ->sum('amount');
                $save = BiddingCalculate::where("game_id", $g->id)->where("number", $n->number)->where('fk_schedule_id', $timer->id)->first();
                if(!$save)
                {
                    $save = new BiddingCalculate();
                }
                $save->game_id = $g->id;
                $save->fk_schedule_id = $timer->id;
                $save->number = $n->number;
                $save->amount = $total;
                $save->win = $total*9;
                $save->save();
                $n->total = $total;
                //green
                if($n->number == 1 || $n->number == 3 || $n->number == 7 || $n->number == 9)
                {
                    $totalGreen = Bidding::where('game_id', $g->id)
                    ->where('fk_schedule_id', $timer->id)
                    ->where('type', 'green')
                    ->sum('amount');    
                    $save->win = $save->win+($totalGreen*1.9);
                    $save->amount = $totalGreen;
                    $save->save();
                }

                // red
                if($n->number == 2 || $n->number == 4 || $n->number == 6 || $n->number == 8)
                {
                    $totalGreen = Bidding::where('game_id', $g->id)
                    ->where('fk_schedule_id', $timer->id)
                    ->where('type', 'red')
                    ->sum('amount');    
                    $save->win = $save->win+($totalGreen*1.96);
                    $save->amount = $totalGreen;
                    $save->save();
                }

                // Violet
                if($n->number == 0 || $n->number == 5)
                {
                    $totalGreen = Bidding::where('game_id', $g->id)
                    ->where('fk_schedule_id', $timer->id)
                    ->where('type', 'violet')
                    ->sum('amount');    
                    $save->win = $save->win+($totalGreen*4.5);
                    $save->amount = $totalGreen;
                    $save->save();
                }

                if($n->number == 5)
                {
                    $totalGreen = Bidding::where('game_id', $g->id)
                    ->where('fk_schedule_id', $timer->id)
                    ->where('type', 'green')
                    ->sum('amount');    
                    $save->win = $save->win+($totalGreen*1.48);
                    $save->amount = $totalGreen;
                    $save->save();
                }

                if($n->number == 0)
                {
                    $totalGreen = Bidding::where('game_id', $g->id)
                    ->where('fk_schedule_id', $timer->id)
                    ->where('type', 'red')
                    ->sum('amount');    
                    $save->win = $save->win+($totalGreen*1.48);
                    $save->amount = $totalGreen;
                    $save->save();
                }
            }

            // declared result
            $sum = BiddingCalculate::where('fk_schedule_id', $timer->id)->where('game_id', $g->id)->orderBy('amount', 'ASC')->sum("amount");
            $lastResults = Result::where('game_id', $g->id)->orderBy('id', 'DESC')->first();
            if($lastResults)
            {
                $find = BiddingCalculate::where('number', '!=', $lastResults->number)->where('fk_schedule_id', $timer->id)->where('game_id', $g->id);
            }else{
                $find = BiddingCalculate::where('fk_schedule_id', $timer->id)->where('game_id', $g->id);
            }
            if($sum == 0)
            {
                $find = $find->inRandomOrder();
            }else{
                $amount = $sum - (($sum*30)/100);
                $find = $find->where("win", '<=', $amount)->orderBy('win', 'ASC');
                // $find = $find->inRandomOrder();
            }

            // $find = $find->orderBy('win', 'ASC')->first();
            $find = $find->first();
            if(!$find)
            {
                $find = BiddingCalculate::where('number', '!=', $lastResults->number)->where('fk_schedule_id', $timer->id)->where('game_id', $g->id)->inRandomOrder()->first();   
            }

            $findNumber = ColorNumber::where("number", (int)$find->number)->first();
            
            // dd($findNumber, (int)$find->number);
            $saveResult = Result::where('fk_schedule_id', $timer->id)->where('game_id', $g->id)->first();
            if(!$saveResult)
            {
                $saveResult = new Result();
                $saveResult->fk_schedule_id = $timer->id;
                $saveResult->game_id = $g->id;
                $saveResult->price = $g->series.''.rand(111, 999).''.$findNumber->number;
                $saveResult->number = $findNumber->number;
                $saveResult->color2 = $findNumber->color2;
                $saveResult->color = $findNumber->color;
                $saveResult->save();
            }
            $g->result = $saveResult;
        }
        BiddingCalculate::where('fk_schedule_id', $timer->id)->delete();
        return $games;
    }

    public function time(){
        return $this->belongsTo(GameSchedule::class, 'fk_schedule_id', 'id');
    }

    public function bidding(){
        return $this->hasMany(Bidding::class, 'fk_schedule_id');
    }

}
