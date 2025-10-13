<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\MatkaResult;
use App\models\GameTime;

class MatkaResultController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $latest = MatkaResult::with('game')->orderBy('id', 'DESC')->first();
        if($latest)
        {
            if($latest->fk_number_id<10)
            {
                $latest->number = '0'.$latest->fk_number_id;
            }else{
                $latest->number = $latest->fk_number_id;
            }
            $latest->game->result_time = \Carbon\Carbon::parse($latest->game->result_time)->format('h:i a');
        }
        $games = GameTime::with(['name', 'result'=>function($q){
            $q->whereDate('created_at', date('Y-m-d'));
        }, 'yesterday'=>function($q){
            $q->whereDate('created_at', date('Y-m-d', strtotime('-1 Days')));
        }])->orderBy('result_time', 'ASC')->get();
        if(!$games->isEmpty())
        {
            foreach($games as $g)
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
        return api(['latest'=>$latest, 'data'=>$games]);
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
