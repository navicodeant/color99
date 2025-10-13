<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Bidding;
use App\models\MatkaJantari;
use App\models\GameTime;
use App\models\Wallet;
class BetsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $getGame = GameTime::with(["name", "result"=>function($q){
            // $q->whereDate('created_at', ;
        }])->get();
        $from = (\Request::get('from')?date('Y-m-d', strtotime(\Request::get('from'))):date('Y-m-d')).' 04:15:00';
        $to = (\Request::get('to')?date('Y-m-d', strtotime(\Request::get('to'))):date('Y-m-d')).' 04:15:00';
        
        foreach($getGame as $g)
        {
            $data= ["total_amount"=>0, "win_amount"=>0, 'profit_loss'=>0];
            
            $data['total_amount'] = MatkaJantari::where('fk_game_timer_id', $g->id)->where('created_at', '>=',$from)->where('created_at', '<=',$to)->sum('amount');
            $data['win_j'] = MatkaJantari::where('fk_game_timer_id', $g->id)->where('created_at','>=', $from)->where('created_at', '<=',$to)->where('type', 'j')->where('status',  'win')->sum('amount');
            $data['win_a'] = MatkaJantari::where('fk_game_timer_id', $g->id)->where('created_at','>=', $from)->where('created_at', '<=',$to)->where('type', 'a')->where('status',  'win')->sum('amount');
            $data['win_b'] = MatkaJantari::where('fk_game_timer_id', $g->id)->where('created_at','>=', $from)->where('created_at', '<=',$to)->where('type', 'b')->where('status',  'win')->sum('amount');
            $data['win_amount'] = ($data['win_j']*90) + ($data['win_b']*9) + ($data['win_a']*9) ; 
            $data['profit_loss'] = $data['total_amount'] - $data['win_amount'];
            $g->data = $data;
        }
        $data['add_money'] = Wallet::where('transection', 'credit')->where('created_at','>=', $from)->where('created_at', '<=',$to)->where('type', 'add_money')->where('status',  'success')->sum('amount');
        $data['withdraw'] = Wallet::where('created_at','>=', $from)->where('created_at', '<=',$to)->where('type', 'withdraw')->where('status',  'success')->sum('amount');
        
        
        return view('admin.pages.bets.index', compact('getGame', 'data'));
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
