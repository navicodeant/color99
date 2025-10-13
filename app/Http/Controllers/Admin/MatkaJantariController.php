<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\MatkaNumber;
use App\models\GameTime;
use App\models\MatkaJantari;
use App\User;

class MatkaJantariController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $date = date('Y-m-d');
        if(\Request::get('date') != null)
        {
            $date = \Request::get('date');
        }
        // $data['jodi'] = MatkaNumber::where('id', '!=', '0')->get();
        // foreach($data['jodi'] as $j)
        // {
        //     $j->total = MatkaJantari::where('fk_number_id', $j->id)->where('type', 'j');
        //     if(\Request::get('game') != null)
        //     {
        //         $j->total = $j->total->where('fk_game_timer_id', \Request::get('game'));
        //     }
            
        //     if(\Request::get('date') != null)
        //     {
        //         $j->total = $j->total->whereDate('created_at', \Request::get('date'));
        //     }else{
        //         $j->total = $j->total->whereDate('created_at', date('Y-m-d'));
        //     }
        //     if(\Request::get('user') != null)
        //     {
        //         $j->total = $j->total->where('fk_user_id', \Request::get('user'));
        //     }
        //     $j->total = $j->total->sum('amount');
        // }
        $data['jodi'] = MatkaNumber::where('id', '!=', '0')
                ->select(\DB::raw("(Select sum(matka_jantari.amount) from matka_jantari where deleted_at IS NULL AND fk_number_id=matka_numbers.id AND type='j' ".(\Request::get('game') != null?"AND fk_game_timer_id=".\Request::get('game'):"")."".($date != null?" AND created_at LIKE '%".$date."%'":"")."".(\Request::get('user') != null?" AND fk_user_id=".\Request::get('user'):"").") as total"), 'matka_numbers.number', 'matka_numbers.id');
                $data['andar'] = MatkaNumber::where('id', '<=', '9')
                ->select(\DB::raw("(Select sum(matka_jantari.amount) from matka_jantari where deleted_at IS NULL AND fk_number_id=matka_numbers.id AND type='a'  ".(\Request::get('game') != null?"AND fk_game_timer_id=".\Request::get('game'):"")."".($date != null?" AND created_at LIKE '%".$date."%'":"")."".(\Request::get('user') != null?" AND fk_user_id=".\Request::get('user'):"").") as total"), 'matka_numbers.number', 'matka_numbers.id');
                $data['bahar'] = MatkaNumber::where('id', '<=', '9')
                ->select(\DB::raw("(Select sum(matka_jantari.amount) from matka_jantari where deleted_at IS NULL AND fk_number_id=matka_numbers.id AND type='b'  ".(\Request::get('game') != null?"AND fk_game_timer_id=".\Request::get('game'):"")."".($date != null?" AND created_at LIKE '%".$date."%'":"")."".(\Request::get('user') != null?" AND fk_user_id=".\Request::get('user'):"").") as total"), 'matka_numbers.number', 'matka_numbers.id');
                
                $data['jodi'] = $data['jodi']->get();
                
        $data['andar'] = $data['andar']->get();
        $data['bahar'] = $data['bahar']->get();
        $data['jodi_set'] = [];

        $a= []; //1
        $b=[]; //2
        $c=[]; //3
        $d=[]; //4
        $e=[]; //5
        $f=[]; //6
        $g=[]; //7
        $h=[]; //8
        $i=[]; //9
        $j=[]; //10

        foreach($data['jodi'] as $item)
        {
            //1
            if(in_array($item->number, [1,11,21,31,41,51,61,71,81,91]))
            {
                array_push($a, $item);
            }

            //2
            if(in_array($item->number, [2,12,22,32,42,52,62,72,82,92]))
            {
                array_push($b, $item);
            }

            //3
            if(in_array($item->number, [3,13,23,33,43,53,63,73,83,93]))
            {
                array_push($c, $item);
            }

            //4
            if(in_array($item->number, [4,14,24,34,44,54,64,74,84,94]))
            {
                array_push($d, $item);
            }

            //5
            if(in_array($item->number, [5,15,25,35,45,55,65,75,85,95]))
            {
                array_push($e, $item);
            }

            //6
            if(in_array($item->number, [6,16,26,36,46,56,66,76,86,96]))
            {
                array_push($f, $item);
            }

            //7
            if(in_array($item->number, [7,17,27,37,47,57,67,77,87,97]))
            {
                array_push($g, $item);
            }

            //8
            if(in_array($item->number, [8,18,28,38,48,58,68,78,88,98]))
            {
                array_push($h, $item);
            }

            //9
            if(in_array($item->number, [9,19,29,39,49,59,69,79,89,99]))
            {
                array_push($i, $item);
            }

            //10
            if(in_array($item->number, [10,20,30,40,50,60,70,80,90,100]))
            {
                array_push($j, $item);
            }
        }

        $data['jodi_set'][0] = $a;
        $data['jodi_set'][1] = $b;
        $data['jodi_set'][2] = $c;
        $data['jodi_set'][3] = $d;
        $data['jodi_set'][4] = $e;
        $data['jodi_set'][5] = $f;
        $data['jodi_set'][6] = $g;
        $data['jodi_set'][7] = $h;
        $data['jodi_set'][8] = $i;
        $data['jodi_set'][9] = $j;
        $data['game'] = GameTime::with('name')->orderBy('result_time', 'ASC')->get();
        $data['user'] = User::where('fk_role_id', 'user')->orderBy('name', 'ASC')->get();
        return view('admin.pages.matka_jantari.index', compact('data'));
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
