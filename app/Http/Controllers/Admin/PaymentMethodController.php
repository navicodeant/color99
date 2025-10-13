<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\PaymentMethod;
class PaymentMethodController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $get = PaymentMethod::get();
        return view('admin.pages.setting.payment_method', compact('get'));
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
        $save = new PaymentMethod();
        $save->fk_user_id = auth()->user()->id;
        $save->name = $request->name;
        $save->number = $request->number;
        $saved = $save->save();
        if($saved)
            return \Redirect::back()->withInput(['success' => 'Successfully Payment Method added']);
        return \Redirect::back()->withInput(['error' => 'Payment Method not added']);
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
        $find = PaymentMethod::find($id);
        if($find)
        {
            $find->delete();
            return \Redirect::back()->withInput(['success' => 'Payment Method delete']);
        }else{
            return \Redirect::back()->withInput(['errorMsg' => 'Payment Method not found']);
        }
    }
}
