<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\GameTime;
use App\models\GameName;
use App\models\GameSchedule;
use App\models\Result;
use App\models\Bidding;
use App\models\MatkaSchedule;
use App\models\MatkaJantari;
use App\models\Wallet;
use App\models\Calculate;
use App\User;

class GameTimerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        $data['name'] = GameName::orderBy('name', 'ASC')->get();
        $data['active'] = GameTime::where('status', '1')->count();
        $data['deactive'] = GameTime::where('status', '0')->count();
        $data['edit'] = '';
        if(\Request::get('id') != null)
        {
            $data['edit'] = GameTime::find(\Request::get('id'));
        }
        $data['timer'] = GameTime::with('name')->orderBy('id', 'DESC')->get();
        return view('admin.pages.setting.game-timer', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $get = GameTime::get();
        foreach($get as $g)
        {
            $g->status = \Request::get('type');
            $g->save();
        }
        return \Redirect::back()->withInput(['success' => 'Successfully Off Game']);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(isset($request->id) || $request->id != '')
        {
            $save = GameTime::find($request->id);
        }else{
            $save = new GameTime();
        }
        $save->fk_user_id = auth()->user()->id;
        $save->fk_game_name_id = $request->fk_game_name_id;
        $save->start_time = $request->start_time;
        $save->end_time = $request->end_time;
        $save->result_time = $request->result_time;
        $save->max_amount = $request->max_amount;
        $save->max_amount_time = $request->max_amount_time;
        // $save->status = '1';
        // $save->result_status = '0';
        $saved = $save->save();
        if($saved)
            return \Redirect::route('game-timer.index')->withInput(['success' => 'Successfully Submitted']);
        return \Redirect::back()->withInput(['error' => 'Not Submitted Game Timer']);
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
        $find = GameTime::find($id);
        if($find)
        {
            $find->status = \Request::get('status');
            $find->save();
            if(\Request::get('status') == '1')
            {
                return \Redirect::back()->withInput(['success' => 'Game is Start']);
            }else{
                return \Redirect::back()->withInput(['error' => 'Game is Off']);
            }
        }else{
            return \Redirect::back()->withInput(['error' => 'Game not found']);
        }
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
        $find = GameTime::find($id);
        if($find)
        {
            $find->delete();
            return \Redirect::back()->withInput(['success' => 'Successfully Delete']);   
        }else{
            return \Redirect::back()->withInput(['error' => 'Game Timer not found']);
        }
    }

    public function test(){
        // $users = User::where('fk_role_id', 'user')->get();
        // $total = 1;
        // foreach($users as $u)
        // {
        //     if(strlen($u->referal_code)>10)
        //     {
        //         $u->referal_code = substr($u->referal_code, 0, 10);
        //         $u->save();
        //         $total++;
        //     }
        // }
        // dd($users, $total);
        // diamond game bet delete
        if(\Request::get('game') == "dm")
        {
            $get = GameSchedule::whereNull('record_deleted')->where('start', '<=', date('Y-m-d', strtotime('-5 Days')))->orderBy('id','DESC')->get();
            // dd(date('Y-m-d', strtotime('-5 Days')), $get[0]);
            foreach($get as $g)
            {
                $bidding = Bidding::where('fk_schedule_id', $g->id)->delete();
                $cal = Calculate::where('fk_schedule_id', $g->id)->delete();
                $g->record_deleted = date('Y-m-d H:i:s');
                $g->save();
            }
        }
        if(\Request::get('game') == "delhi")
        {
            $get = MatkaSchedule::whereNull('record_deleted')->where('start', '<=', date('Y-m-d', strtotime('-38 Days')))->get();
            foreach($get as $g)
            {
                $bidding = MatkaJantari::where('fk_schedule_id', $g->id)->delete();
                $g->record_deleted = date('Y-m-d H:i:s');
                $g->save();
            }
        }
        dd(\Request::get('game'));
        // $user = User::whereIn('id', [9437,9036,4487])->get();
        // foreach($user as $u)
        // {
            // $bidding = MatkaJantari::where('fk_user_id', $u->id)->withTrashed()->get();
            // if(!$bidding->isEmpty())
            // {
            //     foreach($bidding as $b)
            //     {
            //         if($b->status == "loss")
            //         {
            //             $check = Wallet::find($b->fk_wallet_id);
            //             if(!$check)
            //             {
            //                 $b->delete();
            //             }
            //         }else{
            //             $check = Wallet::find($b->fk_wallet_id);
            //             if(!$check)
            //             {
            //                 $win = Wallet::where('fk_bidding_id', $b->id)->first();
            //                 if($win)
            //                 {
            //                     $win->delete();
            //                 }
            //                 $b->delete();
            //             }
            //         }
            //     }
            // }
        //     $wallet = Wallet::where('fk_user_id', $u->id)->delete();
        // }
        // dd($user);
    }
}