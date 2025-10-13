<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Wallet;
use App\models\Withdraw;
use App\models\PaymentMethod;
use App\models\Assign;
class WithdrawController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $get = Withdraw::with(['assign','user'=>function($q){
            if(\Request::get('search') != null)
            {
                $q->where('mobile', 'LIKE', '%'.\Request::get('search').'%');
            }
        }, 'method','wallet', 'bank']);
        if(\Request::get('type') != null)
        {
            $get = $get->where('fk_payment_method_id', \Request::get('type'));
        }
        $get = $get->where('approved', '0')->orderBy('created_at', 'DESC')->paginate(20);
        $method = PaymentMethod::get();
        return view('admin.pages.withdraw.index', compact('get', 'method'));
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

    public function assign(Request $request)
     {
         foreach($request->data as $item)
         {
            $save =new Assign;
            $save->request_id = $item;
            $save->name = $request->name;
            $save->save();
         }
         return ['message'=>'Successfully assign'];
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
        $find = Withdraw::find($id);
        if($find)
        {
            $wallet = Wallet::find($find->fk_wallet_id);
            if($wallet)
            {
                $wallet->status = "success";
                $wallet->save();
            }
            $find->approved = "1";
            $saved = $find->save();
            if($saved)
                return \Redirect::back()->withInput(['success' => 'Successfully Approved Request']);
            return \Redirect::back()->withInput(['error' => 'Request not Approved']);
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
        $find = Withdraw::find($id);
        if($find)
        {
            $wallet = Wallet::find($find->fk_wallet_id);
            if($wallet)
            {
                $wallet->delete();
            }
            $deleted = $find->delete();
            if($deleted)
                return \Redirect::back()->withInput(['success' => 'Successfully Delete Request']);
            return \Redirect::back()->withInput(['error' => 'Request not Deleted']);
        }
    }
}
