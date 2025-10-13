<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Wallet;
use App\User;
use App\models\Result;
use App\models\Bidding;
use App\models\MatkaResult;
use App\models\MatkaJantari;


class DashboardController extends Controller
{
    public function index() {
//        dd(\Hash::make('asdfghjkl@123'));
        $data['result'] = Result::orderBy('id', 'DESC')->first();
        
        // Diamond Win
        if($data["result"])
        {
            
            $data['total_amount'] = Bidding::where('fk_result_id', $data['result']->id)->sum('amount');
            $data['win_a'] = Bidding::where('fk_result_id', $data['result']->id)->where('type', 'a')->where('status',  'win')->sum('amount');
            $data['win_b'] = Bidding::where('fk_result_id', $data['result']->id)->where('type', 'b')->where('status',  'win')->sum('amount');
            $data['win_j'] = Bidding::where('fk_result_id', $data['result']->id)->where('type', 'j')->where('status', 'win')->sum('amount');
            $data['win_amount'] = $data['win_b']*9 + $data['win_a']*9+$data['win_j']*90 ;
            $data['profit_loss'] = $data['total_amount'] - $data['win_amount'];
            // if(\Request::get('test') != null)
            // {
            //     dd($data);
            // }    
        }else{
            $data['total_amount'] = "0";
            $data['win_amount'] = "0";
            $data['profit_loss'] = "0";
        }

        // Delhi Game

        $data['result_matka'] = MatkaResult::with('game')->orderBy('id', 'DESC')->first();
        if(\Request::get('date') != null)
        {
            $to = date('Y-m-d', strtotime(\Request::get('date'))).' 04:15:00';
			
			$from = date('Y-m-d', strtotime(date('Y-m-d', strtotime(\Request::get('date'). ' + 1 days')))).' 04:15:00';;
        }else{
            if(strtotime(date('H:m')) < strtotime("12:00") && strtotime(date('H:m')) < strtotime("04:15"))
            {
                $to = date('Y-m-d', strtotime("-1 Day")).' 04:15:00';
                $from = date('Y-m-d').' 04:15:00';
            }else{
                $to = date('Y-m-d').' 04:15:00';	
                $from = date('Y-m-d', strtotime("+1 Day")).' 04:15:00';
            }
        }
        
        // if(\Request::get('test') != null)
        // {
        //     dd($to,$from, strtotime(date('H:m')) < strtotime("12:00"));
        // }
        if($data["result_matka"])
        {
            // dd($to, $from);
            $data['total_amount_matka'] = MatkaJantari::where('created_at', '>=',$to)->where('created_at', '<=',$from)->sum('amount');
            $data['last_total_amount_matka'] = MatkaJantari::where('fk_result_id', $data['result_matka']->id)->sum('amount');
            $data['win_a_matka'] = MatkaJantari::where('fk_result_id', $data['result_matka']->id)->where('type', 'a')->where('status',  'win')->sum('amount');
            $data['win_b_matka'] = MatkaJantari::where('fk_result_id', $data['result_matka']->id)->where('type', 'b')->where('status',  'win')->sum('amount');
            $data['win_j_matka'] = MatkaJantari::where('fk_result_id', $data['result_matka']->id)->where('type', 'j')->where('status', 'win')->sum('amount');
            $data['win_amount_matka'] = $data['win_a_matka']*9.5 + $data['win_b_matka']*9.5+$data['win_j_matka']*95 ;
            // dd($data);
            $data['profit_loss_matka'] = $data['last_total_amount_matka'] - $data['win_amount_matka'];

            $data['total_win_a_matka'] = MatkaJantari::where('created_at', '>=',$to)->where('created_at', '<=',$from)->where('type', 'a')->where('status',  'win')->sum('amount');
            $data['total_win_b_matka'] = MatkaJantari::where('created_at', '>=',$to)->where('created_at', '<=',$from)->where('type', 'b')->where('status',  'win')->sum('amount');
            $data['total_win_j_matka'] = MatkaJantari::where('created_at', '>=',$to)->where('created_at', '<=',$from)->where('type', 'j')->where('status', 'win')->sum('amount');
            $data['total_win_amount_matka'] = $data['total_win_b_matka']*9.5 + $data['total_win_a_matka']*9.5+$data['total_win_j_matka']*95 ;
            $data['total_profit_loss_matka'] = $data['total_amount_matka'] - $data['total_win_amount_matka'];
        }else{
            $data['total_amount_matka'] = "0";
            $data['last_total_amount_matka'] = "0";
            $data['win_amount_matka'] = "0";
            $data['profit_loss_matka'] = "0";
            $data['total_win_a_matka'] = "0";
            $data['total_win_b_matka'] = "0";
            $data['total_win_j_matka'] = "0";
            $data['total_win_amount_matka'] = "0";
            $data['total_profit_loss_matka'] = "0";
        }

        if(\Request::get('date') != null)
        {
            $date = \Request::get('date');
        }else{
            $date = date("Y-m-d");
        }
        $data['add_money'] = Wallet::where('type', 'add_money')->where('created_at', '>=',$to)->where('created_at', '<=', $from)->sum('amount');
        $data['withdraw'] = Wallet::where('type', 'withdraw')->where('created_at', '>=',$to)->where('created_at', '<=', $from)->sum('amount');
        
        $data['a'] = Bidding::where('created_at', '>=',$to)->where('created_at', '<=', $from)->where('type', 'a')->where('status',  'win')->sum('amount');
        $data['b'] = Bidding::where('created_at', '>=',$to)->where('created_at', '<=', $from)->where('type', 'b')->where('status',  'win')->sum('amount');
        $data['j'] = Bidding::where('created_at', '>=',$to)->where('created_at', '<=', $from)->where('type', 'j')->where('status', 'win')->sum('amount');
        $data['win'] = $data['b']*9 + $data['a']*9+$data['j']*90 ;
        // dd($data['win']);
        // $data['win'] = Wallet::where('type', 'win')->whereDate('created_at', date('Y-m-d'))->sum('amount');
        
        $data['totalBid'] = Bidding::where('created_at', '>=',$to)->where('created_at', '<=', $from)->sum('amount');
        $data['recent'] = Wallet::with('user')->take(5)->where('type', 'add_money')->orderBy('created_at', 'DESC')->get();
        \Artisan::call("cache:clear");
        return view('admin.pages.dashboard', compact('data'));
    }

    public function test(){
       
    }
}
