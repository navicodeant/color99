<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Upi;

class UPIController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $upi = Upi::first();
        return view('admin.pages.setting.upi', compact('upi'));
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
        // dd($request->all(), "");
        
        if ($request->upi == null) {
            return \Redirect::back()->withInput(['error' => 'Please enter upi']);
        }
        $take = Upi::first();
        $message = "Upi Updated";
        if(!$take) {
            $take = new Upi;
        }
        if(isset($request->file))
        {
            $path = public_path('upload/qrcode');
            !is_dir($path) &&
                mkdir($path, 0777, true);
            $imageName = time() . '.' . $request->file->extension();
            $request->file->move($path, $imageName);
            $take->qr = "http://api.jantarmantar.club/upload/qrcode/".$imageName;
        }
        $take->upi =  $request->upi;
        try {
            $take->save();
            return \Redirect::back()->withInput(['success' => $message]);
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
