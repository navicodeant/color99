<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\GameTime;
use App\models\Result;
use App\models\GameSchedule;
class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = \Auth()->user();
        if(\Request::get('version') != null)
        {
            $user->version = \Request::get('version');
            $user->save();
        }
        $latest = ["fk_number_id"=>'-'];
        
        // $a_latest = Result::with('game')->where('a_active', '1')->orderBy('id', 'DESC')->first();
        $a_latest = Result::with('game')->orderBy('id', 'DESC')->first();
        if($a_latest)
        {
            if($a_latest->a_active == "1")
            {
                $latest['fk_number_id'] = $a_latest->a;
                $b_latest = Result::with('game')->where('id', $a_latest->id)->where('b_active', '1')->orderBy('id', 'DESC')->first();
                
                if($b_latest)
                {
                    $latest['fk_number_id'] = $latest['fk_number_id'].''.$b_latest->b;
                }else{
                    $latest['fk_number_id'] = $latest['fk_number_id'].'-';
                }
            }else{
                $latest['fk_number_id'] = "--";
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
        $resultBkp = "";
        if(\Request::get('game') != null)
        {
            $resultBkp = Result::where('fk_game_timer_id', \Request::get('game'))->orderBy('created_at', 'DESC')->get();
            if(!$resultBkp->isEmpty())
            {
                foreach($resultBkp as $item)
                {
                    $item->date = \Carbon\Carbon::parse($item->created_at)->format('M d, Y');
                    $item->number = ($item->fk_number_id<10?'0'.$item->fk_number_id:$item->fk_number_id);
                }
            }
        }
        return api(['result'=> $latest, 'games'=> $games, 'result_list'=>$resultBkp]);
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
