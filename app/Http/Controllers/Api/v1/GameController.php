<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\GameTime;
use App\models\Game;
use App\models\GameSchedule;
class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        date_default_timezone_set("Asia/Kolkata"); 
        $game = Game::get();
        foreach($game as $g)
        {
            // $g->slug = \Str::slug($g->name);
        }
        // $timer = GameSchedule::orderBy('id', 'DESC')->where('is_active', '1')->first();
        $timer = GameSchedule::orderBy('id', 'DESC')->first();
        $timer->period = date('Ymd', strtotime($timer->start)).''.$timer->period;
        $to_time = strtotime(date('H:i:s'));
        $from_time = date('Y-m-d H:i:s',strtotime('+0 hour +3 minutes',strtotime($timer->start)));
        $second = strtotime($from_time) - strtotime(\Carbon\Carbon::now()->toDateTimeString());
        return api(['id'=>$timer->id,'start'=>$timer->start, "end"=>$from_time, "endString"=>strtotime($from_time), 'second'=>$second,'timer'=>$timer, 'game'=>$game]);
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
