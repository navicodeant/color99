<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Number;
use App\models\GameTime;
use App\User;
use App\models\Result;
use App\models\GameSchedule;
use App\models\Game;
use App\models\Bidding;
use App\models\ColorNumber;
use App\models\Wallet;

class JantariController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $timer = GameSchedule::orderBy('id', 'DESC');
        if(\Request::get('id') != null)
        {
            $timer = $timer->where('id', \Request::get('id'));
        }else{
            $timer = $timer->whereNull('end');
        }
        $timer = $timer->first();
        $data['timer'] = $timer;
        $data['partner'] = User::where('fk_role_id', 2)->get();
        $data['total'] = 0;
        $games = Game::get();
        foreach($games as $g)
        {
            $data['result'] = Result::where('game_id', $g->id)->where('fk_schedule_id', $timer->id)->first();
            $data['last'] = Result::where('game_id', $g->id)->where('fk_schedule_id', '!=',$timer->id)->orderBy('id', 'DESC')->first();
            $data['numbers'] = ColorNumber::get();
            $g['total'] = 0;
            foreach($data['numbers'] as $n)
            {
                $n['total'] = Bidding::where('type', 'number')->where('game_id', $g->id)->where('fk_schedule_id', $timer->id)->where('number', $n->number)->sum('amount');
                $g['total'] = $g['total']+$n['total'];
            }
            $data['green'] = Bidding::where('type', 'green')->where('game_id', $g->id)->where('fk_schedule_id', $timer->id)->sum('amount');
            $data['violet'] = Bidding::where('type', 'violet')->where('game_id', $g->id)->where('fk_schedule_id', $timer->id)->sum('amount');
            $data['red']  = Bidding::where('type', 'red')->where('game_id', $g->id)->where('fk_schedule_id', $timer->id)->sum('amount');
            $g["bet"] = $data;
            $g['total'] = $data['green']+$data['violet']+$data['red'];
        }
        return view('admin.pages.jantari.index', compact('data','games'));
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

    public function shareAmount()
    {
        $get = Bidding::where('status', 'win')->whereDate("created_at", date('Y-m-d'))->get();
        foreach($get as $g)
        {
            $amountShare = Wallet::where('fk_bidding_id', $g->id)->first();
            if(!$amountShare)
            {
                $amountShare = new Wallet;
            }

            $amountShare->fk_user_id = $g->fk_user_id;
            $amountShare->amount = $g->amount*9;
            $amountShare->balance = $g->amount*9;
            $amountShare->transection='credit';
            $amountShare->type = 'win';
            $amountShare->status = 'success';
            $amountShare->fk_bidding_id = $g->id;
            $amountShare->save();
        }
        return \Redirect::back()->withInput(['success' => 'Successfully Shared Amount']);
    }
}
