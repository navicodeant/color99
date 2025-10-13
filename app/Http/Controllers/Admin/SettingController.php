<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Setting;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $setting = Setting::orderBy('id', 'DESC')->get();
        // dd($setting);
        $data = [];
        return view('admin.pages.setting.setting', compact('setting','data'));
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
        // $rule = [
        //     'min_amount' => 'required',
        // ];

        // $message = [
        //     'min_amount.required' => 'Please enter minimum amount',
        // ];

        // $request->validate($rule, $message);
        
        $message = "Setting added"; 
        if (isset($request->id) && $request->id  != null) {
            $take = Setting::where('id', $request->id)->first();
            // dd($take);
            if ($take) {
                $message = "Setting Updated"; 
            } else {
                $take = new Setting;
            }
        } else {
            $take = new Setting;
        }

        $take->min_amount = $request->min_amount;
        $take->text = $request->text;
        $take->message_hi = $request->message_hi;
        $take->message_pu = $request->message_pu;

        try {
            $take->save();
            return \Redirect::route('setting.index')->withInput(['success' => $message]);
         } catch (\Exception $e) {
             return \Redirect::back()->withInput(['error' => $e->getMessage()]);
         } 
    }

    /**
     * @pram ini
     */

     public function updateStatus($id, $status)
     {
         $find = Setting::find($id);
        //  dd($status);
         if($find)
         {
            $find->text = $status;
            $find->save();
            return \Redirect::back()->withInput(['success' => 'Setting Update']);
         }else{
             return \Redirect::back()->withInput(['error'=>'Setting not found']);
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
        $data = Setting::where('id', $id)->first();
        if ($data) {
            $setting = Setting::orderBy('id', 'DESC')->get();
            return view('admin.pages.setting.setting', compact('setting','data'));
        } 
        return \Redirect::back()->withInput(['error' => 'Setting not found']);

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
        $data = Setting::where('id', $id)->first();
        if ($data) {
            $data->delete();
            return \Redirect::back()->withInput(['success' => 'Setting Deleted']);
        }
        return \Redirect::back()->withInput(['error' => 'Setting not Found']);
    }
}
