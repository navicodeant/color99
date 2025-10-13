<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Wallet;
use App\models\Result;
use App\models\GameSchedule;
use App\models\Bidding;
use App\models\User;
use App\models\ColorNumber;

class ColorGameController extends Controller
{

    private static function result(){
        $time = GameSchedule::orderBy('id', 'DESC');
        if(\Request::get('id') != null)
        {
            $time = $time->where('id', \Request::get('id'));
        }
        $time = $time->first();
        
        // if($time->is_active == "1" && $time->end == null)
        // {
        //     $time = GameSchedule::orderBy('id', 'DESC')->where('id', '!= ', $time->id)->first();
        // }
        $five = Result::with('game', 'slot')->where('game_id', \Request::get('game'))->where('is_active','1')->orderBy('id', 'DESC')->limit(5)->get();
        $last = Result::with('game', 'slot')->where('game_id', \Request::get('game'))->where('is_active','1')->orderBy('id', 'DESC');
        if(\Request::get('id') != null)
        {
            $last = $last->where('fk_schedule_id', '!=', \Request::get('id'));
        }
        if(\Request::get('date') != null)
        {
            $last = $last->whereDate('created_at', date('Y-m-d', strtotime(\Request::get('date'))));
        }else{
            $last = $last->whereDate('created_at', date('Y-m-d'));
        }
        $last = $last->paginate(\Request::get('limit')?\Request::get('limit'):10);
        foreach($last as $l)
        {
            $l->slot->time = date('Ymd', strtotime($l->slot->start));
        }
        if($time)
        {
            $latest = Result::with('game', 'slot')->where('game_id', \Request::get('game'))->where('is_active', '1')->where('fk_schedule_id', $time->id)->orderBy('id', 'DESC')->first();
            if($latest)
            {
                return api(['result'=> $latest, 'last'=>$last, 'five'=>$five]);
            }else{
                return api(['result'=>'', 'last'=>$last, 'five'=>$five]);
            }
        }else{
            return api(['result'=>'', 'last'=>$last, 'five'=>$five]);
        }
    }

