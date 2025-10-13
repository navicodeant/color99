<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Wallet;

class AddMoneyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $get = Wallet::with(['user'=>function($q){
            if(\Request::get('name'))
            {
                $q->where('name', 'LIKE', '%'.\Request::get('name').'%');
                $q->orWhere('mobile', 'LIKE', '%'.\Request::get('name').'%');
            }
        }])->where('type','add_money')
            // ->where('payment_by', 'paytm')
            ->where('status', 'process')
            ->orderBy('created_at', 'DESC')->paginate(20);
        return view('admin.pages.add_money.index', compact('get'));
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
        $find = Wallet::find($id);
        if($find)
        {
            $find->status = "success";
            $saved = $find->save();
            if($saved)
                return \Redirect::back()->withInput(['success' => 'Request is approved']);
            return \Redirect::back()->withInput(['error' => 'Request is not approved']);
        }else{
            return \Redirect::back()->withInput(['error' => 'Request not found']);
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
        $find = Wallet::find($id);
        if($find)
        {
            $saved = $find->delete();
            if($saved)
                return \Redirect::back()->withInput(['success' => 'Request is delete']);
            return \Redirect::back()->withInput(['error' => 'Request is not delete']);
        }else{
            return \Redirect::back()->withInput(['error' => 'Request not found']);
        }
    }
}
