<?php

namespace App\Http\Controllers\Api\website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\GameTime;
use App\models\Result;
use App\models\GameSchedule;
use App\models\MatkaResult;
use App\models\MatkaSchedule;
use App\models\Setting;

class ResultController extends Controller
{

    private static function month(){
        $dates = [];
        if(\Request::get('year') != null)
        {
            $year = \Request::get('year');
        }else{
            $year = date('Y');
        }
        if(\Request::get('month') != null)
        {
            // $months = Month::find(\Request::get('month'));
            $month = \Request::get('month');
            // $month = str_pad($months->month_number, 2, '0', STR_PAD_LEFT);
        }else{
            $month = date('m');
        }
        for($i = 1; $i <=  date('t', strtotime($year.'-'.$month)); $i++)
        {
            
        // add the date to the dates array
            $dates[] = $year . "-" . $month . "-" . str_pad($i, 2, '0', STR_PAD_LEFT);
        }
        
        $games = GameTime::with('name')->where('show_main', '1');
        if(\Request::get('show_more') != null)
        {
            $games = $games->orWhere('id', \Request::get('show_more'));
        }
        $games = $games->orderBy('result_time', 'ASC')->get();
        
            $array = [];
            foreach($dates as $d)
            {
                $gameArray= [];
                foreach($games as $g)
                {
                    // dd($g);
                    $result= MatkaResult::where('created_at','LIKE','%'. date('Y-m-d', strtotime($d)).'%')->where('fk_game_timer_id', $g->id)->orderBy('id','DESC')->first();
                    array_push($gameArray, ['game'=>$g, 'result'=>$result]);
                }
                array_push($array, ['date'=>date('d-m-Y', strtotime($d)), 'games'=>$gameArray]);
            }
            // dd($array);
            return ['array'=>$array, 'game'=>$games];
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        date_default_timezone_set("Asia/Kolkata"); 

        $timer = GameSchedule::orderBy('id', 'DESC')->where('is_active', '1')->first();
        $to_time = strtotime(date('H:i:s'));
        $from_time = date('Y-m-d H:i:s',strtotime('+0 hour +30 minutes',strtotime($timer->start)));
        $andar_time = date('Y-m-d H:i:s',strtotime('+0 hour +15 minutes',strtotime($timer->start)));
        $second = strtotime($from_time) - strtotime(\Carbon\Carbon::now()->toDateTimeString());
        
        $monthnametime = date("F d, Y", strtotime($from_time)).' '.date('H:i:s',strtotime('+0 hour +30 minutes',strtotime($timer->start)));
        $gameTimer = ['id'=>$timer->id,'start'=>$timer->start, "end"=>$from_time,"andar"=>$andar_time, "endString"=>strtotime($from_time), 'second'=>$second, 'monthname'=>$monthnametime];
        
        $latest = ["fk_number_id"=>'-'];
        $a_latest = Result::with('game')->where('a_active', '1')->orderBy('id', 'DESC')->first();
        if($a_latest)
        {
            $latest['fk_number_id'] = $a_latest->a;
            $b_latest = Result::with('game')->where('id', $a_latest->id)->where('b_active', '1')->orderBy('id', 'DESC')->first();
            
            if($b_latest)
            {
                $latest['fk_number_id'] = $latest['fk_number_id'].''.$b_latest->b;
            }else{
                $latest['fk_number_id'] = $latest['fk_number_id'].'-';
            }
            // $latest->number = "--";
        }
        $games = GameSchedule::where('id', '!=', $a_latest->fk_schedule_id)->whereNotNull("end")->with(['result'])->take(5)->orderBy('id', 'DESC')->get();
        if(!$games->isEmpty())
        {
            foreach($games as $g)
            {
                $g->result_time = \Carbon\Carbon::parse($g->start)->format('h:i a');
                if($g->result)
                {
                    if($g->result->fk_number_id<10)
                    {
                        $g->result->number = '0'.$g->result->fk_number_id;
                    }else{
                        $g->result->number = $g->result->fk_number_id;
                    }
                }
            }
        }

        // matka
        $matka_latest = MatkaResult::with('game')->orderBy('id', 'DESC')->first();
        if($matka_latest)
        {
            if($matka_latest->fk_number_id<10)
            {
                $matka_latest->number = '0'.$matka_latest->fk_number_id;
            }else{
                $matka_latest->number = $matka_latest->fk_number_id;
            }
            $matka_latest->game->result_time = \Carbon\Carbon::parse($matka_latest->game->result_time)->format('h:i a');
        }
        $matkaGames = GameTime::with(['name', 'result'=>function($q){
            $q->whereDate('created_at', date('Y-m-d'));
        }, 'yesterday'=>function($q){
            $q->whereDate('created_at', date('Y-m-d', strtotime('-1 Days')));
        }])->orderBy('result_time', 'ASC')->get();
        if(!$matkaGames->isEmpty())
        {
            foreach($matkaGames as $g)
            {
                $g->result_time = \Carbon\Carbon::parse($g->result_time)->format('h:i a');
                if($g->result)
                {
                    if($g->result->fk_number_id<10)
                    {
                        $g->result->number = '0'.$g->result->fk_number_id;
                    }else{
                        $g->result->number = $g->result->fk_number_id;
                    }
                }
                if($g->yesterday)
                {
                    if($g->yesterday->fk_number_id<10)
                    {
                        $g->yesterday->number = '0'.$g->yesterday->fk_number_id;
                    }else{
                        $g->yesterday->number = $g->yesterday->fk_number_id;
                    }
                }
            }
        }

        $help = Setting::where('type', 'help')->first();
        
       
        return api(['result'=> $latest, 'games'=> $games, 'matka_latest'=>$matka_latest, 'matka_game'=>$matkaGames, 'game_timer'=>$gameTimer, 'help'=>$help, 'chart'=>$this->month()]);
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
        //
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
