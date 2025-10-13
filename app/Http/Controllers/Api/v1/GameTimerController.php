<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\GameTime;
class GameTimerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
           // $get = GameTime::with('name')->orderBy('result_time', 'ASC')->get();
           $get = GameTime::with('name')->orderBy('status', 'ASC')->get();
           if($get)
           {
               foreach($get as $g)
               {
                   $g->start_time = \Carbon\Carbon::parse($g->start_time)->format('h:i a');
                   $g->end_time = \Carbon\Carbon::parse($g->end_time)->format('h:i a');
                   $g->result_time = \Carbon\Carbon::parse($g->result_time)->format('h:i a');
               }
               return api(['data' => $get]);
           }else{
               return api()->notFound(['errorMsg' => 'Game is not Active at now']);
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
