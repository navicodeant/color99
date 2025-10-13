<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\How;
class HowsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $get = How::orderBy('id', 'DESC')->get();
        $data = [];
        return view('admin.pages.setting.how', compact('data', 'get'));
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
        $message = "Links added"; 
        if (isset($request->id) && $request->id  != null) {
            $take = How::where('id', $request->id)->first();
            // dd($take);
            if ($take) {
                $message = "Links Updated"; 
            } else {
                $take = new How;
            }
        } else {
            $take = new How;
        }

        $take->link = $request->link;
        $take->title = $request->title;

        try {
            $take->save();
            return \Redirect::route('how.index')->withInput(['success' => $message]);
         } catch (\Exception $e) {
             return \Redirect::back()->withInput(['error' => $e->getMessage()]);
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
        $data = How::where('id', $id)->first();
        if ($data) {
            $get = How::orderBy('id', 'DESC')->get();
            return view('admin.pages.setting.how', compact('get','data'));
        } 
        return \Redirect::back()->withInput(['error' => 'Links not found']);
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
        $find = How::find($id);
        if($find)
        {
            $find->delete();
            return \Redirect::back()->withInput(['success' => 'Successfully Deleted']);
        }else{
            return \Redirect::back()->withInput(['error' => 'How to use not found']);
        }
    }
}
