<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $setting = Setting::where('type', 'banner')->orderBy('id', 'DESC')->get();
        // dd($setting);
        $data = [];
        return view('admin.pages.setting.banner', compact('setting', 'data'));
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
        try {
            $file = $request['text'];
            $extension = $file->getClientOriginalExtension();
            $originalName= $file->getClientOriginalName();
            $directory = 'upload/banner';
            $filename = substr(str_shuffle(sha1(rand(3,300).time())), 0, 10) . "." . $extension;
            $upload = $file->move($directory, $filename);
            $img = \Image::make($directory.'/'.$filename)
                        ->resize(800, null, function ($constraint) {
                            $constraint->aspectRatio();
                        })->save($directory.'/'.$filename);
            $save = new Setting;
            $save->min_amount = $request->min_amount;
            $save->text = $filename;
            $save->type = 'banner';
            $save->save();
            return \Redirect::back()->withInput(["success"=>'Successfully Upload Banner']);
        } catch (Illuminate\Filesystem\FileNotFoundException $e) {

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
