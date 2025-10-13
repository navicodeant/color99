<?php

namespace App\Http\Controllers\Api\v1;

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
        $data['withdraw'] = Setting::where('type', 'withdraw')->first();
        $data['withdraw_paytm'] = Setting::where('type', 'withdraw_paytm')->first();
        $data['add_money'] = Setting::where('type', 'add_money')->first();
        // $data['add_money_paytm'] = Setting::where('type', 'add_money_paytm')->first();
        $data['help'] = Setting::where('type', 'help')->first();
        $data['banner'] = Setting::where('type', 'banner')->orderBy('id', 'DESC')->get();
        $data['banner_msg'] = Setting::where('type', 'banner')->orderBy('id', 'DESC')->first();
        $data['link'] = Setting::where('type', 'link')->first();
        // $data['paytm_no'] = Setting::where('type', 'paytm_no')->first();
        $data['upi'] = Setting::where('type', 'upi_is')->first();
        // $data['paytm_is'] = Setting::where('type', 'paytm_is')->first();
        $data['withdrawal_is'] = Setting::where('type', 'withdrawal_is')->first();
        $data['app_link'] = Setting::where('type', 'app_url')->first();
        $data['result_link'] = Setting::where('type', 'result_chart')->first();
        $data['home_banner_is'] = Setting::where('type', 'home_banner_is')->first();
        $data['wallet_message'] = Setting::where('type', 'wallet_message')->first();
        $data['diamond_play_message'] = Setting::where('type', 'diamond_play_message')->first();
        $data['delhi_paly_message'] = Setting::where('type', 'delhi_paly_message')->first();
        $data['link_color'] = Setting::where('type', 'link_color')->first();
        return api(['data' => $data]);
    }

    public function help(){
        $data['help'] = Setting::where('type', 'help')->first();
        return api(['data'=>$data['help']]);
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
