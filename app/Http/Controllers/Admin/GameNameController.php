<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\GameName;

class GameNameController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $get = GameName::orderBy('id', 'DESC')->get();
        $game = '';
        if(\Request::get('id') != null)
        {
            $game = GameName::find(\Request::get('id'));
        }
        return view('admin.pages.setting.game-name', compact('get', 'game'));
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
        if(isset($request->id) || $request->id != '')
        {
            $save = GameName::find($request->id);
        }else{
            $save = new GameName();
        }
        $save->fk_user_id = auth()->user()->id;
        $save->name = $request->name;
        $save->name_hi = $request->name_hi;
        $save->name_pu = $request->name_pu;
        $save->short_name = $request->short_name;
        $saved = $save->save();
        if($saved)
            return \Redirect::route('game-name.index')->withInput(['success' => 'Successfully Submitted']);
        return \Redirect::back()->withInput(['error' => 'Not Submitted Game Name']);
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
        $find = GameName::find($id);
        if($find)
        {
            $find->delete();
            return \Redirect::back()->withInput(['success' => 'Successfully Delete']);   
        }else{
            return \Redirect::back()->withInput(['error' => 'Game Name not found']);
        }
    }
}