    private static function bedding(){
        $get = Bidding::with('schedule', 'result', 'win')->where('fk_user_id', \Request::get('user_id'));
        if(\Request::get('limit') != null)
        {
            $get = $get->limit(\Request::get('limit'));
        }else{
            $get = $get->whereDate('created_at', '>=', date('Y-m-d'));
        }
        if(\Request::get('game') != null)
        {
            $get = $get->where('game_id', \Request::get('game'));
        }
        // if(\Request::get('schedule') != null)
        // {
        //     $get = $get->where('fk_schedule_id', \Request::get('schedule'));
        // }
        $get = $get->orderBy('id', 'DESC')->get()->groupBy('fk_schedule_id');
        
        if($get->isEmpty())
        {
            return api()->notValid(['errorMsg' => 'Data not found']);
        }else{
            $array = [];
            foreach($get as $key=>$g)
            {
             
                $schedule = GameSchedule::find($key);
                $schedule->period = date('Ymd', strtotime($schedule->start)).''.$schedule->period;
                foreach($g as $a)
                {
                    if($a->win)
                    {
                        $a->win->amount = $a->win->amount_calc.'='.$a->win->amount;
                    }
                    $a->date = \Carbon\Carbon::parse($a->created_at)->format('M d, Y');
                }
                array_push($array, ['game'=>$schedule, "bidding"=>$g]);
                
            }
            return api(['data' => $array]);
        }
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(\Request::get('url') == "game/time")
        {
            $endpoint = "http://172.232.124.90:82/api/v1/".\Request::get('url')."?partner_id=1";
        }else if(\Request::get('url') == "bedding"){
            return $this->bedding();
        }else if(\Request::get('url') == "result"){
            return $this->result();
            
        }else if(\Request::get('url') == "my/result"){
            $endpoint = "http://172.232.124.90:82/api/v1/result/".auth()->user()->id."?partner_id=1";
        }else{
            $endpoint = "http://172.232.124.90:82/api/v1/".\Request::get('url').'&user_id='.auth()->user()->id."&partner_id=1";
        }
        
        $client = new \GuzzleHttp\Client();
        
        // url will be: http://my.domain.com/test.php?key1=5&key2=ABC;
        
        try {
            $response = $client->request('GET', $endpoint);
            $statusCode = $response->getStatusCode();
            $content = $response->getBody();
            $content = json_decode($response->getBody(), true);
            if(isset($content['data']))
            {
                foreach($content['data'] as $k=>$d)
                {
                    if(isset($d['bidding']))
                    {
                        foreach($d['bidding'] as $key=>$a)
                        {
                            $content['data'][$k]['bidding'][$key]['win'] = Wallet::where('fk_user_id', $a['fk_user_id'])->where('id', $a['win_amount'])->first();
                            // dd($a);

                        }
                    }
                }
            }
            return $content;
        } catch (\Throwable $th) {
            dd($th);
            return api()->notValid(['errorMsg'=>'data not found']);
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

    // total Calculate
    public static function total($request){
        $total = 0;
        // dd($request);
        foreach($request['number'] as $number)
        {
            // dd($number);
            if($number['amount'] && $number['amount']>0)
            {
                $total = $total+$number['amount'];
            }
        }
        return $total;
    }

    protected function getBalance(Wallet $get)
    {
        $wallet = $get->balance(auth()->user()->id);

        $debit = Wallet::where('fk_user_id', \Auth::user()->id)->where('transection', 'debit')->sum('amount');
        $credit = Wallet::where('fk_user_id', \Auth::user()->id)->where('payment_status', 'success')->where('transection', 'credit')->sum('amount');
        $balance = $credit - $debit;
        // dd($balance);
        return $balance;
        // return $wallet['balance'];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,Wallet $wallet)
    {
        $user = auth()->user();
        $request->request->add(['partner_id'=>'1']);
        $request->request->add(['user'=>[
            'id'=>$user->id,
            'name'=>$user->name,
            'mobile'=>$user->mobile
        ]]);
        $total = $request->amount;
        if($total < 1)
        {
            return api()->notValid(['errorMsg' => 'Incorrect Amount Input']);   
        }
        $balance = $wallet->balance(auth()->user()->id);
        
        if((int)$balance['balance'] < $total)
        {
            return api()->notValid(['errorMsg' => 'You have not sufficient Balance']);
        }else{
            $wallet = new wallet;
            $wallet->fk_user_id = \Auth::user()->id;
            $wallet->amount = $total;
            $wallet->balance = $total;
            $wallet->transection = "debit";
            $wallet->type = "colorgame";
            $wallet->status = "success";
            $saved = $wallet->save();
            if($saved)
            {
                $timer = GameSchedule::where('result_declared', '0')->where('is_active', '1')->first();
                if($timer)
                {
                    $end = date('Y-m-d H:i:s',strtotime('+0 hour +10 minutes',strtotime($timer->start)));
                    $time = strtotime($end) - strtotime(\Carbon\Carbon::now()->toDateTimeString());
                    if($time<=30)
                    {
                        return api()->notValid(['errorMsg' => 'This Game Time out']);   
                    }
                    $biddings = [];
                    
                    if($request['amount']>0)
                    {
                       
                        $wsave = new Wallet;
                        $wsave->fk_user_id = $request['user']["id"];
                        $wsave->amount = $request['amount'];
                        $wsave->balance = (int)$balance['balance'] - (float)$request['amount'];
                        $wsave->transection = "debit";
                        $wsave->type = "game_play";
                        $wsave->status = "success";
                        $savedWallet = $wsave->save();
                        if($savedWallet)
                        {
                            $findNumber = ColorNumber::where('number', $request['number'])->first();
                            if(!$findNumber)
                            {
                                if($request['type'] == "green")
                                {
                                    $color = "green";
                                    $color2 = "green";
                                }
                                if($request['type'] == "red")
                                {
                                    $color = "red";
                                    $color2 = "red";
                                }
                                if($request['type'] == "violet")
                                {
                                    $color = "violet";
                                    $color2 = "violet";
                                }
                            }else{
                                $color = $findNumber->color;
                                $color2 = $findNumber->color2;
                            }
                            // Save Bedding
                            $save = new  Bidding();
                            $save->partner_id = $request['partner_id'];
                            $save->fk_user_id = $request['user']['id'];
                            $save->fk_wallet_id = $wsave->id;
                            $save->type = $request['type'];
                            $save->game_id = $request['game_id'];
                            $save->color = $color;
                            $save->color2 = $color2;
                            $save->name = $request['user']['name'];
                            $save->mobile = $request['user']['mobile'];
                            $save->fk_schedule_id = $timer->id;
                            $save->amount = (float)$request['amount'];
                            $save->number = $request['number'];
                            // $save->bidding_time = date('Y-m-d H:m');
                            $save->created_at = $timer->start;
                            $saved = $save->save();
                            
                            return api(['success' => 'Successfully Submitted Your Betting']);
                        }else{
                            return api()->notValid(['errorMsg' => 'Oops Your Betting Failed Please try again']);    
                        }
                    }else{
                        return api()->notValid(['errorMsg' => 'Please Enter amount']);
                    }
                }
                
            }
        }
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
        if($id == 8)
        {
            $check = Wallet::where('fk_user_id', $request['fk_user_id'])->where('fk_bidding_id', $request['bidding_id'])->first();
            if(!$check)
            {
                $get = new Wallet();
                $get->fk_user_id = $request['fk_user_id'];
                $get->amount = $request['amount'];
                $get->balance = $request['amount'];
                $get->transection = 'credit';
                $get->type = 'colorgame';
                $get->payment_status = 'success';
                $get->comment = $request['intro'];
                $get->status = "success";
                $get->fk_bidding_id = $request['bidding_id'];
                $saved = $get->save();
                if($saved)
                {
                    return api(['data'=>$get]);
                }else{
                    return api()->notValid(['error'=> 'not submitted']);
                }
            }else{
                return api(['data'=>$check]);
            }
        }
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
